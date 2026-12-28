<?php
// Name: Philip Botchway | Student ID: 22452221 | Question 3

declare(strict_types=1);

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/Checkout.php';

echo "QUESTION 3: POLYMORPHISM\n";
echo "========================\n";

$payments = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('1234567812345678'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$totalFees = 0.0;

foreach ($payments as $payment) {
    echo "\n" . checkout($payment, 200.00) . PHP_EOL;
    $totalFees += $payment->getFee(200.00);
}

echo "\nTotal fees for all four payments: GHS " . number_format($totalFees, 2) . PHP_EOL;

echo "\nTesting invalid mobile money number:\n";
try {
    $invalidPayment = new MobileMoney(Network::MTN, '241234567');
    echo checkout($invalidPayment, 200.00);
} catch (InvalidArgumentException $exception) {
    echo 'Rejected: ' . $exception->getMessage() . PHP_EOL;
}
