
<?php

class DashboardController
{
    public function index()
    {
        

        $viewPath = dirname(__DIR__) . '/Views/dashboard.php';

        if (!file_exists($viewPath)) {
            http_response_code(500);
            exit('Dashboard view not found.');
        }

        require $viewPath;
    }
}
