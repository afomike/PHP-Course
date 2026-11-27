<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Category;
use PDO;

class CategoryController
{
    public function __construct(private PDO $pdo)
    {
    }

    public function index(): void
    {
        $categories = (new Category($this->pdo))->allForUser((int) $_SESSION['user_id']);
        require dirname(__DIR__, 2) . '/views/layout.php';
    }

    public function create(): never
    {
        $name = trim((string) ($_POST['name'] ?? ''));

        if ($name === '') {
            $_SESSION['flash'] = 'Category name is required.';
        } else {
            (new Category($this->pdo))->create((int) $_SESSION['user_id'], $name);
            $_SESSION['flash'] = 'Category created.';
        }

        header('Location: /categories');
        exit;
    }
}
