<?php

declare(strict_types=1);

namespace App\Traits;

use DateTimeImmutable;

trait TimestampTrait
{
    private DateTimeImmutable $createdAt;
    private DateTimeImmutable $updatedAt;

    private function initializeTimestamps(): void
    {
        $this->createdAt = new DateTimeImmutable();
        $this->updatedAt = $this->createdAt;
    }

    public function createdAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function updatedAt(): DateTimeImmutable
    {
        return $this->updatedAt;
    }

    protected function touch(): void
    {
        $this->updatedAt = new DateTimeImmutable();
    }
}
