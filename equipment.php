<?php
session_start();
require_once __DIR__.'/inc/db.php';

if (!isset($_SESSION['user'])) header('Location:index.php');
$user = $_SESSION['user'] ?? null;

// Only admins can create/delete; staff can view
$isAdmin = ($user['role'] ?? '') === 'admin';

$msg = '';
$msgClass = 'notice'; // default class for messages

// Handle create / delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    if ($action === 'create' && $isAdmin) {
        $code = trim($_POST['code'] ?? '');
        $name = trim($_POST['name'] ?? '');
        $location = trim($_POST['location'] ?? '');

        if ($code === '' || $name === '') {
            $msg = 'Equipment code and name are required.';
            $msgClass = 'error';
        } else {
            try {
                $stmt = $pdo->prepare('INSERT INTO equipment (equipment_code,name,location) VALUES (?,?,?)');
                $stmt->execute([$code, $name, $location]);
                $msg = 'Equipment added successfully.';
                $msgClass = 'success';
            } catch (PDOException $e) {
                // MySQL duplicate entry SQLSTATE 23000 (or vendor-specific code)
                if ($e->getCode() === '23000' || stripos($e->getMessage(), 'Duplicate') !== false) {
                    $msg = 'That equipment code already exists. Please choose a different code.';
                    $msgClass = 'error';
                } else {
                    // For debugging you can include $e->getMessage() or log it
                    $msg = 'Database error occurred. Please try again.';
                    $msgClass = 'error';
                }
            }
        }
    } elseif ($action === 'delete' && $isAdmin) {
        $id = intval($_POST['id'] ?? 0);
        if ($id > 0) {
            $pdo->prepare('DELETE FROM equipment WHERE id = ?')->execute([$id]);
            // redirect to avoid resubmission
            header('Location: equipment.php');
            exit;
        }
    }
}

// Fetch equipment list
$rows = $pdo->query('SELECT * FROM equipment ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Equipment Management</title>
  <link rel="stylesheet" href="assets/style.css">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    /* small local styles to ensure message appearance */
    .notice { padding:10px;border-radius:6px;background:#fff3cd;color:#856404;margin-bottom:10px;border:1px solid #ffeeba; }
    .success { padding:10px;border-radius:6px;background:#d4edda;color:#155724;margin-bottom:10px;border:1px solid #c3e6cb; }
    .error { padding:10px;border-radius:6px;background:#f8d7da;color:#721c24;margin-bottom:10px;border:1px solid #f5c6cb; }
    .inline-form { display:flex; gap:8px; flex-wrap:wrap; align-items:center; margin-bottom:12px; }
    .inline-form input { padding:8px; border:1px solid #e6eefb; border-radius:6px; }
    .inline-form button { padding:8px 12px; border-radius:6px; border:none; cursor:pointer; background:#1f8f6b; color:white; }
    .small-link { display:inline-block; margin-left:8px; font-size:14px; }
    .code-status { font-size:13px; margin-top:6px; }
  </style>
</head>
<body>
<div class="container">
  <h2>Equipment</h2>

  <nav><a href="dashboard.php">Back to Dashboard</a></nav>

  <?php if(!empty($msg)): ?>
    <div class="<?php echo htmlspecialchars($msgClass); ?>"><?php echo htmlspecialchars($msg); ?></div>
  <?php endif; ?>

  <?php if($isAdmin): ?>
  <form method="post" class="inline-form" id="createForm" onsubmit="return onCreateSubmit()">
    <input type="hidden" name="action" value="create">
    <input name="code" placeholder="EQ-0001" required id="eq_code" autocomplete="off">
    <input name="name" placeholder="Equipment name" required>
    <input name="location" placeholder="Location">
    <button type="submit" class="create-btn">Add</button>
    <span class="small-link"><a href="generate_bulk_qr.php" target="_blank">Bulk QR export</a></span>
    <div id="code_status" class="code-status" aria-live="polite"></div>
  </form>
  <?php else: ?>
  <p>You do not have permission to add or delete equipment.</p>
  <?php endif; ?>

  <table class="table" style="width:100%;margin-top:12px">
    <thead><tr><th>ID</th><th>Code</th><th>Name</th><th>Location</th><th>Status</th><th>QR</th><?php if($isAdmin) echo '<th>Actions</th>'; ?></tr></thead>
    <tbody>
      <?php foreach($rows as $r): ?>
        <tr>
          <td><?php echo $r['id']; ?></td>
          <td><?php echo htmlspecialchars($r['equipment_code']); ?></td>
          <td><?php echo htmlspecialchars($r['name']); ?></td>
          <td><?php echo htmlspecialchars($r['location']); ?></td>
          <td><?php echo htmlspecialchars($r['status']); ?></td>
          <td><a href="generate_qr.php?code=<?php echo urlencode($r['equipment_code']); ?>" target="_blank">QR</a></td>
          <?php if($isAdmin): ?>
            <td>
              <form method="post" style="display:inline" onsubmit="return confirm('Delete this equipment?');">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?php echo $r['id']; ?>">
                <button type="submit" style="background:#e53e3e;color:white;padding:6px;border-radius:6px;border:none">Delete</button>
              </form>
            </td>
          <?php endif; ?>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <p style="margin-top:12px"><a href="dashboard.php">Back to Dashboard</a></p>
</div>

<script>
// AJAX check for duplicate equipment code
(function(){
  const codeInput = document.getElementById('eq_code');
  const statusEl = document.getElementById('code_status');
  if (!codeInput || !statusEl) return;
  let last = '';
  let timer = null;

  codeInput.addEventListener('input', function(){
    const v = codeInput.value.trim();
    statusEl.textContent = '';
    statusEl.style.color = '';
    if (v === '' || v === last) return;
    last = v;
    if (timer) clearTimeout(timer);
    timer = setTimeout(()=> {
      statusEl.textContent = 'Checking...';
      fetch('check_code.php?code=' + encodeURIComponent(v))
        .then(r => r.json())
        .then(j => {
          if (!j.ok) { statusEl.textContent = ''; return; }
          if (j.exists) {
            statusEl.textContent = 'Code already used — pick another.';
            statusEl.style.color = 'red';
          } else {
            statusEl.textContent = 'Code available';
            statusEl.style.color = 'green';
          }
        })
        .catch(err => {
          statusEl.textContent = '';
          console.error(err);
        });
    }, 350);
  });
})();

function onCreateSubmit(){
  // simple client validation - ensure code input isn't reported used
  const statusEl = document.getElementById('code_status');
  if (statusEl && statusEl.textContent.includes('already used')) {
    alert('That equipment code is already used. Please choose another.');
    return false;
  }
  return true;
}
</script>
</body>
</html>
