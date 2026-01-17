<?php
declare(strict_types=1);

// LOADING THE ESSENTIAL BUILDING BLOCKS
include 'classes/Account.php';
include 'classes/Customer.php';
include 'includes/header.php';

// CREATING FOUR ACCOUNTS FOR THE CUSTOMER
$accounts = [
  new Account(20489446, 'Savings', 8250.00),
  new Account(20489447, 'Checking', -1250.75),
  new Account(20489448, 'Investment', 15000.50),
  new Account(20489449, 'Time Deposit', 25000.00),
];

// BUILDING THE CUSTOMER PROFILE WITH ALL ACCOUNTS
$customer = new Customer('Mark Anthony', 'Bautista', 
                         'mark.bautista@marqueebank.com', 
                         'p@ssw0rd', 
                         $accounts);
?>

<h1>WELCOME</h1>
<h2>Name: <?= $customer->getFullName() ?></h2>

<table>
  <tr>
    <th>Account Number</th>
    <th>Account Type</th>
    <th>Balance</th>
  </tr>
  <?php foreach ($customer->accounts as $account) { ?>
  <tr>
    <td><?= $account->number ?></td>
    <td><?= $account->type ?></td>
    <?php if ($account->getBalance() >= 0) { ?>
      <td class="credit">₱<?= number_format($account->getBalance(), 2) ?></td>
    <?php } else { ?>
      <td class="overdrawn">₱<?= number_format($account->getBalance(), 2) ?></td>
    <?php } ?>
  </tr>
  <?php } ?>
</table>

<?php include 'includes/footer.php'; ?>