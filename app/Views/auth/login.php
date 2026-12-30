
<?php
$basePath = BASE_PATH;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SCAMSHIELD</title>
    <link rel="stylesheet" href="<?= htmlspecialchars($basePath) ?>/assets/css/style.css">
    <style>
        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px;
        }
        .auth-card {
            width: 100%;
            max-width: 430px;
            padding: 35px;
            background: #171b27;
            border: 1px solid #303747;
            border-radius: 16px;
        }
        .auth-card h1 { margin-bottom: 8px; }
        .auth-subtitle { color: #9ca3af; margin-bottom: 28px; }
        .auth-card label {
            display: block;
            margin: 16px 0 7px;
            color: #d1d5db;
        }
        .auth-card input {
            width: 100%;
            padding: 13px;
            border: 1px solid #374151;
            border-radius: 8px;
            background: #0e1320;
            color: white;
        }
        .auth-button {
            width: 100%;
            margin-top: 24px;
            padding: 14px;
            border: none;
            border-radius: 8px;
            background: #6366f1;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }
        .auth-footer {
            margin-top: 22px;
            text-align: center;
            color: #9ca3af;
        }
        .auth-footer a { color: #818cf8; }
    </style>
</head>
<body>
<div class="auth-wrapper">
    <div class="auth-card">
        <h1>Welcome Back</h1>
        <p class="auth-subtitle">Login to your SCAMSHIELD account.</p>

        <form action="<?= htmlspecialchars($basePath) ?>/login" method="POST">
            <input type="hidden" name="csrf_token"
       value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" maxlength="190" required autocomplete="email">

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required autocomplete="current-password">

            <button type="submit" class="auth-button">Login</button>
            <p class="auth-footer">
    <a href="<?= htmlspecialchars(BASE_PATH) ?>/">
        Continue as Guest →
    </a>
</p>
        </form>

        <p class="auth-footer">
            Don't have an account?
            <a href="<?= htmlspecialchars($basePath) ?>/register">Create Account</a>
        </p>
    </div>
</div>
</body>
</html>
