<?php

declare(strict_types=1);

$root = dirname(__DIR__);

require $root . '/vendor/autoload.php';

$envFile = $root . '/.env';
if (is_file($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }
        [$name, $value] = array_map('trim', explode('=', $line, 2));
        $_ENV[$name] = $value;
    }
}

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

$pdo = require $root . '/config/database.php';

if (($_ENV['DB_DRIVER'] ?? 'sqlite') !== 'mysql') {
    $pdo->exec(file_get_contents($root . '/database/sqlite.sql'));
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$route = rtrim($path, '/') ?: '/';

use App\Controllers\AuthController;
use App\Controllers\CategoryController;
use App\Controllers\ProjectController;
use App\Controllers\TaskController;

$publicRoutes = ['/', '/login', '/register'];
$authenticated = isset($_SESSION['user_id']);

if (!$authenticated && !in_array($route, $publicRoutes, true)) {
    header('Location: /login');
    exit;
}

switch ("{$method} {$route}") {
    case 'GET /':
    case 'GET /login':
        $page = 'login';
        require $root . '/views/layout.php';
        break;

    case 'GET /register':
        $page = 'register';
        require $root . '/views/layout.php';
        break;

    case 'POST /login':
        (new AuthController($pdo))->login();
        break;

    case 'POST /register':
        (new AuthController($pdo))->register();
        break;

    case 'GET /logout':
        (new AuthController($pdo))->logout();
        break;

    case 'GET /tasks':
        (new TaskController($pdo))->index();
        break;

    case 'POST /tasks':
        (new TaskController($pdo))->create();
        break;

    case 'POST /tasks/status':
        (new TaskController($pdo))->updateStatus();
        break;

    case 'GET /projects':
        $page = 'projects';
        (new ProjectController($pdo))->index();
        break;

    case 'POST /projects':
        (new ProjectController($pdo))->create();
        break;

    case 'GET /categories':
        $page = 'categories';
        (new CategoryController($pdo))->index();
        break;

    case 'POST /categories':
        (new CategoryController($pdo))->create();
        break;

    default:
        http_response_code(404);
        $page = '404';
        require $root . '/views/layout.php';
        break;
}
