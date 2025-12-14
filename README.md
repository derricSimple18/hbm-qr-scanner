HBM Equipment Monitoring & Management 
Includes:
- schema.sql (with demo data)
- inc/db.php (configure DB credentials)
- set_admin.php (set admin password)
- index.php, dashboard.php, users.php, equipment.php, scan.php, process_scan.php, logs.php
- generate_qr.php (uses Google Chart API)
- api/events_create.php
- export_logs.php (CSV export)
- tutorial.php (printable tutorial)
- assets/style.css

Follow README instructions to deploy locally (XAMPP) or to InfinityFree.


Notes:
- This package looks for phpqrcode/qrlib.php. If you want server-side QR generation without external calls, upload phpqrcode's qrlib.php to phpqrcode/qrlib.php. If absent, the system falls back to Google Chart API.
- I updated logs page to include date range and equipment filters and export CSV with those filters.
- Accent color changed to teal; you can edit assets/style.css to change colors.

This package (v3) includes a minimal phpqrcode implementation at phpqrcode/qrlib.php. It attempts server-side generation; if server tools are unavailable it may fallback to Google's API.
