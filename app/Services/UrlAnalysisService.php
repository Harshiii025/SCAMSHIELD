
<?php

class UrlAnalysisService
{
    private $shorteners = [
        'bit.ly', 'tinyurl.com', 't.co',
        'is.gd', 'cutt.ly', 'rb.gy',
        'shorturl.at', 'ow.ly', 'buff.ly'
    ];

    private $suspiciousTlds = [
        'zip', 'mov', 'click', 'top',
        'work', 'support', 'country',
        'gq', 'tk', 'ml', 'cf'
    ];

    private $brandNames = [
        'paypal', 'google', 'microsoft',
        'apple', 'amazon', 'facebook',
        'instagram', 'netflix', 'whatsapp',
        'sbi', 'hdfc', 'icici'
    ];

    public function analyze($url)
    {
        $url = trim($url);

        if (
            strlen($url) > 2048 ||
            !filter_var($url, FILTER_VALIDATE_URL)
        ) {
            throw new InvalidArgumentException('Please enter a valid URL.');
        }

        $parts = parse_url($url);

        if (
            !$parts ||
            empty($parts['host']) ||
            !in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https']) ||
            isset($parts['user']) ||
            isset($parts['pass'])
        ) {
            throw new InvalidArgumentException('Only valid HTTP and HTTPS URLs are supported.');
        }

        $host = strtolower(rtrim($parts['host'], '.'));
        $score = 0;
        $indicators = [];

        // 1. IP address instead of domain
        if (filter_var($host, FILTER_VALIDATE_IP)) {
            $score += 30;
            $indicators[] = 'IP address used instead of a normal domain name.';
        }

        // 2. Punycode / internationalized domain
        if (strpos($host, 'xn--') !== false) {
            $score += 30;
            $indicators[] = 'Punycode detected. Check for possible lookalike characters.';
        }

        // 3. Excessive subdomains
        if (substr_count($host, '.') >= 4) {
            $score += 15;
            $indicators[] = 'Unusually high number of subdomains detected.';
        }

        // 4. Suspicious URL keywords
        $keywords = [
            'login', 'verify', 'verification',
            'password', 'account-update',
            'banking', 'wallet', 'payment',
            'free-prize', 'confirm-account'
        ];

        foreach ($keywords as $keyword) {
            if (strpos(strtolower($url), $keyword) !== false) {
                $score += 8;
                $indicators[] = 'Suspicious keyword detected: ' . $keyword . '.';
            }
        }

        // 5. URL shortener
        if (in_array($host, $this->shorteners, true)) {
            $score += 20;
            $indicators[] = 'URL shortener detected. Final destination is hidden.';
        }

        // 6. Suspicious TLD
        $domainParts = explode('.', $host);
        $tld = end($domainParts);

        if (in_array($tld, $this->suspiciousTlds, true)) {
            $score += 15;
            $indicators[] = 'Domain uses a TLD that warrants additional scrutiny: .' . $tld . '.';
        }

        // 7. Brand impersonation heuristic
        foreach ($this->brandNames as $brand) {
            if (
                strpos($host, $brand) !== false &&
                !preg_match('/(^|\.)' . preg_quote($brand, '/') . '\.(com|org|net|in)$/', $host)
            ) {
                $score += 20;
                $indicators[] = 'Possible brand impersonation involving: ' . $brand . '.';
                break;
            }
        }

        // 8. HTTP instead of HTTPS
        if (strtolower($parts['scheme']) !== 'https') {
            $score += 10;
            $indicators[] = 'Connection does not use HTTPS.';
        }

        // 9. Excessive URL length
        if (strlen($url) > 150) {
            $score += 10;
            $indicators[] = 'Unusually long URL detected.';
        }

        // 10. Multiple @ symbols or encoded characters
        if (strpos($url, '@') !== false) {
            $score += 25;
            $indicators[] = 'URL contains an @ symbol that may obscure its destination.';
        }

        $score = min(100, $score);

        if ($score >= 60) {
            $riskLevel = 'malicious';
        } elseif ($score >= 20) {
            $riskLevel = 'suspicious';
        } else {
            $riskLevel = 'safe';
        }

        if (empty($indicators)) {
            $indicators[] = 'No suspicious patterns detected by the current rule set.';
        }

        return [
            'url' => $url,
            'score' => $score,
            'risk_level' => $riskLevel,
            'indicators' => $indicators,
            'explanation' => 'Rule-based heuristic analysis only. This result is not a confirmed malicious or safe verdict. Further threat-intelligence checks are recommended.'
        ];
    }
}
