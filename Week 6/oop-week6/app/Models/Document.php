<?php

declare(strict_types=1);

namespace App\Models;

abstract class Document
{
    public function __construct(protected string $number)
    {
    }

    abstract public function title(): string;

    public function number(): string
    {
        return $this->number;
    }
}
