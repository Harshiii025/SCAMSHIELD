
<?php

function historyEscape($value)
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

function historyRiskClass($risk)
{
    $allowed = ['safe', 'suspicious', 'malicious', 'unknown'];

    return in_array($risk, $allowed, true) ? $risk : 'unknown';
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Scan History - SCAMSHIELD</title>

    <link rel="stylesheet"
          href="<?= historyEscape(BASE_PATH) ?>/assets/css/style.css">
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

            <a href="<?= historyEscape(BASE_PATH) ?>/" class="nav-link">
                ◈ Dashboard
            </a>

            <a href="<?= historyEscape(BASE_PATH) ?>/scanner/url" class="nav-link">
                ◎ URL Scanner
            </a>

            <a href="<?= historyEscape(BASE_PATH) ?>/scanner/qr" class="nav-link">
                ▦ QR Scanner
            </a>

            <a href="<?= historyEscape(BASE_PATH) ?>/history"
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
                <span class="breadcrumb">Workspace /</span>
                <strong>Scan History</strong>
            </div>

            <div class="top-actions">
                <span class="environment">● SYSTEM ONLINE</span>
            </div>
        </header>

        <section class="content">

            <div class="history-heading">
                <div>
                    <div class="eyebrow">SECURITY ACTIVITY</div>
                    <h1>Scan History</h1>
                    <p class="muted">
                        Review your previous security scans and detection reports.
                    </p>
                </div>

                <a href="<?= historyEscape(BASE_PATH) ?>/scanner/url"
                   class="history-new-scan">
                    + New Scan
                </a>
            </div>

            <div class="history-stats">

                <div class="history-stat">
                    <span>Total Scans</span>
                    <strong><?= number_format($totalScans) ?></strong>
                </div>

                <div class="history-stat">
                    <span>Showing</span>
                    <strong><?= number_format(count($scans)) ?></strong>
                </div>

                <div class="history-stat">
                    <span>History Limit</span>
                    <strong>100</strong>
                </div>

            </div>

            <div class="history-panel">

                <div class="history-panel-header">
                    <div>
                        <h2>Recent Activity</h2>
                        <p>
                            Showing latest <?= number_format(count($scans)) ?>
                            of <?= number_format($totalScans) ?> scans
                        </p>
                    </div>
                </div>

                <?php if (empty($scans)): ?>

                    <div class="history-empty">
                        <div class="history-empty-icon">⌕</div>
                        <h3>No scans yet</h3>
                        <p>Your completed scans will appear here.</p>

                        <a href="<?= historyEscape(BASE_PATH) ?>/scanner/url">
                            Start your first scan →
                        </a>
                    </div>

                <?php else: ?>

                    <div class="history-table-wrapper">

                        <table class="history-table">

                            <thead>
                                <tr>
                                    <th>SCAN</th>
                                    <th>TYPE</th>
                                    <th>DATE</th>
                                    <th>STATUS</th>
                                    <th>RISK</th>
                                    <th>SCORE</th>
                                    <th>ACTION</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php foreach ($scans as $scan): ?>

                                    <tr>

                                        <td>
                                            <div class="history-input">
                                                <?= historyEscape(
                                                    mb_strimwidth(
                                                        (string) $scan['input_value'],
                                                        0,
                                                        45,
                                                        '...'
                                                    )
                                                ) ?>
                                            </div>

                                            <small>
                                                #<?= (int) $scan['id'] ?>
                                            </small>
                                        </td>

                                        <td>
                                            <?= historyEscape(
                                                strtoupper($scan['scan_type'])
                                            ) ?>
                                        </td>

                                        <td>
                                            <?= historyEscape(
                                                date(
                                                    'd M Y, h:i A',
                                                    strtotime($scan['created_at'])
                                                )
                                            ) ?>
                                        </td>

                                        <td>
                                            <span class="history-status">
                                                <?= historyEscape(
                                                    ucfirst($scan['status'])
                                                ) ?>
                                            </span>
                                        </td>

                                        <td>
                                            <span class="risk-badge risk-<?= historyRiskClass($scan['risk_level']) ?>">
                                                <?= historyEscape(
                                                    ucfirst($scan['risk_level'])
                                                ) ?>
                                            </span>
                                        </td>

                                        <td>
                                            <?= $scan['risk_score'] !== null
                                                ? (int) $scan['risk_score'] . '/100'
                                                : 'N/A' ?>
                                        </td>

                                        <td>
                                            <a class="history-view-link"
                                               href="<?= historyEscape(BASE_PATH) ?>/history?id=<?= (int) $scan['id'] ?>">
                                                View Report →
                                            </a>
                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                <?php endif; ?>

            </div>

        </section>

    </main>

</div>

</body>
</html>
