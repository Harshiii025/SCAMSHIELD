
<?php
$basePath = BASE_PATH;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | SCAMSHIELD</title>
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
        <h1>Join SCAMSHIELD</h1>
        <p class="auth-subtitle">Create your account and stay protected.</p>

        <form action="<?= htmlspecialchars($basePath) ?>/register" method="POST">
            <input type="hidden" name="csrf_token"
       value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" maxlength="100" required autocomplete="name">

            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" maxlength="190" required autocomplete="email">

            <label for="password">Password</label>
            <input type="password" id="password" name="password" minlength="8" required autocomplete="new-password">

            <label for="confirm_password">Confirm Password</label>
            <input type="password" id="confirm_password" name="confirm_password" minlength="8" required autocomplete="new-password">

            <button type="submit" class="auth-button">Create Account</button>
            <p class="auth-footer">
    <a href="<?= htmlspecialchars(BASE_PATH) ?>/">
        Continue as Guest →
    </a>
</p>
        </form>

        <p class="auth-footer">
            Already have an account?
            <a href="<?= htmlspecialchars($basePath) ?>/login">Login</a>
        </p>
    </div>
</div>
</body>
</html>
