# Week 8 Task Manager

## Run locally

```powershell
cd "C:\Users\Afomike\Documents\PHP-Course\PHP-Course\Week 8\task-manager"
composer dump-autoload
php -S 127.0.0.1:8766 -t public
```

Open `http://127.0.0.1:8766/register`.

The included `.env` uses SQLite for local development. The database schema is initialized automatically in SQLite.

## MySQL

Copy `.env.example` to `.env`, set `DB_DRIVER=mysql`, and supply the MySQL values. Import [database/mysql.sql](database/mysql.sql) into the configured database before starting the application.

The application requires the `pdo_mysql` PHP extension when using MySQL.

## Lesson map

- **2.26 Superglobals and file uploads:** the task form sends `$_FILES` to `AttachmentUploader`, which validates and stores attachments.
- **2.27 MVC:** `public/index.php` routes requests to controllers; controllers coordinate models; `views/layout.php` renders pages.
- **2.28 HTTP headers:** redirects and status codes are set in the front controller and controllers; `app/Support/Http.php` includes reusable redirect and JSON-response helpers.
- **2.29 Intro to MySQL:** `database/mysql.sql` defines the schema and `config/database.php` creates the PDO connection.
- **2.30 PDO, prepared statements, and SQL injection:** model queries use prepared statements with bound values.
- **2.31 Transactions and environment variables:** `Project::create()` wraps related inserts in a transaction; database settings are loaded from `.env`.
- **2.32 Models and refactoring:** shared PDO handling lives in `BaseModel`; domain queries and writes live in `User`, `Task`, `Project`, and `Category`.
- **2.33 Review exercise:** the complete task manager combines registration, task management, projects, categories, and attachments.
