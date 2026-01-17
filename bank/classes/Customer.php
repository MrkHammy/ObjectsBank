<?php
// THE CUSTOMER CLASS REPRESENTS A BANK CLIENT WITH MULTIPLE ACCOUNTS
class Customer {
  public $forename;
  public $surname;
  public $email;
  public $password;
  public $accounts;

  public function __construct(string $forename, string $surname, 
                              string $email, string $password, array $accounts = []) {
    $this->forename = $forename;
    $this->surname  = $surname;
    $this->email    = $email;
    $this->password = $password;
    $this->accounts = $accounts;
  }

  public function getFullName(): string {
    return $this->forename . ' ' . $this->surname;
  }
}
