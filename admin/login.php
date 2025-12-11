<?php
require_once __DIR__ . '/../config.php';

if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}
// If no users exist yet, show prominent link to register initial admin
$userCount = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Invalid username or password.';
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Admin Login</title>
  <link rel="stylesheet" href="/portfolio_dynamic/css/style.css">
  <link rel="stylesheet" href="/portfolio_dynamic/css/admin.css">
</head>
<body class="admin">
  <div class="admin-header">
    <div class="admin-header-inner">
      <h1 class="admin-title">Admin Login</h1>
    </div>
  </div>
  <div style="max-width:420px;margin:2em auto;padding:0 1.5em">
  <?php if ($error): ?><p style="color:red"><?=htmlspecialchars($error)?></p><?php endif; ?>
  <?php if ($userCount === 0): ?>
    <p style="background:#fffae6;border:1px solid #ffd24d;padding:8px">No admin accounts found. <a href="register.php">Create the first admin account</a>.</p>
  <?php endif; ?>
  <form method="post">
    <div>
      <label>Username<br><input name="username" required></label>
    </div>
    <div>
      <label>Password<br><input name="password" type="password" required></label>
    </div>
    <div style="margin-top:10px"><button type="submit">Login</button></div>
  </form>
  <p>Default admin: <strong>admin</strong> / <strong>admin123</strong> (change after login)</p>
  </div>
</body>
</html>
