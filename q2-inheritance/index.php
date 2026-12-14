<?php

declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

echo "=== Question 2: Campus Shop Products Tests ===\n\n";

$expiredRice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2025-11-01');
$freshMilk = new FoodItem('Fresh Milk 1L', 25.50, 'FD-002', '2027-06-15');
$speaker = new ElectronicItem('Bluetooth Speaker', 450.00, 'EL-101', 12);
$phone = new SmartPhone('Galaxy S24 Ultra', 8500.00, 'PH-201', 24, 512);

$today = '2026-12-14';

echo "--- Summaries ---\n";
echo $expiredRice->getSummary() . "\n";
echo $freshMilk->getSummary() . "\n";
echo $speaker->getSummary() . "\n";
echo $phone->getSummary() . "\n\n";

echo "--- Expiry Checks (Today: $today) ---\n";
echo "Jasmine Rice 5kg expired? ";
var_dump($expiredRice->isExpired($today));
echo "Fresh Milk 1L expired? ";
var_dump($freshMilk->isExpired($today));
echo "\n";

echo "--- Discount on SmartPhone (10%) ---\n";
$phone->applyDiscount(10.0);
echo $phone->getSummary() . "\n\n";

echo "--- Inheritance Checks ---\n";
echo "Is \$phone an instance of SmartPhone? ";
var_dump($phone instanceof SmartPhone);
echo "Is \$phone an instance of ElectronicItem? ";
var_dump($phone instanceof ElectronicItem);
echo "Is \$phone an instance of Product? ";
var_dump($phone instanceof Product);
echo "Parent class of SmartPhone: " . get_parent_class($phone) . "\n";
echo "Parent class of ElectronicItem: " . get_parent_class($speaker) . "\n";