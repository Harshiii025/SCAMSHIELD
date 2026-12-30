
<?php

class UrlScannerController
{
    private $db;
    private $analyzer;
    private $urlhaus;
    private $riskScorer;

    public function __construct()
    {
        $config = require dirname(__DIR__, 2) . '/config/database.php';

        $this->db = Database::getConnection($config);
        $this->analyzer = new UrlAnalysisService();
        $this->urlhaus = new UrlhausService();
        $this->riskScorer = new RiskScoringService();
    }

    public function index()
    {
        require dirname(__DIR__) . '/Views/scanner/url.php';
    }

    public function scan()
    {
        // Verify CSRF token
        $token = $_POST['csrf_token'] ?? '';

        if (
            !is_string($token) ||
            !isset($_SESSION['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'], $token)
        ) {
            http_response_code(403);
            exit('Invalid security token. Refresh and try again.');
        }

        // Check guest scan limit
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

            $ruleBasedScore = $result['score'];

            // Layer 2: URLhaus threat intelligence
            $intel = $this->urlhaus->lookup($url);

            // Layer 3: Dedicated risk scoring engine
            $riskAssessment = $this->riskScorer->assess(
                $ruleBasedScore,
                $intel['status']
            );

            // Apply final risk assessment
            $result['score'] = $riskAssessment['score'];
            $result['risk_level'] = $riskAssessment['risk_level'];

            // Preserve separate scoring evidence
            $threatIntelScore = $riskAssessment['threat_intel_score'];

            // Add URLhaus indicators exactly once
            $result['indicators'] = array_merge(
                $result['indicators'],
                $riskAssessment['indicators']
            );

            // Update explanation exactly once
            $result['explanation'] .=
                ' URLhaus status: ' . $intel['status'] . '.';

            // Start database transaction
            $this->db->beginTransaction();

            $userId = !empty($_SESSION['user_id'])
                ? (int) $_SESSION['user_id']
                : null;

            // Save main scan record
            $statement = $this->db->prepare(
                "INSERT INTO scans
                (
                    user_id,
                    scan_type,
                    input_value,
                    status,
                    risk_level,
                    risk_score
                )
                VALUES
                (
                    :user_id,
                    'url',
                    :input_value,
                    'completed',
                    :risk_level,
                    :risk_score
                )"
            );

            $statement->execute([
                ':user_id' => $userId,
                ':input_value' => $result['url'],
                ':risk_level' => $result['risk_level'],
                ':risk_score' => $result['score']
            ]);

            $scanId = $this->db->lastInsertId();

            // Save detailed scan results
            $statement = $this->db->prepare(
                "INSERT INTO scan_results
                (
                    scan_id,
                    rule_based_score,
                    threat_intel_score,
                    explanation,
                    indicators
                )
                VALUES
                (
                    :scan_id,
                    :rule_score,
                    :intel_score,
                    :explanation,
                    :indicators
                )"
            );

            $statement->execute([
                ':scan_id' => $scanId,
                ':rule_score' => $ruleBasedScore,
                ':intel_score' => $threatIntelScore,
                ':explanation' => $result['explanation'],
                ':indicators' => json_encode($result['indicators'])
            ]);

            // Commit database transaction
            $this->db->commit();

            // Record guest scan after successful database save
            if (!GuestAccess::recordScan()) {
                error_log('Guest scan limit reached after database commit.');
            }

            // Store result for display
            $result['scan_id'] = $scanId;
            $result['urlhaus_status'] = $intel['status'];
            $result['rule_based_score'] = $ruleBasedScore;
            $result['threat_intel_score'] = $threatIntelScore;

            $_SESSION['last_url_scan'] = $result;

            // Clear previous scan error
            unset($_SESSION['url_scan_error']);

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
