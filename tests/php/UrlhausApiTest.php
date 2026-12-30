
<?php

require_once dirname(__DIR__, 2) . '/app/Services/UrlhausService.php';

echo "\nSCAMSHIELD URLHAUS API TEST\n";
echo "==========================\n\n";

$service = new UrlhausService();

// Use a normal URL for the connection test.
$url = 'https://example.com';

$result = $service->lookup($url);

echo "Test URL: " . $url . "\n";
echo "API Status: " . $result['status'] . "\n";
echo "Message: " . $result['message'] . "\n\n";

if ($result['status'] === 'not_listed') {
    echo "[PASS] URLhaus API connection successful.\n";
} elseif ($result['status'] === 'listed') {
    echo "[PASS] API connected and URL was found in the database.\n";
} else {
    echo "[FAIL] API connection or configuration needs attention.\n";
}
