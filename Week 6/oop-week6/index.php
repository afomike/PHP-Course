<?php

declare(strict_types=1);

use App\Contracts\PayableInterface;
use App\Enums\InvoiceStatus;
use App\Models\Invoice;
use App\Models\Receipt;
use App\Services\PaymentProcessor;

require __DIR__ . '/vendor/autoload.php';

$invoice = new Invoice('INV-1001', 125.50);
$invoice->note = 'Payment due within 30 days';

echo $invoice . PHP_EOL;
echo 'Magic property note: ' . $invoice->note . PHP_EOL;
echo 'Magic isset: ' . (isset($invoice->note) ? 'yes' : 'no') . PHP_EOL;
echo 'Magic status: ' . $invoice->status . PHP_EOL;
echo 'Abstract class / inheritance: ' . $invoice->title() . PHP_EOL;
echo 'Enum status: ' . InvoiceStatus::Draft->value . PHP_EOL;

$receipt = Receipt::create('REC-1001');
echo 'Late static binding: ' . $receipt::documentType() . PHP_EOL;

$processor = new PaymentProcessor();
$processor->process($invoice);
echo 'Paid status: ' . $invoice->status . PHP_EOL;

$anonymousPayment = new class implements PayableInterface {
    public function amountDue(): float
    {
        return 42.00;
    }

    public function pay(): void
    {
        echo "Anonymous payment completed.\n";
    }
};

$processor->process($anonymousPayment);

$sameValueInvoice = clone $invoice;
echo 'Object comparison (==): ' . ($invoice == $sameValueInvoice ? 'equal values' : 'different values') . PHP_EOL;
echo 'Object comparison (===): ' . ($invoice === $sameValueInvoice ? 'same instance' : 'different instances') . PHP_EOL;
