<?php

declare(strict_types=1);

class PaymentProfile
{
    private string $cardNumber;
    private string $expiryDate;
    private string $cvv;

    public function __construct(string $cardNumber, string $expiryDate, string $cvv)
    {
        $this->cardNumber = $cardNumber;
        $this->expiryDate = $expiryDate;
        $this->cvv = $cvv;
    }
}
