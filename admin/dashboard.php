<?php
require_once __DIR__ . '/../config.php';
require_login();
$page_title = 'Admin Dashboard';
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="/portfolio_dynamic/css/style.css">
  <link rel="stylesheet" href="/portfolio_dynamic/css/admin.css">
</head>
<body class="admin">
  <?php include '_header.php'; ?>
  <div style="text-align:right;margin-bottom:1em">Welcome, <strong><?=htmlspecialchars($_SESSION['username'] ?? '')?></strong></div>

  <div class="manage-links">
    <h3>Manage</h3>
    <ul class="admin-manage-list">
      <li><a href="about.php">Manage About</a></li>
      <li><a href="skills.php">Manage Skills</a></li>
      <li><a href="projects.php">Manage Projects</a></li>
      <li><a href="education.php">Manage Education/Certifications</a></li>
      <li><a href="users.php">Manage Users</a></li>
    </ul>
    <p style="margin-top:12px"><a href="/portfolio_dynamic/index.php" class="btn">View Site</a></p>
  </div>
</body>
</html>
