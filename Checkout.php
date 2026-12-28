<?php
// Name: Philip Botchway | Student ID: 22452221 | Question 3

declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

function checkout(PaymentMethod $method, float $amount): string
{
    if ($amount < 0) {
        throw new InvalidArgumentException('Amount cannot be negative.');
    }

    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        "Amount: GHS %.2f\nPayment method: %s\nFee: GHS %.2f\nTotal: GHS %.2f",
        $amount,
        $method->getName(),
        $fee,
        $total
    );
}
