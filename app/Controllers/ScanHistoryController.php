
<?php

class ScanHistoryController
{
    private $db;

    public function __construct()
    {
        $config = require dirname(__DIR__, 2) . '/config/database.php';
        $this->db = Database::getConnection($config);
    }

    public function index()
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: ' . BASE_PATH . '/login');
            exit;
        }

        $userId = (int) $_SESSION['user_id'];

        // Individual scan report
        if (isset($_GET['id'])) {
            $scanId = filter_var(
                $_GET['id'],
                FILTER_VALIDATE_INT
            );

            if (!$scanId || $scanId < 1) {
                http_response_code(400);
                exit('Invalid scan ID.');
            }

            $statement = $this->db->prepare(
                "SELECT
                    s.*,
                    sr.rule_based_score,
                    sr.ai_score,
                    sr.threat_intel_score,
                    sr.explanation,
                    sr.indicators
                FROM scans s
                LEFT JOIN scan_results sr
                    ON sr.scan_id = s.id
                WHERE s.id = :scan_id
                AND s.user_id = :user_id
                LIMIT 1"
            );

            $statement->execute([
                ':scan_id' => $scanId,
                ':user_id' => $userId
            ]);

            $scan = $statement->fetch(PDO::FETCH_ASSOC);

            if (!$scan) {
                http_response_code(404);
                exit('Scan report not found.');
            }

            require dirname(__DIR__) . '/Views/history/detail.php';
            return;
        }

        // Actual total scan count
        $statement = $this->db->prepare(
            "SELECT COUNT(*)
             FROM scans
             WHERE user_id = :user_id"
        );

        $statement->execute([
            ':user_id' => $userId
        ]);

        $totalScans = (int) $statement->fetchColumn();

        // Fetch latest 100 scans
        $statement = $this->db->prepare(
            "SELECT
                id,
                scan_type,
                input_value,
                status,
                risk_level,
                risk_score,
                created_at
            FROM scans
            WHERE user_id = :user_id
            ORDER BY created_at DESC, id DESC
            LIMIT 100"
        );

        $statement->execute([
            ':user_id' => $userId
        ]);

        $scans = $statement->fetchAll(PDO::FETCH_ASSOC);

        require dirname(__DIR__) . '/Views/history/index.php';
    }
}
