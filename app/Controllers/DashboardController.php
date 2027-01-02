
<?php

class DashboardController
{
    private $db;

    public function __construct()
    {
        $config = require dirname(__DIR__, 2) . '/config/database.php';
        $this->db = Database::getConnection($config);
    }

    public function index()
    {
        $isLoggedIn = !empty($_SESSION['user_id']);

        $totalScans = 0;
        $threatsDetected = 0;
        $safeResults = 0;
        $recentScans = [];

        // Show personal statistics only to authenticated users.
        if ($isLoggedIn) {
            $userId = (int) $_SESSION['user_id'];

            $statement = $this->db->prepare(
                "SELECT
                    COUNT(*) AS total_scans,
                    SUM(CASE
                        WHEN risk_level IN ('suspicious', 'malicious')
                        THEN 1 ELSE 0
                    END) AS threats_detected,
                    SUM(CASE
                        WHEN risk_level = 'safe'
                        THEN 1 ELSE 0
                    END) AS safe_results
                FROM scans
                WHERE user_id = :user_id
                AND status = 'completed'"
            );

            $statement->execute([
                ':user_id' => $userId
            ]);

            $statistics = $statement->fetch(PDO::FETCH_ASSOC);

            if ($statistics) {
                $totalScans = (int) $statistics['total_scans'];
                $threatsDetected = (int) $statistics['threats_detected'];
                $safeResults = (int) $statistics['safe_results'];
            }

            // Fetch the five most recent completed scans.
            $statement = $this->db->prepare(
                "SELECT
                    id,
                    scan_type,
                    input_value,
                    risk_level,
                    risk_score,
                    created_at
                FROM scans
                WHERE user_id = :user_id
                AND status = 'completed'
                ORDER BY created_at DESC
                LIMIT 5"
            );

            $statement->execute([
                ':user_id' => $userId
            ]);

            $recentScans = $statement->fetchAll(PDO::FETCH_ASSOC);
        }

        $viewPath = dirname(__DIR__) . '/Views/dashboard.php';

        if (!file_exists($viewPath)) {
            http_response_code(500);
            exit('Dashboard view not found.');
        }

        require $viewPath;
    }
}
