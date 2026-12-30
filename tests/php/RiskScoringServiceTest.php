
<?php

require_once dirname(__DIR__, 2) . '/app/Services/RiskScoringService.php';

$service = new RiskScoringService();

$tests = [
    [
        'name' => 'Safe URL, URLhaus not listed',
        'rule_score' => 0,
        'intel_status' => 'not_listed',
        'expected_score' => 0,
        'expected_risk' => 'safe'
    ],
    [
        'name' => 'Suspicious URL, URLhaus not listed',
        'rule_score' => 20,
        'intel_status' => 'not_listed',
        'expected_score' => 20,
        'expected_risk' => 'suspicious'
    ],
    [
        'name' => 'Malicious URL, URLhaus listed',
        'rule_score' => 15,
        'intel_status' => 'listed',
        'expected_score' => 100,
        'expected_risk' => 'malicious'
    ],
    [
        'name' => 'Threat intelligence unavailable',
        'rule_score' => 56,
        'intel_status' => 'unavailable',
        'expected_score' => 56,
        'expected_risk' => 'suspicious'
    ],
    [
        'name' => 'High rule-based score',
        'rule_score' => 75,
        'intel_status' => 'not_listed',
        'expected_score' => 75,
        'expected_risk' => 'malicious'
    ]
];

$passed = 0;
$failed = 0;

echo "\nSCAMSHIELD RISK SCORING TESTS\n";
echo "============================\n\n";

foreach ($tests as $test) {

    $result = $service->assess(
        $test['rule_score'],
        $test['intel_status']
    );

    $success =
        $result['score'] === $test['expected_score'] &&
        $result['risk_level'] === $test['expected_risk'];

    if ($success) {
        $passed++;
        echo "[PASS] " . $test['name'] . "\n";
    } else {
        $failed++;
        echo "[FAIL] " . $test['name'] . "\n";
        echo "       Expected: " . $test['expected_score'] .
            " / " . $test['expected_risk'] . "\n";
        echo "       Actual: " . $result['score'] .
            " / " . $result['risk_level'] . "\n";
    }
}

echo "\nPASSED: $passed\n";
echo "FAILED: $failed\n";
echo "TOTAL: " . count($tests) . "\n";

if ($failed > 0) {
    exit(1);
}
