<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Category;
use App\Models\Project;
use App\Models\Task;
use App\Models\TaskStatus;
use App\Services\AttachmentUploader;
use PDO;
use RuntimeException;

class TaskController
{
    public function __construct(private PDO $pdo)
    {
    }

    public function index(): void
    {
        $userId = (int) $_SESSION['user_id'];
        $status = trim((string) ($_GET['status'] ?? 'all'));
        $taskModel = new Task($this->pdo);
        $tasks = $taskModel->allForUser($userId, $status);
        $projects = (new Project($this->pdo))->allForUser($userId);
        $categories = (new Category($this->pdo))->allForUser($userId);
        $page = 'tasks';

        require dirname(__DIR__, 2) . '/views/layout.php';
    }

    public function create(): never
    {
        $userId = (int) $_SESSION['user_id'];
        $title = trim((string) ($_POST['title'] ?? ''));
        $status = (string) ($_POST['status'] ?? 'pending');
        $projectId = filter_input(INPUT_POST, 'project_id', FILTER_VALIDATE_INT) ?: null;
        $categoryId = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT) ?: null;
        $dueDate = trim((string) ($_POST['due_date'] ?? ''));
        $attachment = null;

        if ($title === '' || !TaskStatus::isValid($status)) {
            $_SESSION['flash'] = 'Enter a task title and a valid status.';
            header('Location: /tasks');
            exit;
        }

        if (isset($_FILES['attachment']) && ($_FILES['attachment']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            try {
                $attachment = (new AttachmentUploader())->upload(
                    $_FILES['attachment'],
                    dirname(__DIR__, 2) . '/public/uploads'
                );
            } catch (RuntimeException $exception) {
                $_SESSION['flash'] = $exception->getMessage();
                header('Location: /tasks');
                exit;
            }
        }

        (new Task($this->pdo))->create(
            $userId,
            $projectId,
            $categoryId,
            $title,
            $status,
            $dueDate !== '' ? $dueDate : null,
            $attachment
        );
        $_SESSION['flash'] = 'Task created.';
        header('Location: /tasks');
        exit;
    }

    public function updateStatus(): never
    {
        $userId = (int) $_SESSION['user_id'];
        $taskId = (int) ($_POST['task_id'] ?? 0);
        $status = (string) ($_POST['status'] ?? '');

        if ($taskId > 0 && TaskStatus::isValid($status)) {
            (new Task($this->pdo))->updateStatus($taskId, $userId, $status);
        }

        header('Location: /tasks');
        exit;
    }
}
