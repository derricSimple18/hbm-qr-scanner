<?php
session_start(); require_once __DIR__.'/inc/db.php';
if (!isset($_SESSION['user'])) header('Location:index.php');
if ($_SESSION['user']['role']!=='admin') die('Access denied.');
if ($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['action'])) {
  if ($_POST['action']=='create') {
    $stmt=$pdo->prepare('INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)');
    $stmt->execute([$_POST['name'],$_POST['email'],password_hash($_POST['password'],PASSWORD_DEFAULT),$_POST['role']]);
  } elseif ($_POST['action']=='delete') {
    $pdo->prepare('DELETE FROM users WHERE id=?')->execute([$_POST['id']]);
  }
  header('Location:users.php'); exit;
}
$rows=$pdo->query('SELECT * FROM users ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html><head><meta charset="utf-8"><title>Users</title><link rel="stylesheet" href="assets/style.css"></head><body>
<div class="container"><h2>Users</h2>
<form method="post" class="form-inline"><input type="hidden" name="action" value="create"><input name="name" placeholder="Name" required><input name="email" placeholder="Email" required><input name="password" placeholder="Password" required><select name="role"><option>staff</option><option>admin</option></select><button type="submit">Create</button></form>
<table class="table"><thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Actions</th></tr></thead><tbody>
<?php foreach($rows as $r): ?>
<tr><td><?php echo $r['id']; ?></td><td><?php echo htmlspecialchars($r['name']); ?></td><td><?php echo htmlspecialchars($r['email']); ?></td><td><?php echo $r['role']; ?></td><td>
<form method="post" style="display:inline"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?php echo $r['id']; ?>"><button>Delete</button></form>
</td></tr>
<?php endforeach; ?>
</tbody></table>
<a href="dashboard.php">Back</a>
</div></body></html>
