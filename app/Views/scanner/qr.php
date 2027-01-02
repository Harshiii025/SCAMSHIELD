
<?php

$result = $_SESSION['last_qr_scan'] ?? null;
$error = $_SESSION['qr_scan_error'] ?? null;

unset($_SESSION['last_qr_scan'], $_SESSION['qr_scan_error']);

$isGuest = GuestAccess::isGuest();
$remaining = GuestAccess::remainingScans();
$guestBlocked = $isGuest && $remaining <= 0;

$basePath = htmlspecialchars(BASE_PATH, ENT_QUOTES, 'UTF-8');

function qrEscape($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$risk = 'unknown';

if ($result) {
    $allowedRisks = ['safe', 'suspicious', 'malicious'];

    $risk = in_array($result['risk_level'] ?? '', $allowedRisks, true)
        ? $result['risk_level']
        : 'unknown';
}

$score = $result ? max(0, min(100, (int) $result['score'])) : 0;
$urlhausStatus = $result['urlhaus_status'] ?? 'unavailable';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>QR Security Scanner - SCAMSHIELD</title>

    <link rel="stylesheet"
          href="<?= $basePath ?>/assets/css/style.css">

    <link rel="stylesheet"
          href="<?= $basePath ?>/assets/css/qr.css">
</head>

<body class="qr-page">

<div class="qr-container">

    <!-- Top navigation -->
    <div class="qr-top-navigation">

        <a href="<?= $basePath ?>/" class="qr-back-link">
            <span>←</span> Dashboard
        </a>

        <div class="qr-system-indicator">
            <span class="qr-online-dot"></span>
            SECURITY ENGINE ONLINE
        </div>

    </div>

    <!-- Header -->
    <header class="qr-header">

        <div class="qr-header-content">

            <div class="qr-eyebrow">
                <span class="qr-eyebrow-icon">▦</span>
                SECURITY ANALYSIS MODULE
            </div>

            <h1>
                QR Code
                <span>Security Scanner</span>
            </h1>

            <p>
                Decode QR codes and inspect their destination URLs
                for phishing, suspicious patterns and known threats.
            </p>

            <div class="qr-header-tags">
                <span>URL Analysis</span>
                <span>Threat Intelligence</span>
                <span>Risk Assessment</span>
            </div>

        </div>

        <div class="qr-header-visual">

            <div class="qr-visual-glow"></div>

            <div class="qr-visual-frame">

                <div class="qr-corner qr-corner-tl"></div>
                <div class="qr-corner qr-corner-tr"></div>
                <div class="qr-corner qr-corner-bl"></div>
                <div class="qr-corner qr-corner-br"></div>

                <div class="qr-pattern">
                    <span>▦</span>
                </div>

                <div class="qr-scan-line"></div>

            </div>

            <div class="qr-visual-label">
                <span></span> QR ANALYSIS READY
            </div>

        </div>

    </header>

    <!-- Guest Banner -->
    <?php if ($isGuest): ?>

        <div class="qr-guest-banner">

            <div class="qr-guest-icon">◈</div>

            <div class="qr-guest-info">
                <strong>Guest Access</strong>
                <p>
                    <?= (int) $remaining ?> free scans remaining
                </p>
            </div>

            <a href="<?= $basePath ?>/register">
                Create Account →
            </a>

        </div>

    <?php endif; ?>

    <!-- Main Layout -->
    <div class="qr-main-grid">

        <!-- Upload Section -->
        <section class="qr-card qr-upload-card">

            <div class="qr-card-heading">

                <div>
                    <span class="qr-section-number">01 / INPUT</span>
                    <h2>Upload QR Image</h2>
                    <p>Select an image containing a QR code.</p>
                </div>

                <div class="qr-heading-icon">▦</div>

            </div>

            <form id="qrForm"
                  method="POST"
                  action="<?= $basePath ?>/scanner/qr">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= qrEscape($_SESSION['csrf_token'] ?? '') ?>">

                <input type="hidden"
                       name="decoded_url"
                       id="decodedUrl">

                <label class="qr-dropzone" for="qrFile" id="qrDropzone">

                    <input type="file"
                           id="qrFile"
                           accept="image/png,image/jpeg,image/webp"
                           <?= $guestBlocked ? 'disabled' : '' ?>>

                    <div class="qr-upload-icon">
                        <svg viewBox="0 0 64 64" fill="none"
                             xmlns="http://www.w3.org/2000/svg">

                            <rect x="8" y="8" width="18" height="18"
                                  rx="2" stroke="currentColor" stroke-width="3"/>

                            <rect x="13" y="13" width="8" height="8"
                                  fill="currentColor"/>

                            <rect x="38" y="8" width="18" height="18"
                                  rx="2" stroke="currentColor" stroke-width="3"/>

                            <rect x="43" y="13" width="8" height="8"
                                  fill="currentColor"/>

                            <rect x="8" y="38" width="18" height="18"
                                  rx="2" stroke="currentColor" stroke-width="3"/>

                            <rect x="13" y="43" width="8" height="8"
                                  fill="currentColor"/>

                            <path d="M38 38H44V44H38V38ZM50 38H56V44H50V38ZM38 50H44V56H38V50ZM50 50H56V56H50V50Z"
                                  fill="currentColor"/>

                        </svg>
                    </div>

                    <h3>Drop your QR image here</h3>

                    <p>or click to browse files from your device</p>

                    <span class="qr-browse-button">
                        Choose Image
                    </span>

                    <div class="qr-file-requirements">
                        PNG · JPG · JPEG · WEBP
                        <span>Maximum 5 MB</span>
                    </div>

                </label>

                <!-- Preview -->
                <div class="qr-preview" id="qrPreview">

                    <div class="qr-preview-image">
                        <img id="previewImage" alt="Selected QR code">
                    </div>

                    <div class="qr-file-details">

                        <strong id="fileName">Selected image</strong>

                        <span id="fileSize"></span>

                    </div>

                    <button type="button"
                            class="qr-remove-button"
                            id="removeImage">
                        Remove
                    </button>

                </div>

                <!-- Error -->
                <div class="qr-message qr-error"
                     id="qrError"
                     role="alert"
                     style="display:none"></div>

                <!-- Success -->
                <div class="qr-message qr-success"
                     id="qrSuccess"
                     role="status"
                     style="display:none"></div>

                <button class="qr-analyse-button"
                        type="button"
                        id="decodeButton"
                        disabled>

                    <span class="qr-button-icon">⌕</span>
                    <span id="decodeButtonText">Decode & Analyse QR</span>
                    <span class="qr-button-arrow">→</span>

                </button>

            </form>

            <div class="qr-privacy-note">

                <span>◈</span>

                <p>
                    <strong>Privacy protected.</strong>
                    QR decoding happens inside your browser.
                    Only the extracted URL is submitted for analysis.
                </p>

            </div>

        </section>

        <!-- Information Panel -->
        <aside class="qr-side-panel">

            <div class="qr-card qr-how-card">

                <span class="qr-section-number">HOW IT WORKS</span>

                <h2>Three layers of protection.</h2>

                <div class="qr-process-list">

                    <div class="qr-process-item">

                        <div class="qr-process-icon">01</div>

                        <div>
                            <strong>QR Decoding</strong>
                            <p>Extract the destination URL from the image.</p>
                        </div>

                    </div>

                    <div class="qr-process-line"></div>

                    <div class="qr-process-item">

                        <div class="qr-process-icon">02</div>

                        <div>
                            <strong>URL Analysis</strong>
                            <p>Inspect suspicious patterns and URL structure.</p>
                        </div>

                    </div>

                    <div class="qr-process-line"></div>

                    <div class="qr-process-item">

                        <div class="qr-process-icon">03</div>

                        <div>
                            <strong>Threat Intelligence</strong>
                            <p>Check URLhaus and calculate the final risk score.</p>
                        </div>

                    </div>

                </div>

            </div>

            <div class="qr-warning-card">

                <div class="qr-warning-heading">
                    <span>⚠</span>
                    Stay Alert
                </div>

                <p>
                    QR codes can hide phishing links and malicious
                    destinations. Never open an unknown URL before
                    checking it.
                </p>

                <div class="qr-warning-footer">
                    SCAMSHIELD SECURITY TIP
                </div>

            </div>

        </aside>

    </div>

    <!-- Server Error -->
    <?php if ($error): ?>

        <div class="qr-server-error">

            <strong>Scan could not be completed</strong>

            <p><?= qrEscape($error) ?></p>

            <?php if ($guestBlocked): ?>
                <a href="<?= $basePath ?>/register">
                    Register for unlimited scans →
                </a>
            <?php endif; ?>

        </div>

    <?php endif; ?>

    <!-- Result -->
    <?php if ($result): ?>

        <section class="qr-result-section">

            <div class="qr-result-heading">

                <div>
                    <span class="qr-section-number">02 / SECURITY REPORT</span>

                    <h2>Analysis Complete</h2>

                    <p>
                        QR Scan #<?= (int) $result['scan_id'] ?>
                        · Destination security assessment
                    </p>
                </div>

                <span class="qr-result-complete">
                    <span></span> ANALYSIS COMPLETED
                </span>

            </div>

            <div class="qr-result-grid">

                <!-- Risk Score -->
                <div class="qr-card qr-score-card">

                    <span class="qr-section-number">OVERALL RISK SCORE</span>

                    <div class="qr-score-circle qr-score-<?= qrEscape($risk) ?>">

                        <div>
                            <strong><?= $score ?></strong>
                            <span>/ 100</span>
                        </div>

                    </div>

                    <div class="qr-risk-status qr-risk-status-<?= qrEscape($risk) ?>">
                        <?= qrEscape(strtoupper($risk)) ?>
                    </div>

                    <p class="qr-score-description">
                        Risk assessment based on available URL analysis
                        and threat intelligence results.
                    </p>

                </div>

                <!-- URL and details -->
                <div class="qr-card qr-details-card">

                    <div class="qr-detail-heading">
                        <div>
                            <span class="qr-section-number">SCAN DETAILS</span>
                            <h3>Destination Analysis</h3>
                        </div>
                    </div>

                    <div class="qr-detail-block">

                        <span>EXTRACTED URL</span>

                        <p class="qr-extracted-url">
                            <?= qrEscape($result['url']) ?>
                        </p>

                    </div>

                    <div class="qr-detail-metrics">

                        <div>
                            <span>Rule-Based Score</span>
                            <strong>
                                <?= (int) $result['rule_based_score'] ?>/100
                            </strong>
                        </div>

                        <div>
                            <span>Threat Intelligence</span>

                            <?php if ($urlhausStatus === 'listed'): ?>
                                <strong class="qr-metric-danger">Listed</strong>
                            <?php elseif ($urlhausStatus === 'not_listed'): ?>
                                <strong class="qr-metric-safe">Not Listed</strong>
                            <?php else: ?>
                                <strong class="qr-metric-warning">Unavailable</strong>
                            <?php endif; ?>

                        </div>

                    </div>

                    <div class="qr-intelligence-status">

                        <span class="qr-intelligence-dot qr-intel-<?= qrEscape($urlhausStatus) ?>"></span>

                        <?php if ($urlhausStatus === 'listed'): ?>
                            URLhaus identified a threat match.
                        <?php elseif ($urlhausStatus === 'not_listed'): ?>
                            No URLhaus match found. This does not guarantee safety.
                        <?php else: ?>
                            Threat intelligence could not verify this URL.
                        <?php endif; ?>

                    </div>

                </div>

            </div>

            <!-- Indicators -->
            <div class="qr-card qr-analysis-card">

                <div class="qr-analysis-card-heading">
                    <div>
                        <span class="qr-section-number">DETECTION DETAILS</span>
                        <h3>Security Indicators</h3>
                    </div>
                </div>

                <?php if (!empty($result['indicators'])): ?>

                    <ul class="qr-result-indicators">

                        <?php foreach ($result['indicators'] as $indicator): ?>

                            <li>
                                <span>●</span>
                                <?= qrEscape($indicator) ?>
                            </li>

                        <?php endforeach; ?>

                    </ul>

                <?php else: ?>

                    <p class="qr-no-indicators">
                        No suspicious indicators were recorded.
                    </p>

                <?php endif; ?>

                <div class="qr-explanation">

                    <span>ANALYSIS EXPLANATION</span>

                    <p>
                        <?= qrEscape($result['explanation'] ?? 'No explanation available.') ?>
                    </p>

                </div>

            </div>

            <!-- Result Actions -->
            <div class="qr-result-actions">

                <a href="<?= $basePath ?>/scanner/qr"
                   class="qr-secondary-action">
                    ↻ Scan Another QR
                </a>

                <?php if (!$isGuest): ?>

                    <a href="<?= $basePath ?>/history?id=<?= (int) $result['scan_id'] ?>"
                       class="qr-primary-action">
                        View Full Report →
                    </a>

                <?php endif; ?>

            </div>

        </section>

    <?php endif; ?>

    <footer class="qr-footer">
        SCAMSHIELD © <?= date('Y') ?> · Stay Alert. Stay Protected.
    </footer>

</div>

<script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.js"></script>

<script>
(function () {

    const fileInput = document.getElementById('qrFile');
    const decodeButton = document.getElementById('decodeButton');
    const buttonText = document.getElementById('decodeButtonText');
    const preview = document.getElementById('qrPreview');
    const previewImage = document.getElementById('previewImage');
    const fileName = document.getElementById('fileName');
    const fileSize = document.getElementById('fileSize');
    const errorBox = document.getElementById('qrError');
    const successBox = document.getElementById('qrSuccess');
    const decodedUrl = document.getElementById('decodedUrl');
    const form = document.getElementById('qrForm');
    const removeButton = document.getElementById('removeImage');

    const guestBlocked = <?= $guestBlocked ? 'true' : 'false' ?>;

    let selectedFile = null;
    let imageObjectUrl = null;
    let isProcessing = false;

    function showError(message) {
        errorBox.textContent = message;
        errorBox.style.display = 'block';
        successBox.style.display = 'none';
    }

    function showSuccess(message) {
        successBox.textContent = message;
        successBox.style.display = 'block';
        errorBox.style.display = 'none';
    }

    function resetMessages() {
        errorBox.style.display = 'none';
        successBox.style.display = 'none';
    }

    function updateButton() {
        decodeButton.disabled = guestBlocked || !selectedFile || isProcessing;
    }

    function clearPreview() {
        if (imageObjectUrl) {
            URL.revokeObjectURL(imageObjectUrl);
            imageObjectUrl = null;
        }

        previewImage.removeAttribute('src');
        preview.style.display = 'none';
        selectedFile = null;
        decodedUrl.value = '';
        fileInput.value = '';

        fileName.textContent = '';
        fileSize.textContent = '';

        updateButton();
    }

    fileInput.addEventListener('change', function () {

        resetMessages();

        selectedFile = fileInput.files[0] || null;
        decodedUrl.value = '';

        if (!selectedFile) {
            updateButton();
            return;
        }

        const allowedTypes = [
            'image/png',
            'image/jpeg',
            'image/webp'
        ];

        if (!allowedTypes.includes(selectedFile.type)) {
            showError('Invalid file type. Choose a PNG, JPG or WEBP image.');
            clearPreview();
            return;
        }

        if (selectedFile.size > 5 * 1024 * 1024) {
            showError('Image size must not exceed 5 MB.');
            clearPreview();
            return;
        }

        if (imageObjectUrl) {
            URL.revokeObjectURL(imageObjectUrl);
        }

        imageObjectUrl = URL.createObjectURL(selectedFile);

        previewImage.onload = function () {

            preview.style.display = 'flex';

            fileName.textContent = selectedFile.name;
            fileSize.textContent =
                (selectedFile.size / 1024).toFixed(1) + ' KB';

            updateButton();

        };

        previewImage.onerror = function () {
            showError('Unable to read this image.');
            clearPreview();
        };

        previewImage.src = imageObjectUrl;

    });

    removeButton.addEventListener('click', function () {
        resetMessages();
        clearPreview();
    });

    decodeButton.addEventListener('click', function () {

        resetMessages();

        if (guestBlocked) {
            showError('Your free scan limit has been reached. Register to continue.');
            return;
        }

        if (!selectedFile) {
            showError('Select a QR code image first.');
            return;
        }

        if (typeof jsQR === 'undefined') {
            showError('QR decoder failed to load. Check your internet connection.');
            return;
        }

        isProcessing = true;
        updateButton();

        buttonText.textContent = 'Decoding QR Code...';

        try {

            const image = previewImage;
            const maxDimension = 1600;

            const scale = Math.min(
                1,
                maxDimension / Math.max(
                    image.naturalWidth,
                    image.naturalHeight
                )
            );

            const canvas = document.createElement('canvas');

            canvas.width = Math.max(
                1,
                Math.round(image.naturalWidth * scale)
            );

            canvas.height = Math.max(
                1,
                Math.round(image.naturalHeight * scale)
            );

            const context = canvas.getContext('2d', {
                willReadFrequently: true
            });

            if (!context) {
                throw new Error('Canvas unavailable');
            }

            context.drawImage(
                image,
                0,
                0,
                canvas.width,
                canvas.height
            );

            const imageData = context.getImageData(
                0,
                0,
                canvas.width,
                canvas.height
            );

            const code = jsQR(
                imageData.data,
                imageData.width,
                imageData.height,
                {
                    inversionAttempts: 'attemptBoth'
                }
            );

            if (!code || !code.data) {
                throw new Error('No QR code detected. Try a clearer image.');
            }

            const extracted = code.data.trim();

            let parsedUrl;

            try {
                parsedUrl = new URL(extracted);
            } catch (e) {
                throw new Error('This QR code does not contain a valid web URL.');
            }

            if (
                parsedUrl.protocol !== 'http:' &&
                parsedUrl.protocol !== 'https:'
            ) {
                throw new Error('Only HTTP and HTTPS URLs can be scanned.');
            }

            decodedUrl.value = extracted;

            showSuccess('QR decoded successfully. Starting security analysis...');

            buttonText.textContent = 'Submitting for Analysis...';

            form.submit();

            return;

        } catch (error) {

            showError(
                error.message || 'Unable to decode this image.'
            );

        }

        isProcessing = false;
        buttonText.textContent = 'Decode & Analyse QR';

        updateButton();

    });

    window.addEventListener('beforeunload', function () {
        if (imageObjectUrl) {
            URL.revokeObjectURL(imageObjectUrl);
        }
    });

})();
</script>

</body>
</html>
