<?php
// Class and Object Oriented Programming (OOP) in PHP
declare(strict_types=1);

require_once 'Transaction.php';


$transaction = new Transaction(15, 'Transaction 1');

$transaction->amount = 100;

$transaction->addTax(10);
$transaction->applyDiscount(10);


Var_dump($transaction->amount);

?>