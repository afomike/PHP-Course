<?php

declare(strict_types=1);

namespace App\Models;

use App\Contracts\LoggableInterface;
use App\Contracts\PayableInterface;
use App\Enums\InvoiceStatus;
use App\Traits\TimestampTrait;
use InvalidArgumentException;
use LogicException;

/**
 * @property-read float $amount
 * @property-read string $status
 * @property string $note
 */
class Invoice extends Document implements PayableInterface, LoggableInterface
{
    use TimestampTrait;

    private array $attributes = [];

    public function __construct(
        string $number,
        private float $amount,
        private InvoiceStatus $status = InvoiceStatus::Draft,
    ) {
        parent::__construct($number);
        $this->validateAmount($amount);
        $this->initializeTimestamps();
    }

    public function title(): string
    {
        return 'Invoice ' . $this->number;
    }

    public function amountDue(): float
    {
        return $this->status === InvoiceStatus::Paid ? 0.0 : $this->amount;
    }

    public function pay(): void
    {
        $this->status = InvoiceStatus::Paid;
        $this->touch();
    }

    public function log(string $message): void
    {
        echo '[Invoice ' . $this->number . '] ' . $message . PHP_EOL;
    }

    public function __get(string $name): mixed
    {
        return match ($name) {
            'amount' => $this->amount,
            'status' => $this->status->value,
            default => $this->attributes[$name] ?? throw new LogicException("Undefined invoice property: {$name}"),
        };
    }

    public function __set(string $name, mixed $value): void
    {
        if ($name === 'amount' || $name === 'status') {
            throw new LogicException("Invoice property {$name} cannot be changed through magic access");
        }

        $this->attributes[$name] = $value;
    }

    public function __isset(string $name): bool
    {
        return isset($this->attributes[$name]);
    }

    public function __toString(): string
    {
        return $this->title() . ' (' . $this->status->value . ')';
    }

    private function validateAmount(float $amount): void
    {
        if ($amount < 0) {
            throw new InvalidArgumentException('Invoice amount cannot be negative.');
        }
    }
}
