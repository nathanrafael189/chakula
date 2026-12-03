# Chakula

A polished, responsive food website with account sign-up and login. It uses
PHP and a local MySQL database. Passwords are protected with PHP's
`password_hash()` and `password_verify()` functions.

## Run with XAMPP

1. Copy the `Chakula` folder into your XAMPP `htdocs` folder.
2. Open the XAMPP Control Panel and start **Apache** and **MySQL**.
3. Visit [http://localhost/phpmyadmin](http://localhost/phpmyadmin).
4. Choose **Import**, select the `database.sql` file from the Chakula folder,
   then choose **Import** at the bottom of the page. This creates the
   `chakula` database and its `users` table.
5. Open [http://localhost/Chakula](http://localhost/Chakula) and create an account.

The default database settings are for a local XAMPP install: host `127.0.0.1`,
database `chakula`, user `root`, and an empty password. To use different
credentials, set `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS` in your PHP
environment before starting Apache.

For PHP's built-in local server, first import `database.sql` into MySQL, then
run this from the project folder:

```bash
php -S 127.0.0.1:8000
```

Open [http://127.0.0.1:8000](http://127.0.0.1:8000). PHP must have the PDO MySQL
extension enabled (`pdo_mysql`).

## Database

`database.sql` is the ready-to-import MySQL schema. Account passwords are saved
as secure hashes; plain-text passwords are never stored.
