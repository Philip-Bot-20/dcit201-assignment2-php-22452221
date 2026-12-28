<?php
// Name: Philip Botchway | Student ID: 22452221 | Question 2

declare(strict_types=1);

require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate
    ) {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $expiryDate);
        if (!$date || $date->format('Y-m-d') !== $expiryDate) {
            throw new InvalidArgumentException('Expiry date must use the Y-m-d format.');
        }

        parent::__construct($name, $price, $sku);
    }

    public function isExpired(string $today): bool
    {
        $currentDate = DateTimeImmutable::createFromFormat('!Y-m-d', $today);
        if (!$currentDate || $currentDate->format('Y-m-d') !== $today) {
            throw new InvalidArgumentException('Today must use the Y-m-d format.');
        }

        $expiry = new DateTimeImmutable($this->expiryDate);
        return $expiry < $currentDate;
    }

    protected function getAdditionalDetails(): string
    {
        return 'Expires: ' . $this->expiryDate;
    }
}
