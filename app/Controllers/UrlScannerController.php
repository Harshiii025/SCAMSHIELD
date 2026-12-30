
<?php

class UrlScannerController
{
    private $db;
    private $analyzer;
    private $urlhaus;

    public function __construct()
    {
        $config = require dirname(__DIR__, 2) . '/config/database.php';

        $this->db = Database::getConnection($config);
        $this->analyzer = new UrlAnalysisService();
        $this->urlhaus = new UrlhausService();
    }

    public function index()
    {
        require dirname(__DIR__) . '/Views/scanner/url.php';
    }

    public function scan()
    {
        $token = $_POST['csrf_token'] ?? '';

        if (
            !is_string($token) ||
            !isset($_SESSION['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'], $token)
        ) {
            http_response_code(403);
            exit('Invalid security token. Refresh and try again.');
        }

        if (!GuestAccess::canScan()) {
            $_SESSION['url_scan_error'] =
                'Your 3 free guest scans have been used. Create an account to continue.';

            header('Location: ' . BASE_PATH . '/scanner/url');
            exit;
        }

        try {
            $url = trim($_POST['url'] ?? '');

            // Layer 1: Local rule-based analysis
            $result = $this->analyzer->analyze($url);

            // Layer 2: URLhaus threat intelligence
            $intel = $this->urlhaus->lookup($url);

            $threatIntelScore = null;

            if ($intel['status'] === 'listed') {
                $threatIntelScore = 100;

                $result['score'] = 100;
                $result['risk_level'] = 'malicious';

                $result['indicators'][] =
                    'URLhaus reports this URL as associated with malware distribution.';

            } elseif ($intel['status'] === 'not_listed') {
                $threatIntelScore = 0;

                $result['indicators'][] =
                    'URL was not found in the URLhaus database. This does not prove it is safe.';

            } else {
                $result['indicators'][] =
                    'URLhaus check was unavailable. Only local analysis was used.';
            }

            $result['explanation'] .=
                ' URLhaus status: ' . $intel['status'] . '.';

            $this->db->beginTransaction();

            $userId = !empty($_SESSION['user_id'])
                ? (int) $_SESSION['user_id']
                : null;

            $statement = $this->db->prepare(
                "INSERT INTO scans
                (user_id, scan_type, input_value, status, risk_level, risk_score)
                VALUES (:user_id, 'url', :input_value, 'completed', :risk_level, :risk_score)"
            );

            $statement->execute([
                ':user_id' => $userId,
                ':input_value' => $result['url'],
                ':risk_level' => $result['risk_level'],
                ':risk_score' => $result['score']
            ]);

            $scanId = $this->db->lastInsertId();

            $statement = $this->db->prepare(
                "INSERT INTO scan_results
                (scan_id, rule_based_score, threat_intel_score, explanation, indicators)
                VALUES (:scan_id, :rule_score, :intel_score, :explanation, :indicators)"
            );

            $statement->execute([
                ':scan_id' => $scanId,
                ':rule_score' => $this->analyzer->analyze($url)['score'],
                ':intel_score' => $threatIntelScore,
                ':explanation' => $result['explanation'],
                ':indicators' => json_encode($result['indicators'])
            ]);

            $this->db->commit();

            if (!GuestAccess::recordScan()) {
                throw new RuntimeException('Guest scan limit reached.');
            }

            $result['scan_id'] = $scanId;
            $result['urlhaus_status'] = $intel['status'];

            $_SESSION['last_url_scan'] = $result;

        } catch (InvalidArgumentException $e) {
            $_SESSION['url_scan_error'] = $e->getMessage();

        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            error_log('URL Scanner Error: ' . $e->getMessage());

            $_SESSION['url_scan_error'] =
                'The scan could not be completed. Please try again.';
        }

        header('Location: ' . BASE_PATH . '/scanner/url');
        exit;
    }
}
