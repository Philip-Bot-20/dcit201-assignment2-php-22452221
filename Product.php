<?php
// Name: Philip Botchway | Student ID: 22452221 | Question 2

declare(strict_types=1);

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
        if (trim($name) === '') {
            throw new InvalidArgumentException('Product name cannot be empty.');
        }
        if ($price < 0) {
            throw new InvalidArgumentException('Product price cannot be negative.');
        }
        if (trim($sku) === '') {
            throw new InvalidArgumentException('SKU cannot be empty.');
        }
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    final public function getPrice(): float
    {
        return $this->price;
    }

    final public function getSummary(): string
    {
        $summary = sprintf('%s (%s) - GHS %.2f', $this->name, $this->sku, $this->price);
        $details = $this->getAdditionalDetails();

        return $details === '' ? $summary : $summary . ' | ' . $details;
    }

    /**
     * Child classes add their own details here.
     * This template method keeps getSummary() final as required.
     */
    protected function getAdditionalDetails(): string
    {
        return '';
    }

    public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException('Discount must be between 0 and 100 percent.');
        }

        $this->price -= $this->price * ($percent / 100);
    }
}
