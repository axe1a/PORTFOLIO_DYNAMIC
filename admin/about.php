<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/upload_handler.php';
require_login();
$page_title = 'Manage About';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  verify_csrf();
  $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $content = $_POST['content'] ?? '';
        $image = handle_upload('image');
        $stmt = $pdo->prepare('INSERT INTO about (content, image) VALUES (?, ?)');
        $stmt->execute([$content, $image]);
        $msg = 'Added.';
    } elseif ($action === 'edit') {
        $id = (int)($_POST['id'] ?? 0);
        $content = $_POST['content'] ?? '';
        $image = handle_upload('image');
        if ($image) {
            $stmt = $pdo->prepare('UPDATE about SET content = ?, image = ? WHERE id = ?');
            $stmt->execute([$content, $image, $id]);
        } else {
            $stmt = $pdo->prepare('UPDATE about SET content = ? WHERE id = ?');
            $stmt->execute([$content, $id]);
        }
        $msg = 'Updated.';
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $pdo->prepare('DELETE FROM about WHERE id = ?');
        $stmt->execute([$id]);
        $msg = 'Deleted.';
    }
}

$rows = $pdo->query('SELECT * FROM about ORDER BY created_at DESC')->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Manage About</title>
  <link rel="stylesheet" href="/portfolio_dynamic/css/style.css">
  <link rel="stylesheet" href="/portfolio_dynamic/css/admin.css">
</head>
<body class="admin">
  <?php include '_header.php'; ?>
  <?php if ($msg): ?><p style="color:green"><?=htmlspecialchars($msg)?></p><?php endif; ?>

  <div class="admin-two-col">
    <div class="left">
      <h3>Add About</h3>
      <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="action" value="add">
        <?php csrf_field(); ?>
        <p><textarea name="content" rows="6" cols="60" required></textarea></p>
        <p>Image: <input type="file" name="image" accept="image/*"></p>
        <p><button type="submit" class="btn btn-primary">Add</button></p>
      </form>
    </div>

    <div class="right">
      <h3>Existing</h3>
      <div class="existing-list">
      <?php foreach ($rows as $r): ?>
        <div class="existing-item">
          <div class="existing-content"><?=nl2br(htmlspecialchars($r['content']))?></div>
          <?php if ($r['image']): ?><div class="existing-image"><img src="/portfolio_dynamic/<?=htmlspecialchars($r['image'])?>" style="max-width:200px"></div><?php endif; ?>
          <form method="post" enctype="multipart/form-data" class="existing-form">
            <?php csrf_field(); ?>
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" value="<?= $r['id'] ?>">
            <p><textarea name="content" rows="4" cols="40"><?=htmlspecialchars($r['content'])?></textarea></p>
            <p>Replace image: <input type="file" name="image" accept="image/*"></p>
            <p class="actions">
              <button type="submit" class="btn btn-primary">Save</button>
              <button type="submit" name="action" value="delete" formaction="about.php" formmethod="post" class="btn btn-danger">Delete</button>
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
