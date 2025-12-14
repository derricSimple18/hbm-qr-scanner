<?php
session_start(); require_once __DIR__.'/inc/db.php';
if (!isset($_SESSION['user'])) header('Location:index.php');
$user = $_SESSION['user'];
$counts = [];
$counts['users']=$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$counts['equipment']=$pdo->query('SELECT COUNT(*) FROM equipment')->fetchColumn();
$counts['events']=$pdo->query('SELECT COUNT(*) FROM events')->fetchColumn();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Dashboard</title><link rel="stylesheet" href="assets/style.css"></head><body>
<header><div class="container"><h2>HBM Equipment Monitoring</h2><div class="nav">Hello, <?php echo htmlspecialchars($user['name']); ?> | <a href="logout.php">Logout</a></div></div></header>
<main class="container">
  <div class="cards">
    <div class="card"><div class="num"><?php echo $counts['users']; ?></div><div class="label">Users</div></div>
    <div class="card"><div class="num"><?php echo $counts['equipment']; ?></div><div class="label">Equipment</div></div>
    <div class="card"><div class="num"><?php echo $counts['events']; ?></div><div class="label">Events</div></div>
  </div>
  <div class="actions">
    <a class="btn" href="users.php">Manage Users</a>
    <a class="btn" href="equipment.php">Manage Equipment</a>
    <a class="btn" href="scan.php">Scan QR</a>
    <a class="btn" href="logs.php">View Logs</a>
    <a class="btn" href="tutorial.php">Tutorial (PDF)</a>
  </div>
</main>
</body></html>
