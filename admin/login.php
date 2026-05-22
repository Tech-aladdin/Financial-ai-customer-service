<?php

require __DIR__ . '/../lib/app.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$config = app_config();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    if ($username === $config['admin_user'] && password_verify($password, $config['admin_password_hash'])) {
        $_SESSION['admin_logged_in'] = true;
        header('Location: index.php');
        exit;
    }

    $error = '账号或密码不正确';
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>后台登录 | 澄衡财务咨询</title>
  <style>
    body { margin: 0; min-height: 100vh; display: grid; place-items: center; font-family: "Microsoft YaHei", Arial, sans-serif; background: #f4f7f6; color: #172026; }
    form { width: min(380px, calc(100% - 36px)); padding: 28px; background: #fff; border: 1px solid #d9e0e4; border-radius: 8px; box-shadow: 0 20px 55px rgba(18, 32, 38, .12); }
    h1 { margin: 0 0 22px; font-size: 24px; }
    label { display: block; margin: 14px 0 7px; color: #52616a; font-size: 14px; font-weight: 700; }
    input { width: 100%; height: 44px; padding: 0 12px; border: 1px solid #ccd6db; border-radius: 8px; font: inherit; }
    button { width: 100%; height: 44px; margin-top: 20px; border: 0; border-radius: 8px; background: #0e6b54; color: #fff; font: inherit; font-weight: 700; cursor: pointer; }
    .error { margin: 0 0 12px; padding: 10px 12px; border-radius: 8px; background: #fff1f0; color: #a33a2c; font-size: 14px; }
  </style>
</head>
<body>
  <form method="post">
    <h1>未命中问题后台</h1>
    <?php if ($error !== ''): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
    <label for="username">账号</label>
    <input id="username" name="username" autocomplete="username" required>
    <label for="password">密码</label>
    <input id="password" name="password" type="password" autocomplete="current-password" required>
    <button type="submit">登录</button>
  </form>
</body>
</html>
