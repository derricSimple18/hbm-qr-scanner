<?php
// generate_bulk_qr.php
// Bulk QR export: list equipment, select, and download ZIP of PNG QR codes.
// Requires: ZipArchive extension. Prefers phpqrcode in /phpqrcode/qrlib.php, otherwise Google Charts fallback.

session_start();
require_once __DIR__ . '/inc/db.php';
if (!isset($_SESSION['user'])) header('Location:index.php');
$user = $_SESSION['user'];
if (($user['role'] ?? '') !== 'admin') {
    http_response_code(403);
    echo "Access denied. Only admins can export bulk QR codes.";
    exit;
}

// Helper: generate PNG binary for a payload (URL)
// Prefers phpqrcode if available, else falls back to Google Chart API (requires allow_url_fopen).
function generate_qr_png_binary($payload, $size = 10, $margin = 4, $ec = 'L') {
    // try phpqrcode
    $qrlibCandidates = [
        __DIR__ . '/phpqrcode/qrlib.php',
        __DIR__ . '/php-qrcode-main/phpqrcode/qrlib.php',
        __DIR__ . '/phpqrcode-main/qrlib.php',
    ];
    $found = false;
    foreach ($qrlibCandidates as $c) if (file_exists($c)) { $found = $c; break; }

    if ($found) {
        // capture output of QRcode::png
        ob_start();
        require_once $found;
        // If the included lib defines QRcode::png signature that outputs directly, this captures it
        // We use the typical signature: QRcode::png($text, $outfile=false, $level='L', $size=3, $margin=4)
        QRcode::png($payload, false, $ec, $size, $margin);
        $img = ob_get_clean();
        if ($img !== false && strlen($img) > 0) return $img;
    }

    // Fallback: Google Chart API (external request)
    $chartUrl = 'https://chart.googleapis.com/chart?cht=qr&chs=' . (int)($size * 50) . 'x' . (int)($size * 50) . '&chl=' . rawurlencode($payload);
    // try file_get_contents
    $img = @file_get_contents($chartUrl);
    if ($img !== false) return $img;
    // as last resort, return a 1x1 PNG placeholder (rare)
    return base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8Xw8AAn8B9+z1igAAAABJRU5ErkJggg==');
}

// If form submitted to create ZIP
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['download_zip'])) {
    $selected = $_POST['items'] ?? [];
    if (!is_array($selected) || count($selected) === 0) {
        $_SESSION['bulk_msg'] = "No items selected.";
        header('Location: generate_bulk_qr.php');
        exit;
    }

    // Build the list of equipment rows for selected codes (use prepared statement)
    $placeholders = implode(',', array_fill(0, count($selected), '?'));
    $sql = "SELECT id,equipment_code,name FROM equipment WHERE equipment_code IN ($placeholders) ORDER BY equipment_code";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($selected);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$rows) {
        $_SESSION['bulk_msg'] = "No matching equipment found for selected items.";
        header('Location: generate_bulk_qr.php');
        exit;
    }

    // Create zip in memory (temp file)
    $tmpZip = tempnam(sys_get_temp_dir(), 'qrb_') . '.zip';
    $zip = new ZipArchive();
    if ($zip->open($tmpZip, ZipArchive::CREATE) !== true) {
        $_SESSION['bulk_msg'] = "Failed to create ZIP file on server.";
        header('Location: generate_bulk_qr.php');
        exit;
    }

    // Base root URL for payloads (use site root)
    $root = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

    foreach ($rows as $r) {
        $code = $r['equipment_code'];
        $payload = $root . '/process_scan.php?code=' . urlencode($code);
        // generate PNG binary
        $img = generate_qr_png_binary($payload, 10, 4, 'L'); // size=10 margin=4 recommended
        // filename
        $fname = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $code) . '.png';
        // add to zip
        $zip->addFromString($fname, $img);
    }

    $zip->close();

    // send headers to download and delete temp file after read
    if (file_exists($tmpZip)) {
        header('Content-Type: application/zip');
        header('Content-Disposition: attachment; filename="hbm_qrcodes_' . date('Ymd_His') . '.zip"');
        header('Content-Length: ' . filesize($tmpZip));
        readfile($tmpZip);
        @unlink($tmpZip);
        exit;
    } else {
        $_SESSION['bulk_msg'] = "ZIP generation failed.";
        header('Location: generate_bulk_qr.php');
        exit;
    }
}

// Not POST — show listing UI
$equipments = $pdo->query('SELECT id,equipment_code,name FROM equipment ORDER BY equipment_code ASC')->fetchAll(PDO::FETCH_ASSOC);
$flash = $_SESSION['bulk_msg'] ?? '';
unset($_SESSION['bulk_msg']);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Bulk QR Export</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="assets/style.css">
  <style>
    .center { max-width:900px; margin:18px auto; padding:16px; }
    table.table { width:100%; border-collapse:collapse; }
    table.table th, table.table td { padding:8px; border-bottom:1px solid #eee; text-align:left; }
    .top-actions { display:flex; gap:8px; align-items:center; margin-bottom:12px; }
    .btn { padding:8px 12px; border-radius:6px; background:#1f8f6b; color:#fff; border:none; cursor:pointer; }
    .btn.secondary { background:#444; }
  </style>
</head>
<body>
<div class="center">
  <h2>Bulk QR Export</h2>
  <nav><a href="dashboard.php">Back to Dashboard</a> | <a href="equipment.php">Equipment</a></nav>

  <?php if ($flash): ?>
    <div style="margin-top:10px;padding:10px;border-radius:6px;background:#fff3cd;color:#856404;"><?php echo htmlspecialchars($flash); ?></div>
  <?php endif; ?>

  <form method="post" id="bulkForm">
    <div class="top-actions">
      <label><input type="checkbox" id="select_all"> Select All</label>
      <button type="submit" name="download_zip" class="btn">Download ZIP of selected</button>
      <button type="button" id="download_all" class="btn secondary">Download ZIP of all</button>
    </div>

    <table class="table">
      <thead><tr><th></th><th>Code</th><th>Name</th></tr></thead>
      <tbody>
        <?php foreach ($equipments as $e): ?>
          <tr>
            <td><input type="checkbox" name="items[]" value="<?php echo htmlspecialchars($e['equipment_code']); ?>"></td>
            <td><?php echo htmlspecialchars($e['equipment_code']); ?></td>
            <td><?php echo htmlspecialchars($e['name']); ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </form>
</div>

<script>
document.getElementById('select_all').addEventListener('change', function(){
  const checked = this.checked;
  document.querySelectorAll('input[name="items[]"]').forEach(cb => cb.checked = checked);
});

// Download all: programmatically select all and submit
document.getElementById('download_all').addEventListener('click', function(){
  document.querySelectorAll('input[name="items[]"]').forEach(cb => cb.checked = true);
  document.getElementById('bulkForm').submit();
});
</script>
</body>
</html>
