
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SCAMSHIELD - Dashboard</title>

    <link rel="stylesheet"
          href="<?= htmlspecialchars(BASE_PATH) ?>/assets/css/style.css">
</head>
<body>
<?php
$isLoggedIn = !empty($_SESSION['user_id']);
$userName = htmlspecialchars($_SESSION['user_name'] ?? 'User', ENT_QUOTES, 'UTF-8');
?>

<div class="app">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">S</div>
            <div>
                <h2>SCAM<span>SHIELD</span></h2>
                <small>CYBER SECURITY PLATFORM</small>
            </div>
        </div>

        <p class="nav-label">MAIN MENU</p>

        <nav>
            <a href="<?= htmlspecialchars(BASE_PATH) ?>/"
               class="nav-link active">
                <span>◈</span>
                <span>Dashboard</span>
            </a>

            <a href="<?= htmlspecialchars(BASE_PATH) ?>/scanner/url"
               class="nav-link">
                <span>◎</span>
                <span>URL Scanner</span>
            </a>

            <!-- QR SCANNER -->
            <a href="<?= htmlspecialchars(BASE_PATH) ?>/scanner/qr"
               class="nav-link">
                <span>▦</span>
                <span>QR Scanner</span>
            </a>

            <?php if ($isLoggedIn): ?>
                <a href="<?= htmlspecialchars(BASE_PATH) ?>/history"
                   class="nav-link">
                    <span>▤</span>
                    <span>Scan History</span>
                </a>
            <?php endif; ?>

            <a href="#protection" class="nav-link">
                <span>⬡</span>
                <span>Protection</span>
            </a>
        </nav>

        <div class="sidebar-bottom">

            <div class="system-status">
                <span class="status-dot"></span>
                <div>
                    <strong>System Online</strong>
                    <small>Local development mode</small>
                </div>
            </div>

            <div class="profile">
                <div class="avatar">
                    <?= $isLoggedIn ? strtoupper(substr($userName, 0, 1)) : 'G' ?>
                </div>
                <div>
                    <strong><?= $isLoggedIn ? $userName : 'Guest User' ?></strong>
                    <small><?= $isLoggedIn ? 'Registered Account' : 'Guest Access' ?></small>
                </div>
            </div>

        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">

        <header class="topbar">
            <div>
                <span class="breadcrumb">Workspace /</span>
                <strong>Dashboard</strong>
            </div>

            <div class="top-actions">
                <span class="environment">● LOCAL ENVIRONMENT</span>

                <?php if ($isLoggedIn): ?>
                    <form action="<?= htmlspecialchars(BASE_PATH) ?>/logout" method="POST">
                        <input type="hidden" name="csrf_token"
                               value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                        <button type="submit" class="text-button">Logout</button>
                    </form>
                <?php else: ?>
                    <a class="text-button"
                       href="<?= htmlspecialchars(BASE_PATH) ?>/login">Login</a>
                <?php endif; ?>
            </div>
        </header>

        <div class="content" id="overview">

            <!-- GUEST MODE -->
            <?php if (!$isLoggedIn): ?>
                <div class="guest-banner">
                    <div>
                        <strong>Guest Mode</strong>
                        <p><?= GuestAccess::remainingScans() ?> free scans remaining</p>
                    </div>

                    <a href="<?= htmlspecialchars(BASE_PATH) ?>/register">
                        Create Free Account
                    </a>
                </div>
            <?php endif; ?>

            <!-- WELCOME -->
            <section class="welcome">
                <div>
                    <p class="eyebrow">SECURITY OPERATIONS CENTER</p>

                    <h1>
                        Welcome back,
                        <span><?= $isLoggedIn ? $userName : 'Guest' ?></span>
                    </h1>

                    <p class="muted">
                        Your central workspace for detecting suspicious links,
                        messages, QR codes and files.
                    </p>
                </div>

                <div class="shield-art">⬡</div>
            </section>

            <!-- STATISTICS -->
            <div class="stats-grid">

                <div class="stat-card">
                    <div class="stat-icon blue">⌕</div>
                    <p>Total Scans</p>
                    <h2><?= number_format($totalScans) ?></h2>
                    <small>Completed scans</small>
                </div>

                <div class="stat-card">
                    <div class="stat-icon red">⚠</div>
                    <p>Threats Detected</p>
                    <h2><?= number_format($threatsDetected) ?></h2>
                    <small>Suspicious and malicious scans</small>
                </div>

                <div class="stat-card">
                    <div class="stat-icon green">✓</div>
                    <p>Safe Results</p>
                    <h2><?= number_format($safeResults) ?></h2>
                    <small>Successfully completed safe scans</small>
                </div>

                <div class="stat-card">
                    <div class="stat-icon purple">◈</div>
                    <p>Protection Status</p>
                    <h2>Ready</h2>
                    <small>Development environment</small>
                </div>

            </div>

            <!-- SCANNERS -->
            <div class="section-heading" id="scanners">
                <h2>Security Scanners</h2>
                <span class="coming-soon">MODULES IN DEVELOPMENT</span>
            </div>

            <div class="scanner-grid">

                <div class="scanner-card">
                    <div class="scanner-icon blue">🔗</div>
                    <h3>URL Scanner</h3>
                    <p>Check suspicious links and identify potential phishing websites.</p>
                    <a class="card-action"
                       href="<?= htmlspecialchars(BASE_PATH) ?>/scanner/url">
                       Open URL Scanner →
                    </a>
                </div>

                <div class="scanner-card">
                    <div class="scanner-icon purple">▦</div>
                    <h3>QR Scanner</h3>
                    <p>Decode QR codes and inspect their destination URLs.</p>
                    <a class="card-action"
                       href="<?= htmlspecialchars(BASE_PATH) ?>/scanner/qr">
                       Open QR Scanner →
                    </a>
                </div>

                <div class="scanner-card">
                    <div class="scanner-icon orange">✉</div>
                    <h3>Message Scanner</h3>
                    <p>Identify suspicious messages, scam language and malicious links.</p>
                    <span class="card-action">Coming soon</span>
                </div>

                <div class="scanner-card">
                    <div class="scanner-icon red">▤</div>
                    <h3>File Scanner</h3>
                    <p>Inspect uploaded files using safe file analysis and hash checks.</p>
                    <span class="card-action">Coming soon</span>
                </div>

            </div>

            <!-- BOTTOM PANELS -->
            <div class="bottom-grid">

                <section class="panel" id="activity">
                    <div class="panel-heading">
                        <h3>Recent Activity</h3>
                    </div>

                    <?php if (!empty($recentScans)): ?>

                        <div class="activity-list">

                            <?php foreach ($recentScans as $scan): ?>

                                <div class="activity-item">

                                    <div class="activity-info">
                                        <strong>
                                            <?= htmlspecialchars($scan['scan_type'], ENT_QUOTES, 'UTF-8') ?>
                                            Scan
                                        </strong>

                                        <p>
                                            <?= htmlspecialchars($scan['input_value'], ENT_QUOTES, 'UTF-8') ?>
                                        </p>

                                        <small>
                                            <?= htmlspecialchars($scan['created_at'], ENT_QUOTES, 'UTF-8') ?>
                                        </small>
                                    </div>

                                    <div class="activity-result">
                                        <strong>
                                            <?= htmlspecialchars(ucfirst($scan['risk_level']), ENT_QUOTES, 'UTF-8') ?>
                                        </strong>

                                        <small>
                                            Score: <?= (int) $scan['risk_score'] ?>/100
                                        </small>
                                    </div>

                                    <a href="<?= htmlspecialchars(BASE_PATH) ?>/history?id=<?= (int) $scan['id'] ?>">
                                        View Report →
                                    </a>

                                </div>

                            <?php endforeach; ?>

                        </div>

                    <?php else: ?>

                        <div class="empty-state">
                            <span>◷</span>
                            <strong>No scans yet</strong>
                            <p>Your scan history will appear here.</p>
                        </div>

                    <?php endif; ?>

                </section>

                <section class="panel" id="protection">
                    <div class="panel-heading">
                        <h3>System Protection</h3>
                    </div>

                    <div class="protection">
                        <div class="protection-icon">⬡</div>
                        <h3>SCAMSHIELD is ready</h3>
                        <p>
                            Your application environment is running.
                            Detection modules are being developed.
                        </p>
                        <span class="coming-soon">DEVELOPMENT MODE</span>
                    </div>
                </section>

            </div>

            <footer>
                SCAMSHIELD © <?= date('Y') ?> · Stay Alert. Stay Protected.
            </footer>

        </div>
    </main>
</div>
</body>
</html>
