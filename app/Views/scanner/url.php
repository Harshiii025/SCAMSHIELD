
<?php
$result = $_SESSION['last_url_scan'] ?? null;
$error = $_SESSION['url_scan_error'] ?? null;

unset($_SESSION['last_url_scan'], $_SESSION['url_scan_error']);

$isGuest = GuestAccess::isGuest();
$remaining = GuestAccess::remainingScans();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>URL Scanner - SCAMSHIELD</title>
    <link rel="stylesheet" href="<?= htmlspecialchars(BASE_PATH) ?>/assets/css/style.css">

    <style>
        .scanner-content { max-width: 900px; margin: auto; padding: 40px 25px; }
        .scanner-box { background: var(--panel); border: 1px solid var(--border); border-radius: 14px; padding: 28px; margin-top: 25px; }
        .url-input { width: 100%; padding: 15px; margin: 18px 0; background: #090d16; border: 1px solid var(--border); border-radius: 8px; color: white; }
        .scan-button { background: #397cf3; color: white; border: 0; padding: 13px 22px; border-radius: 8px; }
        .scan-button:disabled { opacity: .5; cursor: not-allowed; }
        .result { margin-top: 25px; padding: 22px; background: var(--panel2); border: 1px solid var(--border); border-radius: 10px; }
        .risk { font-size: 20px; font-weight: 800; text-transform: uppercase; margin: 12px 0; }
        .safe { color: #35c995; }
        .suspicious { color: #ffb36d; }
        .malicious { color: #ff777f; }
        .indicator-list { padding-left: 22px; line-height: 2; color: var(--muted); }
        .error-message { background: #42232e; color: #ffb3b8; padding: 14px; border-radius: 8px; margin-top: 20px; }
        .back-link { color: #75aaff; text-decoration: none; }
        .disclaimer { color: var(--muted); font-size: 11px; line-height: 1.7; margin-top: 18px; }
    </style>
</head>

<body>

<div class="scanner-content">

    <a class="back-link" href="<?= htmlspecialchars(BASE_PATH) ?>/">
        ← Back to Dashboard
    </a>

    <div class="section-heading">
        <h2>URL Security Scanner</h2>
        <span class="coming-soon">RULE-BASED ANALYSIS</span>
    </div>

    <p class="muted">
        Check a URL for suspicious patterns and potential phishing indicators.
    </p>

    <?php if ($isGuest): ?>
        <div class="guest-banner">
            <div>
                <strong>Guest Mode</strong>
                <p><?= $remaining ?> free scans remaining</p>
            </div>
            <a href="<?= htmlspecialchars(BASE_PATH) ?>/register">Create Account</a>
        </div>
    <?php endif; ?>

    <section class="scanner-box">

        <h3>Enter URL to analyse</h3>

        <form action="<?= htmlspecialchars(BASE_PATH) ?>/scanner/url"
              method="POST">

            <input type="hidden" name="csrf_token"
                   value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

            <input
                class="url-input"
                type="text"
                name="url"
                placeholder="https://example.com"
                maxlength="2048"
                required
                autocomplete="url"
            >

            <button class="scan-button" type="submit"
                <?= $isGuest && $remaining <= 0 ? 'disabled' : '' ?>>
                Analyse URL
            </button>
        </form>

        <p class="disclaimer">
            Never enter passwords, private tokens or confidential information.
            SCAMSHIELD currently analyses URL patterns and does not visit the website.
        </p>

    </section>

    <?php if ($error): ?>
        <div class="error-message">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>

            <?php if ($isGuest && $remaining <= 0): ?>
                <p><a href="<?= htmlspecialchars(BASE_PATH) ?>/register">Register for unlimited scans</a></p>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if ($result): ?>

        <section class="result">

            <p class="eyebrow">SCAN RESULT #<?= (int)$result['scan_id'] ?></p>

            <h3>Analysis complete</h3>

            <p class="muted">
                <?= htmlspecialchars($result['url'], ENT_QUOTES, 'UTF-8') ?>
            </p>

            <div class="risk <?= htmlspecialchars($result['risk_level']) ?>">
                <?= htmlspecialchars($result['risk_level']) ?>
            </div>
            <div class="urlhaus-result">
    <strong>URLhaus Threat Intelligence:</strong>

    <?php
    $urlhausStatus = $result['urlhaus_status'] ?? 'unavailable';

    if ($urlhausStatus === 'listed'):
    ?>
        <span style="color:#ff777f;">Listed — Potential malware URL</span>

    <?php elseif ($urlhausStatus === 'not_listed'): ?>
        <span style="color:#35c995;">Not listed — No match found</span>

    <?php else: ?>
        <span style="color:#ffb36d;">Unavailable — Could not verify</span>
    <?php endif; ?>
</div>

            <h2><?= (int)$result['score'] ?>/100 Risk Score</h2>

            <div class="section-heading">
                <h3>Detection Indicators</h3>
            </div>

            <ul class="indicator-list">
                <?php foreach ($result['indicators'] as $indicator): ?>
                    <li><?= htmlspecialchars($indicator, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>

            <p class="disclaimer">
                <?= htmlspecialchars($result['explanation'], ENT_QUOTES, 'UTF-8') ?>
            </p>

        </section>

    <?php endif; ?>

</div>

</body>
</html>
