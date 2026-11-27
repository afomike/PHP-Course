<?php

declare(strict_types=1);

namespace App\Models;

enum TaskStatus: string
{
    case Pending = 'pending';
    case InProgress = 'in_progress';
    case Completed = 'completed';

    public static function isValid(string $status): bool
    {
        return self::tryFrom($status) !== null;
    }
}
