<?php
session_start();
require_once __DIR__.'/inc/db.php';
if (isset($_POST['email']) && isset($_POST['password'])) {
  $stmt = $pdo->prepare('SELECT * FROM users WHERE email=? LIMIT 1');
  $stmt->execute([$_POST['email']]);
  $user = $stmt->fetch(PDO::FETCH_ASSOC);
  if ($user && password_verify($_POST['password'], $user['password'])) {
    $_SESSION['user']=['id'=>$user['id'],'name'=>$user['name'],'role'=>$user['role']];
    header('Location:dashboard.php'); exit;
  } else { $err='Invalid credentials'; }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>HBM - Login</title><link rel="stylesheet" href="assets/style.css"></head><body>
<div class="center-card">
  <h1>HBM Equipment</h1>
  <?php if(!empty($err)) echo '<p class="error">'.htmlspecialchars($err).'</p>'; ?>
  <form method="post" class="form">
    <label>Email</label><input type="email" name="email" required>
    <label>Password</label><input type="password" name="password" required>
    <button type="submit">Login</button>
  </form>
</div>
</body></html>
