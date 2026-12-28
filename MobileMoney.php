<?php
// Name: Philip Botchway | Student ID: 22452221 | Question 3

declare(strict_types=1);

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        if (!preg_match('/^0\d{9}$/', $phone)) {
            throw new InvalidArgumentException('Mobile money number must be 10 digits and start with 0.');
        }
    }

    public function getName(): string
    {
        return $this->network->value . ' Mobile Money (' . $this->phone . ')';
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}
