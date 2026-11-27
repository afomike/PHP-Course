<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

session_start();

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$route = rtrim($path, '/') ?: '/';

function renderView(string $templatePath, array $data = []): string
{
    extract($data, EXTR_SKIP);

    ob_start();
    require $templatePath;

    return (string) ob_get_clean();
}

$title = 'Task Manager';
$statusFilter = trim((string) ($_GET['status'] ?? 'all'));
$message = '';

if ($method === 'POST') {
    $taskTitle = trim((string) ($_POST['title'] ?? ''));

    if ($taskTitle === '') {
        $_SESSION['flash'] = 'Task title is required.';
    } else {
        $_SESSION['flash'] = "Created task: {$taskTitle}";
    }

    header('Location: /tasks');
    exit;
}

ob_start();

match ("{$method} {$route}") {
    'GET /' => print renderView(
        __DIR__ . '/views/dashboard.php',
        compact('title', 'statusFilter')
    ),
    'GET /tasks' => print renderView(
        __DIR__ . '/views/tasks.php',
        [
            'title' => $title,
            'statusFilter' => $statusFilter,
            'flash' => $_SESSION['flash'] ?? null,
        ]
    ),
    default => (function (): void {
        http_response_code(404);
        echo '<h1>404 - Page Not Found</h1>';
    })(),
};

$content = ob_get_clean();

echo $content;

unset($_SESSION['flash']);
