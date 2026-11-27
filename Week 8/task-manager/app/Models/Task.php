<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

class Task extends BaseModel
{
    public function allForUser(int $userId, string $status = 'all'): array
    {
        $sql = 'SELECT t.*, p.title AS project_title
                FROM tasks t
                LEFT JOIN projects p ON p.id = t.project_id
                WHERE t.user_id = :user_id';
        $parameters = ['user_id' => $userId];

        if (TaskStatus::isValid($status)) {
            $sql .= ' AND t.status = :status';
            $parameters['status'] = $status;
        }

        $sql .= ' ORDER BY t.id DESC';
        $statement = $this->pdo->prepare($sql);
        $statement->execute($parameters);
        return $statement->fetchAll();
    }

    public function findOwned(int $taskId, int $userId): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT * FROM tasks WHERE id = :id AND user_id = :user_id'
        );
        $statement->execute(['id' => $taskId, 'user_id' => $userId]);
        $task = $statement->fetch();
        return $task ?: null;
    }

    public function create(
        int $userId,
        ?int $projectId,
        ?int $categoryId,
        string $title,
        string $status,
        ?string $dueDate,
        ?string $attachment
    ): int {
        $statement = $this->pdo->prepare(
            'INSERT INTO tasks
             (user_id, project_id, category_id, title, status, due_date, attachment)
             VALUES
             (:user_id, :project_id, :category_id, :title, :status, :due_date, :attachment)'
        );
        $statement->execute([
            'user_id' => $userId,
            'project_id' => $projectId,
            'category_id' => $categoryId,
            'title' => trim($title),
            'status' => $status,
            'due_date' => $dueDate,
            'attachment' => $attachment,
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function updateStatus(int $taskId, int $userId, string $status): bool
    {
        $statement = $this->pdo->prepare(
            'UPDATE tasks SET status = :status WHERE id = :id AND user_id = :user_id'
        );
        $statement->execute([
            'status' => $status,
            'id' => $taskId,
            'user_id' => $userId,
        ]);
        return $statement->rowCount() === 1;
    }
}
