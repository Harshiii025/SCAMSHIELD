
<?php

class UrlhausService
{
    public function lookup($url)
    {
        $config = require dirname(__DIR__, 2) . '/config/secrets.php';
        $apiKey = $config['urlhaus_auth_key'] ?? '';

        if ($apiKey === '' || $apiKey === 'PASTE_YOUR_AUTH_KEY_HERE') {
            return [
                'status' => 'unavailable',
                'message' => 'URLhaus API key is not configured.'
            ];
        }

        if (!function_exists('curl_init')) {
            return [
                'status' => 'unavailable',
                'message' => 'PHP cURL extension is not enabled.'
            ];
        }

        $curl = curl_init('https://urlhaus-api.abuse.ch/v1/url/');

        curl_setopt_array($curl, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query([
                'url' => $url
            ]),
            CURLOPT_HTTPHEADER => [
                'Auth-Key: ' . $apiKey,
                'Content-Type: application/x-www-form-urlencoded'
            ],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2
        ]);

        $response = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $error = curl_error($curl);

        curl_close($curl);

        if ($response === false || $httpCode !== 200) {
            error_log('URLhaus API error: ' . $error);

            return [
                'status' => 'unavailable',
                'message' => 'URLhaus could not be reached.'
            ];
        }

        $data = json_decode($response, true);

        if (!is_array($data) || !isset($data['query_status'])) {
            return [
                'status' => 'unavailable',
                'message' => 'Invalid response from URLhaus.'
            ];
        }

        if ($data['query_status'] === 'ok') {
            return [
                'status' => 'listed',
                'message' => 'URL found in URLhaus malware database.',
                'data' => $data
            ];
        }

        if ($data['query_status'] === 'no_results') {
            return [
                'status' => 'not_listed',
                'message' => 'URL not found in URLhaus database.'
            ];
        }

        return [
            'status' => 'unavailable',
            'message' => 'URLhaus query status: ' . $data['query_status']
        ];
    }
}
