<?php

use App\PaymentGateway\Paddle\Transaction;

require_once '../app/PaymentGateway/Paddle/Transaction.php';

echo Transaction::STATUS_PAID;