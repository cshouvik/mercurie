<?php
require __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $csrfToken = (string) ($_POST['csrf_token'] ?? '');

    if (!app_verify_csrf_token($csrfToken)) {
        $_SESSION['login_error'] = 'Invalid session token. Please refresh and try again.';
        header('Location: login.php');
        exit;
    }

    if (app_verify_admin_credentials($username, $password)) {
        session_regenerate_id(true);
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_user'] = $username;
        header('Location: index.php');
        exit;
    }

    $_SESSION['login_error'] = 'Invalid username or password.';
    header('Location: login.php');
    exit;
}

$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Login | Mercurie</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            min-height: 100vh;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, #0f172a, #111827 45%, #1e293b);
            color: #fff;
        }

        .panel {
            width: min(430px, 92vw);
            background: rgba(15, 23, 42, 0.9);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 18px;
            box-shadow: 0 30px 80px rgba(0,0,0,0.25);
            padding: 28px;
        }

        h1 { margin: 0 0 8px; font-size: 2rem; }
        p { color: rgba(255,255,255,0.75); margin-bottom: 20px; }

        .error {
            background: rgba(239,68,68,0.08);
            border: 1px solid rgba(239,68,68,0.35);
            color: #fecaca;
            border-radius: 10px;
            padding: 10px 12px;
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-weight: 700;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            color: white;
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid rgba(148,163,184,0.38);
            border-radius: 10px;
            padding: 12px 14px;
            margin-bottom: 18px;
        }

        button {
            width: 100%;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: white;
            padding: 12px 16px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
        }

        .note {
            margin-top: 14px;
            font-size: 0.75rem;
            color: rgba(255,255,255,0.72);
        }
    </style>
</head>
<body>
    <div class="panel">
        <h1>Admin Login</h1>
        <p>Access the lead dashboard.</p>

        <?php if ($error !== ''): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(app_csrf_token()) ?>" />
            <label for="username">Username</label>
            <input id="username" type="text" name="username" autocomplete="username" required />

            <label for="password">Password</label>
            <input id="password" type="password" name="password" autocomplete="current-password" required />

            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>
