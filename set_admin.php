<?php
require_once __DIR__.'/inc/db.php';
$msg='';
if ($_SERVER['REQUEST_METHOD']=='POST') {
  $pwd = $_POST['password'] ?? '';
  if (strlen($pwd) < 6) $msg='Password too short (min 6).';
  else {
    $hash = password_hash($pwd, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('UPDATE users SET password=? WHERE email=?');
    $stmt->execute([$hash, 'admin@example.com']);
    $msg = 'Admin password set. You can now <a href="index.php">login</a>.';
  }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Set Admin</title><link rel="stylesheet" href="assets/style.css"></head><body>
<div class="card" style="max-width:480px;margin:40px auto;">
<h2>Set Admin Password</h2>
<?php if($msg) echo '<p>'.$msg.'</p>'; ?>
<form method="post">
<label>New password</label>
<input type="password" name="password" required>
<button type="submit">Set password</button>
</form>
</div>
</body></html>
