<?php
// Shared admin header and navigation
// Include this at the top of all admin pages after <body>
if (!isset($page_title)) $page_title = 'Admin';
?>
<div class="admin-header">
  <div class="admin-header-inner">
    <h1 class="admin-title"><?=htmlspecialchars($page_title)?></h1>
    <div class="admin-nav">
      <a href="dashboard.php" class="admin-nav-item">Dashboard</a>
      <a href="about.php" class="admin-nav-item">About</a>
      <a href="skills.php" class="admin-nav-item">Skills</a>
      <a href="projects.php" class="admin-nav-item">Projects</a>
      <a href="education.php" class="admin-nav-item">Education</a>
      <a href="users.php" class="admin-nav-item">Users</a>
      <a href="change_password.php" class="admin-nav-item">Change Password</a>
      <a href="logout.php" class="admin-nav-item admin-logout">Logout</a>
    </div>
  </div>
</div>
