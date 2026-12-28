<?php
// Name: Philip Botchway | Student ID: 22452221 | Question 3

declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

class BankTransfer implements PaymentMethod
{
    public function __construct(private string $bankName)
    {
        if (trim($bankName) === '') {
            throw new InvalidArgumentException('Bank name cannot be empty.');
        }
    }

    public function getName(): string
    {
        return 'Bank Transfer (' . $this->bankName . ')';
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}
