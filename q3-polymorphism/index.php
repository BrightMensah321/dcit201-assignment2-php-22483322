<?php

declare(strict_types=1);

// Name: Asare Bright Asinor Mensah Jr.
// Student ID: 22483322
// Question 3

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

$amount = 200.0;
$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111111111111111'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$totalFees = 0.0;
foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}
printf("\nTotal of all fees: GHS %.2f\n", $totalFees);

echo "\n-- Invalid mobile money number --\n";
try {
    new MobileMoney(Network::Telecel, '12345');
} catch (InvalidArgumentException $e) {
    echo "Rejected: {$e->getMessage()}\n";
}
