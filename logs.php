<?php session_start(); require_once __DIR__.'/inc/db.php'; if (!isset($_SESSION['user'])) header('Location:index.php');

// read filters (for display and query)
$from = $_GET['from'] ?? '';
$to = $_GET['to'] ?? '';
$equipment_code = $_GET['equipment_code'] ?? '';

$where = [];
$params = [];
if ($from) { $where[] = 'e.created_at >= ?'; $params[] = $from.' 00:00:00'; }
if ($to)   { $where[] = 'e.created_at <= ?'; $params[] = $to.' 23:59:59'; }
if ($equipment_code) { $where[] = 'eq.equipment_code = ?'; $params[] = $equipment_code; }

$sql = 'SELECT e.*, u.name as user_name, eq.name as equip_name, eq.equipment_code FROM events e LEFT JOIN users u ON e.user_id=u.id LEFT JOIN equipment eq ON e.equipment_id=eq.id';
if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
$sql .= ' ORDER BY e.id DESC LIMIT 500';

$stmt = $pdo->prepare($sql); $stmt->execute($params); $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// fetch equipment list for filter dropdown
$equipments = $pdo->query('SELECT equipment_code, name FROM equipment ORDER BY equipment_code')->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html><head><meta charset="utf-8"><title>Logs</title><link rel="stylesheet" href="assets/style.css"></head><body>
<div class="container"><h2>Recent Events</h2>
<form method="get" class="form-inline" style="margin-bottom:12px;">
  <label>From:</label><input type="date" name="from" value="<?php echo htmlspecialchars($from); ?>">
  <label>To:</label><input type="date" name="to" value="<?php echo htmlspecialchars($to); ?>">
  <label>Equipment:</label>
  <select name="equipment_code">
    <option value="">-- all --</option>
    <?php foreach($equipments as $e): ?>
      <option value="<?php echo htmlspecialchars($e['equipment_code']); ?>" <?php if($equipment_code==$e['equipment_code']) echo 'selected'; ?>><?php echo htmlspecialchars($e['equipment_code'].' - '.$e['name']); ?></option>
    <?php endforeach; ?>
  </select>
  <button type="submit">Filter</button>
  <a class="btn" href="export_logs.php?from=<?php echo urlencode($from); ?>&to=<?php echo urlencode($to); ?>&equipment_code=<?php echo urlencode($equipment_code); ?>">Export CSV</a>
</form>

<table class="table"><thead><tr><th>ID</th><th>Time</th><th>User</th><th>Equipment</th><th>Action</th><th>Source</th></tr></thead><tbody>
<?php foreach($rows as $r): ?>
<tr><td><?php echo $r['id']; ?></td><td><?php echo $r['created_at']; ?></td><td><?php echo htmlspecialchars($r['user_name'] ?? ''); ?></td><td><?php echo htmlspecialchars($r['equip_name'] ?? $r['equipment_code']); ?></td><td><?php echo htmlspecialchars($r['action']); ?></td><td><?php echo htmlspecialchars($r['source']); ?></td></tr>
<?php endforeach; ?>
</tbody></table>
<a href="dashboard.php">Back</a>
</div></body></html>
