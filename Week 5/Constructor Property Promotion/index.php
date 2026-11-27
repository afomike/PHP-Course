<<?php
// Constructor Property Promotion in PHP

require_once 'Transaction.php';
require_once 'PaymentProfile.php';
require_once 'Customer.php';

$transaction = new Transaction(100.0, 'Payment for services');

$paymentProfile = new PaymentProfile('1234567890123456', '12/
24', '123');
$customer = new Customer('John Doe', 'john.doe@example.com');   
