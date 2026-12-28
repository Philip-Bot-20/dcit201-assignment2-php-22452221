<?php
// Name: Philip Botchway | Student ID: 22452221 | Question 2

declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

echo "QUESTION 2: INHERITANCE\n";
echo "=======================\n";

$expiredFood = new FoodItem('Jasmine Rice 5kg', 120.00, 'F-D-001', '2025-12-01');
$freshFood = new FoodItem('Milk 1L', 18.50, 'F-D-002', '2027-06-30');
$television = new ElectronicItem('LED Television', 2500.00, 'E-L-010', 24);
$phone = new SmartPhone('Smartphone X', 4200.00, 'E-P-021', 12, 256);

echo $expiredFood->getSummary() . PHP_EOL;
echo $freshFood->getSummary() . PHP_EOL;
echo $television->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;

echo "\nExpiry checks (today: 2026-12-28):\n";
echo 'Jasmine Rice expired? ' . ($expiredFood->isExpired('2026-12-28') ? 'Yes' : 'No') . PHP_EOL;
echo 'Milk expired? ' . ($freshFood->isExpired('2026-12-28') ? 'Yes' : 'No') . PHP_EOL;

echo "\nApplying 10% discount to the smartphone:\n";
$phone->applyDiscount(10);
echo $phone->getSummary() . PHP_EOL;

echo "\nInheritance checks:\n";
echo 'SmartPhone is a Product? ' . ($phone instanceof Product ? 'Yes' : 'No') . PHP_EOL;
echo 'SmartPhone direct parent class: ' . get_parent_class($phone) . PHP_EOL;
echo 'SmartPhone is an ElectronicItem? ' . ($phone instanceof ElectronicItem ? 'Yes' : 'No') . PHP_EOL;

/*
 * The following attempted override is intentionally not executable because
 * Product::getSku() is final:
 *
 * class InvalidFoodItem extends FoodItem {
 *     public function getSku(): string { return 'NEW-SKU'; }
 * }
 *
 * PHP reports: Fatal error: Cannot override final method Product::getSku()
 */
