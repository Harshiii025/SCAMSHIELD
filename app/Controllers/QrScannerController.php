
<?php

class QrScannerController
{
    private $db;
    private $analyzer;
    private $urlhaus;
    private $riskScorer;

    public function __construct()
    {
        $config = require dirname(__DIR__, 2) . '/config/database.php';

        // $this->db = Database::connect($config);
        $this->db = Database::getConnection($config);
        $this->analyzer = new UrlAnalysisService();
        $this->urlhaus = new UrlhausService();
        $this->riskScorer = new RiskScoringService();
    }

    public function index()
    {
        require dirname(__DIR__) . '/Views/scanner/qr.php';
    }

    public function scan()
    {
        if (
            $_SERVER['REQUEST_METHOD'] !== 'POST' ||
            empty($_POST['csrf_token']) ||
            !hash_equals(
                $_SESSION['csrf_token'] ?? '',
                $_POST['csrf_token']
            )
        ) {
            http_response_code(403);
            exit('Invalid security token.');
        }

        if (!GuestAccess::canScan()) {
            header('Location: ' . BASE_PATH . '/scanner/qr');
            exit;
        }

        try {
            $decodedUrl = $_POST['decoded_url'] ?? '';

            if (!is_string($decodedUrl)) {
                throw new InvalidArgumentException(
                    'Invalid QR code data.'
                );
            }

            $decodedUrl = trim($decodedUrl);

            if ($decodedUrl === '') {
                throw new InvalidArgumentException(
                    'No URL was decoded from the QR image.'
                );
            }

            // Analyze the decoded URL using the existing URL scanner.
            $analysis = $this->analyzer->analyze($decodedUrl);

            // Check the URL against URLhaus threat intelligence.
            $intel = $this->urlhaus->lookup($analysis['url']);

            // Calculate the final risk score.
            $result = $this->riskScorer->assess(
                $analysis['score'],
                $intel['status']
            );

            $indicators = array_merge(
                $analysis['indicators'],
                $result['indicators'] ?? []
            );

            $explanation = $analysis['explanation'];

            if (!empty($intel['message'])) {
                $explanation .= ' URLhaus: ' . $intel['message'];
            }

            $this->db->beginTransaction();

            // Save QR scan.
            $stmt = $this->db->prepare(
                "INSERT INTO scans
                (
                    user_id,
                    scan_type,
                    input_value,
                    status,
                    risk_level,
                    risk_score
                )
                VALUES (?, 'qr', ?, 'completed', ?, ?)"
            );

            $userId = $_SESSION['user_id'] ?? null;

            $stmt->execute([
                $userId,
                $analysis['url'],
                $result['risk_level'],
                $result['score']
            ]);

            $scanId = $this->db->lastInsertId();

            // Save detailed scan results.
            $stmt = $this->db->prepare(
                "INSERT INTO scan_results
                (
                    scan_id,
                    rule_based_score,
                    threat_intel_score,
                    explanation,
                    indicators
                )
                VALUES (?, ?, ?, ?, ?)"
            );

            $stmt->execute([
                $scanId,
                $result['rule_based_score'],
                $result['threat_intel_score'],
                $explanation,
                json_encode($indicators)
            ]);

            $this->db->commit();

            // Count the scan only after successful database storage.
            GuestAccess::recordScan();

            $_SESSION['last_qr_scan'] = [
                'scan_id' => $scanId,
                'url' => $analysis['url'],
                'score' => $result['score'],
                'risk_level' => $result['risk_level'],
                'rule_based_score' => $result['rule_based_score'],
                'threat_intel_score' => $result['threat_intel_score'],
                'indicators' => $indicators,
                'explanation' => $explanation,
                'urlhaus_status' => $intel['status']
            ];

            unset($_SESSION['qr_scan_error']);

        } catch (InvalidArgumentException $e) {
            $_SESSION['qr_scan_error'] = $e->getMessage();

        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            error_log('QR Scanner Error: ' . $e->getMessage());

            $_SESSION['qr_scan_error'] =
                'Something went wrong while scanning the QR code.';
        }

        header('Location: ' . BASE_PATH . '/scanner/qr');
        exit;
    }
}
