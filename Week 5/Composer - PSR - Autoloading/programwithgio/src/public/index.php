<?php

require_once '../app/PaymentGateway/Strip/Transaction.php';
require_once '../app/Notification/Email.php';
require_once '../app/PaymentGatewaay/Paddle/CustomerProfile.php';
require_once '../app/PaymentGateway/Paddle/Transaction.php';

spl_autoload_register(function($class){
    $path = __DIR__ . '/../app/' . lcfirst(str_replace('\\', '/', $class)) . '.php';
    
    require_once $path;
    var_dump($class);
});

use App\PaymentGateway\Paddle\Transaction;

$paddleTransaction = new Transaction();

var_dump($paddleTransaction);