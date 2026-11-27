<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

class Project extends BaseModel
{
    public function allForUser(int $userId): array
    {
        $statement = $this->pdo->prepare(
            'SELECT p.*, c.name AS category_name
             FROM projects p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.user_id = :user_id
             ORDER BY p.id DESC'
        );
        $statement->execute(['user_id' => $userId]);
        return $statement->fetchAll();
    }

    public function create(int $userId, ?int $categoryId, string $title): int
    {
        $this->pdo->beginTransaction();

        try {
            $slug = $this->slug($title);
            $statement = $this->pdo->prepare(
                'INSERT INTO projects (user_id, category_id, title, slug)
                 VALUES (:user_id, :category_id, :title, :slug)'
            );
            $statement->execute([
                'user_id' => $userId,
                'category_id' => $categoryId,
                'title' => trim($title),
                'slug' => $slug,
            ]);
            $projectId = (int) $this->pdo->lastInsertId();

            $taskStatement = $this->pdo->prepare(
                'INSERT INTO tasks (user_id, project_id, title, status)
                 VALUES (:user_id, :project_id, :title, :status)'
            );
            $taskStatement->execute([
                'user_id' => $userId,
                'project_id' => $projectId,
                'title' => 'Set up project milestones',
                'status' => 'pending',
            ]);

            $this->pdo->commit();
            return $projectId;
        } catch (\Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }

    private function slug(string $value): string
    {
        $slug = strtolower(trim((string) preg_replace('/[^a-z0-9]+/i', '-', $value), '-'));
        return $slug !== '' ? $slug : 'project';
    }
}
