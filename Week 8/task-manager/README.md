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
