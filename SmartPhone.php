<?php
// Name: Philip Botchway | Student ID: 22452221 | Question 2

declare(strict_types=1);

require_once __DIR__ . '/ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGB
    ) {
        if ($storageGB <= 0) {
            throw new InvalidArgumentException('Storage size must be greater than zero.');
        }

        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    protected function getAdditionalDetails(): string
    {
        return parent::getAdditionalDetails() . ' | Storage: ' . $this->storageGB . ' GB';
    }
}
