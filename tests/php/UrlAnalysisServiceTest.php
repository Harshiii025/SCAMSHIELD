
<?php

require_once dirname(__DIR__, 2) . '/app/Services/UrlAnalysisService.php';

$analyzer = new UrlAnalysisService();

$tests = [
    [
        'name' => 'Normal HTTPS URL',
        'url' => 'https://example.com',
        'expected' => 'safe'
    ],
    [
        'name' => 'IP address with suspicious keywords',
        'url' => 'http://192.168.1.1/login/verify',
        'expected' => 'suspicious'
    ],
    [
        'name' => 'URL shortener',
        'url' => 'https://bit.ly/test',
        'expected' => 'suspicious'
    ],
    [
        'name' => 'Possible brand impersonation',
        'url' => 'https://paypal-security-check.zip/login',
        'expected' => 'suspicious'
    ],
    [
        'name' => 'Legitimate Google domain',
        'url' => 'https://google.com',
        'expected' => 'safe'
    ],
    [
        'name' => 'Punycode domain',
        'url' => 'https://xn--pple-43d.com',
        'expected' => 'suspicious',
        'indicator' => 'Punycode'
    ],
    [
        'name' => 'Excessive subdomains',
        'url' => 'https://a.b.c.d.e.example.com',
        'expected' => 'safe',
        'indicator' => 'subdomains'
    ],
    [
        'name' => 'Suspicious TLD',
        'url' => 'https://example.zip',
        'expected' => 'safe',
        'indicator' => 'TLD'
    ],
    [
        'name' => 'Unusually long URL',
        'url' => 'https://example.com/' . str_repeat('a', 160),
        'expected' => 'safe',
        'indicator' => 'long URL'
    ],
    [
        'name' => 'At symbol in URL path',
        'url' => 'https://example.com/account@verify',
        'expected' => 'suspicious',
        'indicator' => '@ symbol'
    ]
];

$passed = 0;
$failed = 0;

echo "\nSCAMSHIELD URL ANALYSIS TESTS\n";
echo "============================\n\n";

foreach ($tests as $test) {
    try {
        $result = $analyzer->analyze($test['url']);

        $success = $result['risk_level'] === $test['expected'];

        if (isset($test['indicator'])) {
            $indicatorFound = false;

            foreach ($result['indicators'] as $indicator) {
                if (stripos($indicator, $test['indicator']) !== false) {
                    $indicatorFound = true;
                    break;
                }
            }

            $success = $success && $indicatorFound;
        }

        if ($success) {
            $passed++;
            echo "[PASS] ";
        } else {
            $failed++;
            echo "[FAIL] ";
        }

        echo $test['name'] . "\n";
        echo "       Expected: " . $test['expected'] . "\n";
        echo "       Actual:   " . $result['risk_level'] . "\n";
        echo "       Score:    " . $result['score'] . "/100\n\n";

    } catch (Throwable $e) {
        $failed++;
        echo "[FAIL] " . $test['name'] . "\n";
        echo "       Error: " . $e->getMessage() . "\n\n";
    }
}

// Invalid URL tests
$invalidUrls = [
    'not-a-valid-url',
    'javascript:alert(1)',
    'file:///etc/passwd',
    'ftp://example.com'
];

foreach ($invalidUrls as $url) {
    try {
        $analyzer->analyze($url);
        $failed++;
        echo "[FAIL] Invalid URL rejection: $url\n";

    } catch (InvalidArgumentException $e) {
        $passed++;
        echo "[PASS] Invalid URL rejection: $url\n";
    }
}

echo "\n============================\n";
echo "PASSED: $passed\n";
echo "FAILED: $failed\n";
echo "TOTAL:  " . ($passed + $failed) . "\n";
