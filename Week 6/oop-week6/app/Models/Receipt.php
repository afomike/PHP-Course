<?php

declare(strict_types=1);

namespace App\Models;

class Receipt extends Document
{
    public function title(): string
    {
        return 'Receipt ' . $this->number;
    }

    public static function create(string $number): static
    {
        return new static($number);
    }

    public static function documentType(): string
    {
        return static::class;
    }
}
