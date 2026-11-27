<?php

class Transaction
{
  public float $amount;
  public $description;



  public function __construct(float $amount, string $description)
  {
    $this->amount = $amount;
    $this->description = $description;
  }

  public function addTax(float $rate): float
  {
    return $this->amount * $rate / 100;
  }

  public function applyDiscount(float $discount): float
  {
    return $this->amount - ($this->amount * $discount / 100);
  }

 public function __destruct()
  {
    echo "Transaction object destroyed.";
  }
}