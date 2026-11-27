<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

class TaskNotFoundException extends RuntimeException
{
    public static function forId(int $id): self
    {
        return new self("Task #{$id} was not found.");
    }
}
