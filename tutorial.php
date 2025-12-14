<!doctype html><html><head><meta charset="utf-8"><title>Tutorial</title><style>body{font-family:Arial;padding:20px;max-width:800px;margin:auto;color:#222}h1{color:#1f6fb2}pre{background:#f5f7fb;padding:10px;border-left:3px solid #1f6fb2}</style></head><body>
<h1>HBM Equipment Monitoring — Quick Tutorial</h1>
<h2>Setup (local XAMPP)</h2>
<ol>
<li>Extract the project to C:\xampp\htdocs\hbm or /var/www/html/hbm</li>
<li>Start Apache and MySQL (XAMPP)</li>
<li>Create database 'hbm' in phpMyAdmin</li>
<li>Import schema.sql</li>
<li>Edit inc/db.php with DB credentials</li>
<li>Open set_admin.php and set admin password for admin@example.com</li>
<li>Login at index.php</li>
</ol>
<h2>Basic workflow</h2>
<ul>
<li>Manage users and equipment via admin pages</li>
<li>Click QR next to equipment to open the QR image</li>
<li>Open Scan QR and allow camera; scan QR to log check out/in</li>
<li>View logs and export CSV</li>
</ul>
<h2>Deploy to InfinityFree</h2>
<ol>
<li>Create site & MySQL DB in InfinityFree</li>
<li>Upload files via FTP or File Manager</li>
<li>Import schema.sql on InfinityFree phpMyAdmin</li>
<li>Edit inc/db.php with InfinityFree DB creds</li>
<li>Run set_admin.php and set admin password</li>
<li>Use HTTPS for camera on mobile</li>
</ol>
<footer><p>Print this page to PDF for your submission (File → Print → Save as PDF)</p></footer>
</body></html>
