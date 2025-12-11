<?php
require_once __DIR__ . '/../config.php';

// Allow registration only when no users exist OR when logged-in admin creates an additional user
$userCount = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
if ($userCount > 0 && !is_logged_in()) {
    // If users exist and visitor is not logged in, redirect to login
    header('Location: login.php');
    exit;
}
$page_title = ($userCount === 0) ? 'Create Admin Account' : 'Create Additional Admin';

$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username and password are required.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        // Ensure username is unique
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $error = 'Username already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $pdo->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
            $ins->execute([$username, $hash]);
            $success = 'User created successfully.';
            // If first user created, redirect to login
            if ($userCount === 0) {
                header('Location: login.php');
                exit;
            }
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Register Admin</title>
  <link rel="stylesheet" href="/portfolio_dynamic/css/style.css">
  <link rel="stylesheet" href="/portfolio_dynamic/css/admin.css">
</head>
<body class="admin">
  <?php if (is_logged_in()): include '_header.php'; endif; ?>
  <?php if ($error): ?><p style="color:red"><?=htmlspecialchars($error)?></p><?php endif; ?>
  <?php if ($success): ?><p style="color:green"><?=htmlspecialchars($success)?></p><?php endif; ?>

  <form method="post">
        <?php csrf_field(); ?>
    <p><label>Username<br><input name="username" required></label></p>
    <p><label>Password<br><input name="password" type="password" required></label></p>
    <p><label>Confirm Password<br><input name="confirm_password" type="password" required></label></p>
    <p><button type="submit"><?=($userCount === 0) ? 'Create Admin' : 'Create User'?></button></p>
  </form>

  <?php if ($userCount === 0): ?>
    <p>Note: This page creates the first admin account. After creating, use <a href="login.php">login</a> to access the dashboard and change the password.</p>
  <?php endif; ?>

</body>
</html>
