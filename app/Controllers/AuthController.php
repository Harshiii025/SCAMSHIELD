
<?php

class AuthController
{
    private function verifyCsrf()
{
    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        http_response_code(403);
        exit('Invalid security token. Please refresh and try again.');
    }
}
    private $user;

    public function __construct()
    {
        $config = require dirname(__DIR__, 2) . '/config/database.php';

        $pdo = Database::getConnection($config);
        $this->user = new User($pdo);
    }

    public function showRegister()
    {
        require dirname(__DIR__) . '/Views/auth/register.php';
    }

    public function showLogin()
    {
        require dirname(__DIR__) . '/Views/auth/login.php';
    }

    public function register()
    {
        $this->verifyCsrf();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }

        $name = trim($_POST['name'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if ($name === '' || strlen($name) > 100) {
            exit('Invalid name.');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
            exit('Invalid email address.');
        }

        if (strlen($password) < 8 || strlen($password) > 4096) {
            exit('Password must contain at least 8 characters.');
        }

        if ($password !== $confirmPassword) {
            exit('Passwords do not match.');
        }

        if ($this->user->findByEmail($email)) {
            exit('Email already registered.');
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $this->user->create($name, $email, $passwordHash);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                exit('Email already registered.');
            }

            throw $e;
        }

        header('Location: ' . BASE_PATH . '/login');
        exit;
    }

    public function login()
    {
        $this->verifyCsrf();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }

        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
            exit('Invalid email or password.');
        }

        $user = $this->user->findByEmail($email);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            exit('Invalid email or password.');
        }

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];

        header('Location: ' . BASE_PATH . '/');
        exit;
    }

    public function logout()
    {
        $this->verifyCsrf();
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();

        header('Location: ' . BASE_PATH . '/login');
        exit;
    }
}
