<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\PayableInterface;

class PaymentProcessor
{
    public function process(PayableInterface $payable): void
    {
        printf("Processing payment of $%.2f\n", $payable->amountDue());
        $payable->pay();
    }
}
