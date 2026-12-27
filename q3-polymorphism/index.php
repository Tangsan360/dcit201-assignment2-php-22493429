<?php
declare(strict_types=1);

// Name: Kelvin Marfo (replace with full name) | Student ID: 22493429 | Question 3

require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/checkout.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/BankTransfer.php';

$methods = [
    new CashPayment(),
    new MobileMoney(Network::MTN, '0241234567'),
    new MobileMoney(Network::TELECEL, '0209876543'),
    new CardPayment('4532019988776655', 'Visa'),
    new BankTransfer('GCB Bank', '1011130045678', 5.00),
];

$amount = 200.00;
$result = runCheckout($methods, $amount);

foreach ($result['receipts'] as $receipt) {
    echo $receipt . "\n";
}

echo sprintf(
    "\nTotal Fees: GHS %s | Grand Total: GHS %s\n",
    number_format($result['totalFees'], 2),
    number_format($result['grandTotal'], 2)
);

try {
    new MobileMoney(Network::MTN, '12345');
} catch (InvalidArgumentException $e) {
    echo "\nExpected failure caught: {$e->getMessage()}\n";
}