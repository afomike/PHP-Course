<?php

declare(strict_types=1);

namespace App\Contracts;

interface PayableInterface
{
    public function amountDue(): float;

    public function pay(): void;
}
