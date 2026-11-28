# MySQL connection setup

1. Start Apache and MySQL in XAMPP.
2. In phpMyAdmin, select `campusmart_db`, open **Import**, choose `database/mysql_migration.sql`, and run it once.
3. The default connection uses MySQL `root` with a blank password. If your MySQL root account has a password, copy `config.local.php.example` to `config.local.php` and enter it there. That local file is ignored by Git.
4. In phpMyAdmin, select `campusmart_db`, open **Import**, choose `database/password_reset.sql`, and run it once to create the reset-token table.
5. Import `database/admin_accounts_migration.sql` once. It adds an `account_status` field used by the admin account-management page; existing users default to active.
6. Import `database/admin_promos_migration.sql` once to create the promotions table used by the admin promotions page.
7. Import `database/admin_reports_migration.sql` once to create the safety reports table used by listing reports and admin review.
8. Import `database/chat_migration.sql` once to create the database-backed buyer/seller messaging tables.
9. Password-reset email uses Gmail SMTP through PHPMailer. InfinityFree restricts PHP's built-in `mail()` function, so an external SMTP connection is required. Download PHPMailer from its official repository and place its `src` folder at `php/lib/PHPMailer/src` (the files `Exception.php`, `PHPMailer.php`, and `SMTP.php` are required). In the server's private `php/config.local.php`, set `app_url` to the public CampusMart URL, `smtp_username` and `mail_from` to the Gmail address, and `smtp_password` to a Google App Password. Google requires 2-Step Verification before creating an App Password. Keep these settings private and never commit the app password. The reset link expires in 30 minutes and is single-use.
10. Open a terminal in the CampusMart folder and start PHP's local server. Adjust the PHP path if XAMPP is installed elsewhere:

   ```powershell
   C:\xampp\php\php.exe -S 127.0.0.1:8000 -t .
   ```

11. Open `http://127.0.0.1:8000/user/userphp/login.php` in the browser. VS Code Live Server does not execute PHP. The forgot-password page is linked from login.

Signup stores a password hash in MySQL. The catalog reads available products and categories from MySQL, and seller listings are stored in `products` under the signed-in user's ID.
