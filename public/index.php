
<?php

$root = dirname(__DIR__);

$config = require $root . '/config/app.php';

define('APP_NAME', $config['name']);
define('BASE_PATH', $config['base_path']);

// Secure session configuration
ini_set('session.use_only_cookies', '1');
ini_set('session.use_strict_mode', '1');

session_set_cookie_params([
    'lifetime' => 0,
    'path' => BASE_PATH . '/',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Load core
require $root . '/app/Core/Router.php';
require $root . '/app/Core/Database.php';
require $root . '/app/Services/UrlAnalysisService.php';
require $root . '/app/Services/UrlhausService.php';
require $root . '/app/Services/RiskScoringService.php';
require $root . '/app/Controllers/UrlScannerController.php';
require $root . '/app/Controllers/QrScannerController.php';

// Load models
require $root . '/app/Middleware/GuestAccess.php';
require $root . '/app/Models/User.php';

// Load controllers
require $root . '/app/Controllers/DashboardController.php';
require $root . '/app/Controllers/AuthController.php';
require $root . '/app/Controllers/ScanHistoryController.php';
// require $root . '/app/Controllers/QrScannerController.php';

// Load routes
$router = new Router();

require $root . '/routes/web.php';

// Dispatch request
$router->dispatch(
    $_SERVER['REQUEST_METHOD'],
    $_SERVER['REQUEST_URI']
);
