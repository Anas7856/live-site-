# QR Verify Starter (PHP + MySQLi)

Minimal QR verification flow:

- Admin creates a record → a unique **15‑digit** ID is generated.
- A QR (PNG) is generated using the free `api.qrserver.com` endpoint and saved in `/qrcodes/UID.png`.
- The QR encodes a link like: `BASE_URL/verify.php?id=UID`.
- Anyone who scans the QR lands on `verify.php` which fetches the record by the UID and displays either details or "ID not found" with a search box.

## Setup

1. Create DB and table:
   - Import `sql/schema.sql` into MySQL.
2. Configure app:
   - Edit `config.php`: database credentials and `BASE_URL`.
3. Permissions:
   - Ensure `/qrcodes` is writable by PHP (e.g., `chmod 0777 qrcodes` on dev boxes).
4. Admin:
   - Open `/admin/index.php`, fill the form, click **Save & Generate QR**.
5. Verify:
   - Open `/verify.php?id=THE_15_DIGIT_ID` or scan the QR image.

> Uses **MySQLi (procedural)**, no PDO.
