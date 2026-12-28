<?php
// Name: Philip Botchway | Student ID: 22452221 | Question 2

declare(strict_types=1);

require_once __DIR__ . '/Product.php';

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths
    ) {
        if ($warrantyMonths < 0) {
            throw new InvalidArgumentException('Warranty months cannot be negative.');
        }

        parent::__construct($name, $price, $sku);
    }

    protected function getAdditionalDetails(): string
    {
        return 'Warranty: ' . $this->warrantyMonths . ' months';
    }
}
