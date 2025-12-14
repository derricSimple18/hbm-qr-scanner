<?php
session_start(); require_once __DIR__.'/inc/db.php';
if (!isset($_SESSION['user'])) header('Location:index.php');
$u = $_SESSION['user'];
$raw = $_GET['code'] ?? ''; $raw = trim($raw);
if (filter_var($raw, FILTER_VALIDATE_URL)) { $qp = parse_url($raw, PHP_URL_QUERY); parse_str($qp,$params); if (!empty($params['code'])) $raw = $params['code']; else { $path = parse_url($raw,PHP_URL_PATH); $seg=explode('/',trim($path,'/')); if ($seg) $raw=end($seg);} }
$code = preg_replace('/[^A-Za-z0-9\-_]/','',$raw);
if (!$code) { $msg='Invalid scan result.'; }
else {
  $stmt=$pdo->prepare('SELECT * FROM equipment WHERE equipment_code=? LIMIT 1'); $stmt->execute([$code]); $equip=$stmt->fetch(PDO::FETCH_ASSOC);
  if (!$equip) { $msg='Equipment not found for: '.htmlspecialchars($code); }
  else {
    $action = ($equip['status']==='available') ? 'check_out' : 'check_in';
    $pdo->prepare('INSERT INTO events (user_id,equipment_id,source,action,notes) VALUES (?,?,?,?,?)')->execute([$u['id'],$equip['id'],'web_qr',$action,'scanned via QR']);
    $new = ($action=='check_out')?'checked_out':'available';
    $pdo->prepare('UPDATE equipment SET status=? WHERE id=?')->execute([$new,$equip['id']]);
    $msg = 'Recorded '.htmlspecialchars($action).' for '.htmlspecialchars($equip['name']);
  }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Result</title><link rel="stylesheet" href="assets/style.css"></head><body>
<div class="container"><h2>Scan Result</h2><p><?php echo $msg; ?></p><a href="scan.php">Scan another</a> | <a href="dashboard.php">Dashboard</a></div>
</body></html>
