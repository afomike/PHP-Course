<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

class Category extends BaseModel
{
    public function allForUser(int $userId): array
    {
        $statement = $this->pdo->prepare('SELECT * FROM categories WHERE user_id = :user_id ORDER BY name');
        $statement->execute(['user_id' => $userId]);
        return $statement->fetchAll();
    }

    public function create(int $userId, string $name): int
    {
        $slug = $this->slug($name);
        $statement = $this->pdo->prepare(
            'INSERT INTO categories (user_id, name, slug) VALUES (:user_id, :name, :slug)'
        );
        $statement->execute([
            'user_id' => $userId,
            'name' => trim($name),
            'slug' => $slug,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    private function slug(string $value): string
    {
        $slug = strtolower(trim((string) preg_replace('/[^a-z0-9]+/i', '-', $value), '-'));
        return $slug !== '' ? $slug : 'category';
    }
}
