<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Category;
use App\Models\Project;
use PDO;

class ProjectController
{
    public function __construct(private PDO $pdo)
    {
    }

    public function index(): void
    {
        $userId = (int) $_SESSION['user_id'];
        $projects = (new Project($this->pdo))->allForUser($userId);
        $categories = (new Category($this->pdo))->allForUser($userId);
        require dirname(__DIR__, 2) . '/views/layout.php';
    }

    public function create(): never
    {
        $title = trim((string) ($_POST['title'] ?? ''));
        $categoryId = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT) ?: null;

        if ($title === '') {
            $_SESSION['flash'] = 'Project title is required.';
        } else {
            (new Project($this->pdo))->create((int) $_SESSION['user_id'], $categoryId, $title);
            $_SESSION['flash'] = 'Project created with a starter task.';
        }

        header('Location: /projects');
        exit;
    }
}
