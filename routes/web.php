
<?php

// Dashboard
$router->get('/', [
    'DashboardController',
    'index'
]);

// Authentication pages
$router->get('/register', [
    'AuthController',
    'showRegister'
]);

$router->get('/login', [
    'AuthController',
    'showLogin'
]);

// Authentication actions
$router->post('/register', [
    'AuthController',
    'register'
]);

$router->post('/login', [
    'AuthController',
    'login'
]);

$router->post('/logout', [
    'AuthController',
    'logout'
]);
// URL Scanner
$router->get('/scanner/url', [
    'UrlScannerController',
    'index'
]);

$router->post('/scanner/url', [
    'UrlScannerController',
    'scan'
]);
// Scan History
$router->get('/history', [
    'ScanHistoryController',
    'index'
]);