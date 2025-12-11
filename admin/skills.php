<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/upload_handler.php';
require_login();
$page_title = 'Manage Skills';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  verify_csrf();
  $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $name = $_POST['name'] ?? '';
        $level = $_POST['level'] ?? '';
        $description = $_POST['description'] ?? '';
        $image = handle_upload('image');
        $stmt = $pdo->prepare('INSERT INTO skills (name, level, description, image) VALUES (?, ?, ?, ?)');
        $stmt->execute([$name, $level, $description, $image]);
        $msg = 'Added.';
    } elseif ($action === 'edit') {
        $id = (int)($_POST['id'] ?? 0);
        $name = $_POST['name'] ?? '';
        $level = $_POST['level'] ?? '';
        $description = $_POST['description'] ?? '';
        $image = handle_upload('image');
        if ($image) {
            $stmt = $pdo->prepare('UPDATE skills SET name = ?, level = ?, description = ?, image = ? WHERE id = ?');
            $stmt->execute([$name, $level, $description, $image, $id]);
        } else {
            $stmt = $pdo->prepare('UPDATE skills SET name = ?, level = ?, description = ? WHERE id = ?');
            $stmt->execute([$name, $level, $description, $id]);
        }
        $msg = 'Updated.';
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $pdo->prepare('DELETE FROM skills WHERE id = ?');
        $stmt->execute([$id]);
        $msg = 'Deleted.';
    }
}

$rows = $pdo->query('SELECT * FROM skills ORDER BY created_at DESC')->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Manage Skills</title>
  <link rel="stylesheet" href="/portfolio_dynamic/css/style.css">
  <link rel="stylesheet" href="/portfolio_dynamic/css/admin.css">
</head>
<body class="admin">
  <?php include '_header.php'; ?>
  <?php if ($msg): ?><p style="color:green"><?=htmlspecialchars($msg)?></p><?php endif; ?>

  <div class="admin-two-col">
    <div class="left">
      <h3>Add Skill</h3>
      <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="action" value="add">
        <?php csrf_field(); ?>
        <p><input name="name" placeholder="Skill name" required></p>
        <p><input name="level" placeholder="Level (e.g., Expert)"></p>
        <p><textarea name="description" rows="4" cols="60"></textarea></p>
        <p>Image: <input type="file" name="image" accept="image/*"></p>
        <p><button type="submit" class="btn btn-primary">Add</button></p>
      </form>
    </div>

    <div class="right">
      <h3>Existing</h3>
      <div class="existing-list">
      <?php foreach ($rows as $r): ?>
        <div class="existing-item">
          <div class="existing-title"><strong><?=htmlspecialchars($r['name'])?></strong> — <?=htmlspecialchars($r['level'])?></div>
          <div class="existing-content"><?=nl2br(htmlspecialchars($r['description']))?></div>
          <?php if ($r['image']): ?><div class="existing-image"><img src="/portfolio_dynamic/<?=htmlspecialchars($r['image'])?>" style="max-width:150px"></div><?php endif; ?>
          <form method="post" enctype="multipart/form-data" class="existing-form">
            <?php csrf_field(); ?>
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" value="<?= $r['id'] ?>">
            <p><input name="name" value="<?=htmlspecialchars($r['name'])?>"></p>
            <p><input name="level" value="<?=htmlspecialchars($r['level'])?>"></p>
            <p><textarea name="description" rows="3" cols="40"><?=htmlspecialchars($r['description'])?></textarea></p>
            <p>Replace image: <input type="file" name="image" accept="image/*"></p>
            <p class="actions">
              <button type="submit" class="btn btn-primary">Save</button>
              <button type="submit" name="action" value="delete" formaction="skills.php" formmethod="post" class="btn btn-danger">Delete</button>
              <input type="hidden" name="id" value="<?= $r['id'] ?>">
            </p>
          </form>
        </div>
      <?php endforeach; ?>
      </div>
    </div>
  </div>

</body>
</html>
