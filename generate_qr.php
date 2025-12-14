<?php
$code = $_GET['code'] ?? '';
$code = trim($code);
if ($code === '') { http_response_code(400); echo 'Missing code'; exit; }

$root = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http')
      . '://' . $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

$payload = $root . '/process_scan.php?code=' . urlencode($code);

$lib = __DIR__ . '/phpqrcode/qrlib.php';
if (!file_exists($lib)) {
    header('Content-Type:text/plain'); echo "phpqrcode not found at $lib"; exit;
}
require_once $lib;

// large QR for easy scanning
$size = 10; $margin = 4; $ec = 'L';
QRcode::png($payload, false, $ec, $size, $margin);
