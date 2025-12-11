<?php
require_once __DIR__ . '/../config.php';
require_login();
$page_title = 'Manage Users';

$msg = '';
// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // CSRF protection for all POSTs
  verify_csrf();
  $action = $_POST['action'] ?? '';
  if ($action === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    // prevent deleting self
    if ($id === (int)$_SESSION['user_id']) {
      $msg = 'You cannot delete the currently logged-in user.';
    } else {
      $stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
      $stmt->execute([$id]);
      $msg = 'User deleted.';
    }
  } elseif ($action === 'set_password') {
    $id = (int)($_POST['id'] ?? 0);
    $new = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    if ($new === '' || $new !== $confirm) {
      $msg = 'Passwords do not match or are empty.';
    } elseif (strlen($new) < 6) {
      $msg = 'Password must be at least 6 characters.';
    } else {
      $hash = password_hash($new, PASSWORD_DEFAULT);
      $u = $pdo->prepare('UPDATE users SET password = ? WHERE id = ?');
      $u->execute([$hash, $id]);
      $msg = 'Password updated.';
    }
  }
}

$users = $pdo->query('SELECT id, username, created_at FROM users ORDER BY created_at DESC')->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Manage Users</title>
  <link rel="stylesheet" href="/portfolio_dynamic/css/style.css">
  <link rel="stylesheet" href="/portfolio_dynamic/css/admin.css">
</head>
<body class="admin">
  <?php include '_header.php'; ?>
  <?php if ($msg): ?><p style="color:green"><?=htmlspecialchars($msg)?></p><?php endif; ?>

  <h3>Existing Users</h3>
  <table class="admin-table" cellpadding="6" cellspacing="0">
    <tr><th>ID</th><th>Username</th><th>Created At</th><th>Actions</th></tr>
    <?php foreach ($users as $u): ?>
      <tr>
        <td><?= $u['id'] ?></td>
        <td><?= htmlspecialchars($u['username']) ?></td>
        <td><?= htmlspecialchars($u['created_at']) ?></td>
        <td>
          <?php if ((int)$u['id'] !== (int)$_SESSION['user_id']): ?>
            <div class="admin-actions">
              <form method="post" style="display:inline" onsubmit="return confirm('Delete this user?');">
                <?php csrf_field(); ?>
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= $u['id'] ?>">
                <button type="submit" class="btn btn-danger">Delete</button>
              </form>
              <!-- Button to open modal for password reset -->
              <button type="button" class="btn btn-primary open-pw-modal" data-id="<?= $u['id'] ?>" data-username="<?=htmlspecialchars($u['username'], ENT_QUOTES)?>">Set Password</button>
            </div>
          <?php else: ?>
            <em>(current)</em>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>

  <p><a href="register.php">Create new user</a></p>

  <!-- Password modal powered by Alpine.js -->
  <div x-data="pwModal()" x-cloak>
    <div x-show="open" style="position:fixed;left:0;top:0;width:100%;height:100%;background:rgba(0,0,0,0.5);display:flex;align-items:center;justify-content:center;">
      <div @click.stop style="background:#fff;padding:20px;border-radius:6px;max-width:420px;margin:auto;"> 
        <h3 x-text="title">Set Password</h3>
        <form @submit.prevent="submit()" id="pw-modal-form">
          <?php csrf_field(); ?>
          <input type="hidden" name="action" value="set_password">
          <input type="hidden" name="id" x-model="userId">
          <p><strong>User:</strong> <span x-text="username"></span></p>
          <p><input type="password" x-model="newPassword" placeholder="New password" required style="width:100%"></p>
          <p><input type="password" x-model="confirmPassword" placeholder="Confirm new password" required style="width:100%"></p>
          <p style="text-align:right;color:red" x-text="error"></p>
          <p style="text-align:right">
            <button type="button" @click="close()">Cancel</button>
            <button type="submit">Set Password</button>
          </p>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
  <script>
    function pwModal(){
      return {
        open: false,
        userId: '',
        username: '',
        title: 'Set Password',
        newPassword: '',
        confirmPassword: '',
        error: '',
        csrf: '<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>',
        openFor(id, name){ this.userId = id; this.username = name; this.newPassword=''; this.confirmPassword=''; this.error=''; this.open=true; },
        close(){ this.open=false; },
        async submit(){
          if (this.newPassword.length < 6) { this.error = 'Password must be at least 6 characters.'; return; }
          if (this.newPassword !== this.confirmPassword) { this.error = 'Passwords do not match.'; return; }
          this.error = '';
          try{
            const res = await fetch('api/users.php', {
              method: 'POST',
              headers: { 'Content-Type':'application/json', 'X-CSRF-Token': this.csrf },
              body: JSON.stringify({ action: 'set_password', id: this.userId, new_password: this.newPassword })
            });
            const data = await res.json();
            if (data.success) { location.reload(); } else { this.error = data.error || 'Error'; }
          }catch(err){ this.error = 'Network error'; }
        }
      }
    }
    // attach click handlers for buttons after Alpine loads
    document.addEventListener('alpine:init', () => {
      Alpine.data('pwModal', pwModal);
    });
    document.addEventListener('DOMContentLoaded', () => {
      document.querySelectorAll('.open-pw-modal').forEach(btn => {
        btn.addEventListener('click', () => {
          const id = btn.dataset.id;
          const name = btn.dataset.username;
          // get Alpine component and open
          const root = document.querySelector('[x-data="pwModal()"]');
          if (root && root.__x) {
            root.__x.$data.openFor(id, name);
          } else {
            // fallback: set inputs and show
            alert('Alpine not initialized');
          }
        });
      });
      // handle delete via AJAX
      document.querySelectorAll('form[onsubmit]').forEach(f => {
        // forms with confirm attribute stay as-is
      });
      document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', async (e) => {
          // detect delete forms (they have input[name=action] value=delete)
          const actionEl = form.querySelector('input[name=action]');
          if (actionEl && actionEl.value === 'delete') {
            e.preventDefault();
            if (!confirm('Delete this user?')) return;
            const id = form.querySelector('input[name=id]').value;
            try{
              const res = await fetch('api/users.php', {
                method: 'POST', headers: {'Content-Type':'application/json','X-CSRF-Token':'<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>'},
                body: JSON.stringify({ action: 'delete', id: id })
              });
              const data = await res.json();
              if (data.success) { location.reload(); } else { alert(data.error || 'Error'); }
            }catch(err){ alert('Network error'); }
          }
        });
      });
    });
  </script>
</body>
</html>
