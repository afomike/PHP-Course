<?php

declare(strict_types=1);

namespace App\Models;

use DateTimeImmutable;
use InvalidArgumentException;

class TaskItem
{
    public function __construct(
        public ?int $id,
        public string $title,
        public DateTimeImmutable $dueDate
    ) {
        $this->validateTitle($title);
    }

    public function __clone(): void
    {
        $this->id = null;
        $this->dueDate = clone $this->dueDate;
    }

    public function __serialize(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'dueDate' => $this->dueDate->format(DATE_ATOM),
        ];
    }

    public function __unserialize(array $data): void
    {
        $this->id = isset($data['id']) ? (int) $data['id'] : null;
        $this->title = (string) ($data['title'] ?? '');
        $this->dueDate = new DateTimeImmutable((string) ($data['dueDate'] ?? 'now'));
        $this->validateTitle($this->title);
    }

    private function validateTitle(string $title): void
    {
        if (trim($title) === '') {
            throw new InvalidArgumentException('Task title cannot be empty.');
        }
    }
}
