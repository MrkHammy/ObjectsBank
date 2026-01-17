<?php
// THE ACCOUNT CLASS HOLDS CUSTOMER BANKING DETAILS
class Account {
  public $number;
  public $type;
  public $balance;

  public function __construct(int $number, string $type, float $balance = 0.00) {
    $this->number  = $number;
    $this->type    = $type;
    $this->balance = $balance;
  }

  public function deposit(float $amount): float {
    $this->balance += $amount;
    return $this->balance;
  }

  public function withdraw(float $amount): float {
    $this->balance -= $amount;
    return $this->balance;
  }

  public function getBalance(): float {
    return $this->balance;
  }
}
