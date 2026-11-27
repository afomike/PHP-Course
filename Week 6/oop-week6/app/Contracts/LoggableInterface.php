<?php

declare(strict_types=1);

namespace App\Contracts;

interface LoggableInterface
{
    public function log(string $message): void;
}
