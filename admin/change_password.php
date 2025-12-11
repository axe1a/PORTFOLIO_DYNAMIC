<?php
require_once __DIR__ . '/../config.php';
require_login();
$page_title = 'Change Password';

$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $current = $_POST['current_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($new !== $confirm) {
        $error = 'New passwords do not match.';
    } elseif (strlen($new) < 6) {
        $error = 'New password must be at least 6 characters.';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();
        if (!$user || !password_verify($current, $user['password'])) {
            $error = 'Current password is incorrect.';
        } else {
            $h = password_hash($new, PASSWORD_DEFAULT);
            $u = $pdo->prepare('UPDATE users SET password = ? WHERE id = ?');
            $u->execute([$h, $_SESSION['user_id']]);
            $success = 'Password changed successfully.';
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Change Password</title>
  <link rel="stylesheet" href="/portfolio_dynamic/css/style.css">
  <link rel="stylesheet" href="/portfolio_dynamic/css/admin.css">
</head>
<body class="admin">
  <?php include '_header.php'; ?>
  <?php if ($error): ?><p style="color:red"><?=htmlspecialchars($error)?></p><?php endif; ?>
  <?php if ($success): ?><p style="color:green"><?=htmlspecialchars($success)?></p><?php endif; ?>

  <form method="post">
        <?php csrf_field(); ?>
    <p><label>Current password<br><input type="password" name="current_password" required></label></p>
    <p><label>New password<br><input type="password" name="new_password" required></label></p>
    <p><label>Confirm new password<br><input type="password" name="confirm_password" required></label></p>
    <p><button type="submit">Change Password</button></p>
  </form>

</body>
</html>
