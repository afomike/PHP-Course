<?php

declare(strict_types=1);

$driver = $_ENV['DB_DRIVER'] ?? 'sqlite';

if ($driver === 'mysql') {
    $host = $_ENV['DB_HOST'] ?? '127.0.0.1';
    $port = $_ENV['DB_PORT'] ?? '3306';
    $db = $_ENV['DB_NAME'] ?? 'task_manager';
    $user = $_ENV['DB_USER'] ?? 'root';
    $pass = $_ENV['DB_PASS'] ?? '';
    $dsn = "mysql:host={$host};port={$port};dbname={$db};charset=utf8mb4";
} else {
    $databasePath = dirname(__DIR__) . '/' . ($_ENV['DB_SQLITE_PATH'] ?? 'storage/task-manager.sqlite');
    $storageDirectory = dirname($databasePath);

    if (!is_dir($storageDirectory)) {
        mkdir($storageDirectory, 0775, true);
    }

    $dsn = 'sqlite:' . $databasePath;
    $user = null;
    $pass = null;
}

$pdo = new PDO($dsn, $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
]);

if ($driver !== 'mysql') {
    $pdo->exec('PRAGMA foreign_keys = ON');
}

return $pdo;
