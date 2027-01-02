
<?php

function reportEscape($value)
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

$risk = in_array(
    $scan['risk_level'],
    ['safe', 'suspicious', 'malicious', 'unknown'],
    true
) ? $scan['risk_level'] : 'unknown';

$indicators = json_decode(
    $scan['indicators'] ?? '[]',
    true
);

if (!is_array($indicators)) {
    $indicators = [];
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Scan Report - SCAMSHIELD</title>

    <link rel="stylesheet"
          href="<?= reportEscape(BASE_PATH) ?>/assets/css/style.css">
</head>

<body>

<div class="app">

    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">S</div>
            <div>
                <h2>SCAM<span>SHIELD</span></h2>
                <small>CYBERSECURITY PLATFORM</small>
            </div>
        </div>

        <nav>
            <div class="nav-label">MAIN MENU</div>

            <a href="<?= reportEscape(BASE_PATH) ?>/" class="nav-link">
                ◈ Dashboard
            </a>

            <a href="<?= reportEscape(BASE_PATH) ?>/scanner/url" class="nav-link">
                ◎ URL Scanner
            </a>
            <a href="<?= reportEscape(BASE_PATH) ?>/scanner/qr" class="nav-link">
    ▦ QR Scanner
</a>

            <a href="<?= reportEscape(BASE_PATH) ?>/history"
               class="nav-link active">
                ▤ Scan History
            </a>
        </nav>

        <div class="sidebar-bottom">
            <div class="system-status">
                <span class="status-dot"></span>
                <div>
                    <strong>System Operational</strong>
                    <small>Protection services active</small>
                </div>
            </div>
        </div>

    </aside>

    <main class="main">

        <header class="topbar">
            <div>
                <span class="breadcrumb">Workspace / History /</span>
                <strong>Scan Report #<?= (int) $scan['id'] ?></strong>
            </div>

            <div class="top-actions">
                <span class="environment">● SYSTEM ONLINE</span>
            </div>
        </header>

        <section class="content">

            <a href="<?= reportEscape(BASE_PATH) ?>/history"
               class="report-back">
                ← Back to Scan History
            </a>

            <div class="report-heading">
                <div>
                    <div class="eyebrow">SECURITY ANALYSIS REPORT</div>
                    <h1>Scan Report #<?= (int) $scan['id'] ?></h1>
                    <p class="muted">
                        Detailed information about this security scan.
                    </p>
                </div>

                <span class="risk-badge risk-<?= reportEscape($risk) ?>">
                    <?= reportEscape(ucfirst($risk)) ?>
                </span>
            </div>

            <div class="report-card">

                <div class="report-card-header">
                    <h2>Scan Information</h2>
                </div>

                <div class="report-grid">

                    <div class="report-field">
                        <span>Scan Type</span>
                        <strong>
                            <?= reportEscape(strtoupper($scan['scan_type'])) ?>
                        </strong>
                    </div>

                    <div class="report-field">
                        <span>Scan Status</span>
                        <strong>
                            <?= reportEscape(ucfirst($scan['status'])) ?>
                        </strong>
                    </div>

                    <div class="report-field">
                        <span>Scan Date</span>
                        <strong>
                            <?= reportEscape(
                                date(
                                    'd M Y, h:i A',
                                    strtotime($scan['created_at'])
                                )
                            ) ?>
                        </strong>
                    </div>

                    <div class="report-field">
                        <span>Risk Level</span>
                        <strong class="report-risk-text">
                            <?= reportEscape(ucfirst($risk)) ?>
                        </strong>
                    </div>

                </div>

                <div class="report-target">
                    <span>Scanned Input</span>
                    <p><?= reportEscape($scan['input_value']) ?></p>
                </div>

            </div>

            <div class="report-card">

                <div class="report-card-header">
                    <h2>Risk Assessment</h2>
                </div>

                <div class="report-score">
                    <strong>
                        <?= $scan['risk_score'] !== null
                            ? (int) $scan['risk_score']
                            : 'N/A' ?>
                    </strong>

                    <span>/ 100 Risk Score</span>
                </div>

                <div class="report-score-breakdown">

                    <div class="report-field">
                        <span>Rule-Based Score</span>
                        <strong>
                            <?= $scan['rule_based_score'] !== null
                                ? (int) $scan['rule_based_score'] . '/100'
                                : 'N/A' ?>
                        </strong>
                    </div>

                    <div class="report-field">
                        <span>Threat Intelligence Score</span>
                        <strong>
                            <?= $scan['threat_intel_score'] !== null
                                ? (int) $scan['threat_intel_score'] . '/100'
                                : 'N/A' ?>
                        </strong>
                    </div>

                    <div class="report-field">
                        <span>AI Score</span>
                        <strong>
                            <?= $scan['ai_score'] !== null
                                ? reportEscape($scan['ai_score']) . '%'
                                : 'Not available' ?>
                        </strong>
                    </div>

                </div>

            </div>

            <div class="report-card">

                <div class="report-card-header">
                    <h2>Detection Indicators</h2>
                </div>

                <?php if (empty($indicators)): ?>

                    <p class="report-empty">
                        No detection indicators were recorded.
                    </p>

                <?php else: ?>

                    <ul class="report-indicators">

                        <?php foreach ($indicators as $indicator): ?>

                            <li>
                                <?= reportEscape($indicator) ?>
                            </li>

                        <?php endforeach; ?>

                    </ul>

                <?php endif; ?>

            </div>

            <div class="report-card">

                <div class="report-card-header">
                    <h2>Analysis Explanation</h2>
                </div>

                <p class="report-explanation">
                    <?= reportEscape(
                        $scan['explanation'] ?: 'No explanation available.'
                    ) ?>
                </p>

            </div>

            <p class="report-disclaimer">
                This report represents the results of the checks performed
                at scan time. A safe result does not guarantee that a URL
                or resource is completely free from threats.
            </p>

        </section>

    </main>

</div>

</body>
</html>
