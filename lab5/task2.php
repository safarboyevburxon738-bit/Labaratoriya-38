<?php
session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === 'admin' && $password === '123456') {
        $_SESSION['user_id'] = 1;
        $_SESSION['username'] = 'admin';
        $_SESSION['login_time'] = date('Y-m-d H:i:s');
        $_SESSION['ip'] = $_SERVER['REMOTE_ADDR'];
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    } else {
        $error = 'Login yoki parol noto\'g\'ri!';
    }
}

if (isset($_POST['logout'])) {
    session_destroy();
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>Topshiriq 2 – Session Login</title>
    <style>
        body { font-family: Arial; max-width: 500px; margin: 60px auto; padding: 0 16px; }
        h2 { color: #1F5C99; }
        .box { background: #f5f8ff; padding: 24px; border-radius: 8px; }
        input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; margin-bottom: 12px; }
        button { background: #1F5C99; color: #fff; padding: 10px 24px; border: none; border-radius: 4px; cursor: pointer; width: 100%; }
        .error { background: #ffebee; color: #c62828; padding: 10px 14px; border-radius: 4px; margin-bottom: 14px; }
        .success { background: #e8f5e9; color: #2e7d32; padding: 12px 16px; border-radius: 4px; margin-bottom: 16px; font-size: 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th { background: #1F5C99; color: #fff; padding: 9px; text-align: left; }
        td { padding: 9px 10px; border-bottom: 1px solid #ddd; }
        td:first-child { font-weight: bold; color: #555; width: 40%; }
        .hint { color: #888; font-size: 13px; margin-bottom: 12px; }
        .logout-btn { background: #c62828; margin-top: 16px; }
        .session-id { font-size: 12px; background: #e3f2fd; padding: 6px 10px; border-radius: 4px; margin-top: 12px; word-break: break-all; }
    </style>
</head>
<body>
<h2>Session – Login Tizimi</h2>

<?php if (isset($_SESSION['user_id'])): ?>
    <div class="success">Xush kelibsiz, <b><?= htmlspecialchars($_SESSION['username']) ?></b>!</div>
    <table>
        <tr><th>Parametr</th><th>Qiymat</th></tr>
        <tr><td>User ID</td><td><?= $_SESSION['user_id'] ?></td></tr>
        <tr><td>Foydalanuvchi</td><td><?= htmlspecialchars($_SESSION['username']) ?></td></tr>
        <tr><td>Kirish vaqti</td><td><?= $_SESSION['login_time'] ?></td></tr>
        <tr><td>IP manzil</td><td><?= htmlspecialchars($_SESSION['ip']) ?></td></tr>
    </table>
    <div class="session-id">Session ID: <?= session_id() ?></div>
    <form method="POST">
        <button name="logout" class="logout-btn">Chiqish</button>
    </form>
<?php else: ?>
    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <div class="box">
        <p class="hint">Demo: <b>admin</b> / <b>123456</b></p>
        <form method="POST">
            <label>Foydalanuvchi nomi:</label>
            <input type="text" name="username" placeholder="admin" autocomplete="username">
            <label>Parol:</label>
            <input type="password" name="password" placeholder="••••••" autocomplete="current-password">
            <button name="login">Kirish</button>
        </form>
    </div>
<?php endif; ?>
</body>
</html>
