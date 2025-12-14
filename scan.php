<?php
session_start(); require_once __DIR__.'/inc/db.php';
if (!isset($_SESSION['user'])) header('Location:index.php');
?>
<!doctype html><html><head><meta charset="utf-8"><title>Scan QR</title><link rel="stylesheet" href="assets/style.css"><meta name="viewport" content="width=device-width,initial-scale=1"><script src="https://unpkg.com/html5-qrcode@2.3.7"></script></head><body>
<div class="container"><h2>Scan Equipment QR</h2><p>Allow camera access. Point to the QR code.</p>
<div id="reader" style="width:100%;max-width:560px;margin:20px auto"></div>
<script>
function parseCodeFromScanned(text) {
  try { const u = new URL(text); const c = u.searchParams.get('code'); if (c) return c; const parts = u.pathname.split('/'); return parts.pop() || text; } catch(e){ return text; }
}
function onScanSuccess(decodedText, decodedResult) {
  const code = encodeURIComponent(parseCodeFromScanned(decodedText));
  html5QrcodeScanner.clear().then(()=>{ window.location.href='process_scan.php?code='+code; }).catch(()=>{ window.location.href='process_scan.php?code='+code; });
}
const html5QrcodeScanner = new Html5QrcodeScanner('reader',{fps:10,qrbox:300},false);
html5QrcodeScanner.render(onScanSuccess);
</script>
<a href="dashboard.php">Back</a>
</div></body></html>
