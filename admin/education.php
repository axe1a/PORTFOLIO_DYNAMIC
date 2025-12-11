<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/upload_handler.php';
require_login();
$page_title = 'Manage Education & Certifications';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  verify_csrf();
  $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $institution = $_POST['institution'] ?? '';
        $degree = $_POST['degree'] ?? '';
        $start_year = $_POST['start_year'] ?? '';
        $end_year = $_POST['end_year'] ?? '';
        $description = $_POST['description'] ?? '';
        $image = handle_upload('image');
        $stmt = $pdo->prepare('INSERT INTO education (institution, degree, start_year, end_year, description, image) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$institution, $degree, $start_year, $end_year, $description, $image]);
        $msg = 'Added.';
    } elseif ($action === 'edit') {
        $id = (int)($_POST['id'] ?? 0);
        $institution = $_POST['institution'] ?? '';
        $degree = $_POST['degree'] ?? '';
        $start_year = $_POST['start_year'] ?? '';
        $end_year = $_POST['end_year'] ?? '';
        $description = $_POST['description'] ?? '';
        $image = handle_upload('image');
        if ($image) {
            $stmt = $pdo->prepare('UPDATE education SET institution = ?, degree = ?, start_year = ?, end_year = ?, description = ?, image = ? WHERE id = ?');
            $stmt->execute([$institution, $degree, $start_year, $end_year, $description, $image, $id]);
        } else {
            $stmt = $pdo->prepare('UPDATE education SET institution = ?, degree = ?, start_year = ?, end_year = ?, description = ? WHERE id = ?');
            $stmt->execute([$institution, $degree, $start_year, $end_year, $description, $id]);
        }
        $msg = 'Updated.';
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $pdo->prepare('DELETE FROM education WHERE id = ?');
        $stmt->execute([$id]);
        $msg = 'Deleted.';
    }
}

$rows = $pdo->query('SELECT * FROM education ORDER BY created_at DESC')->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Manage Education</title>
  <link rel="stylesheet" href="/portfolio_dynamic/css/style.css">
  <link rel="stylesheet" href="/portfolio_dynamic/css/admin.css">
</head>
<body class="admin">
  <?php include '_header.php'; ?>
  <?php if ($msg): ?><p style="color:green"><?=htmlspecialchars($msg)?></p><?php endif; ?>

  <div class="admin-two-col">
    <div class="left">
      <h3>Add Entry</h3>
      <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="action" value="add">
        <?php csrf_field(); ?>
        <p><input name="institution" placeholder="Institution" required></p>
        <p><input name="degree" placeholder="Degree / Certification"></p>
        <p><input name="start_year" placeholder="Start year"></p>
        <p><input name="end_year" placeholder="End year or Present"></p>
        <p><textarea name="description" rows="4" cols="60"></textarea></p>
        <p>Image / Certificate: <input type="file" name="image" accept="image/*"></p>
        <p><button type="submit" class="btn btn-primary">Add</button></p>
      </form>
    </div>

    <div class="right">
      <h3>Existing</h3>
      <div class="existing-list">
      <?php foreach ($rows as $r): ?>
        <div class="existing-item">
          <div class="existing-title"><strong><?=htmlspecialchars($r['institution'])?></strong> — <?=htmlspecialchars($r['degree'])?> (<?=htmlspecialchars($r['start_year'])?> - <?=htmlspecialchars($r['end_year'])?>)</div>
          <div class="existing-content"><?=nl2br(htmlspecialchars($r['description']))?></div>
          <?php if ($r['image']): ?><div class="existing-image"><img src="/portfolio_dynamic/<?=htmlspecialchars($r['image'])?>" style="max-width:250px"></div><?php endif; ?>
          <form method="post" enctype="multipart/form-data" class="existing-form">
            <?php csrf_field(); ?>
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" value="<?= $r['id'] ?>">
            <p><input name="institution" value="<?=htmlspecialchars($r['institution'])?>"></p>
            <p><input name="degree" value="<?=htmlspecialchars($r['degree'])?>"></p>
            <p><input name="start_year" value="<?=htmlspecialchars($r['start_year'])?>"></p>
            <p><input name="end_year" value="<?=htmlspecialchars($r['end_year'])?>"></p>
            <p><textarea name="description" rows="3" cols="40"><?=htmlspecialchars($r['description'])?></textarea></p>
            <p>Replace image: <input type="file" name="image" accept="image/*"></p>
            <p class="actions">
              <button type="submit" class="btn btn-primary">Save</button>
              <button type="submit" name="action" value="delete" formaction="education.php" formmethod="post" class="btn btn-danger">Delete</button>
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
