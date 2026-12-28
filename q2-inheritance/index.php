<?php

declare(strict_types=1);

// Name: Asare Bright Asinor Mensah Jr.
// Student ID: 22483322
// Question 2

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

// A fixed date keeps the output the same on every run.
$today = '2026-12-28';

$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-08-30');
$milk = new FoodItem('Fresh Milk 1L', 25, 'FD-002', '2026-12-10');
$kettle = new ElectronicItem('Electric Kettle', 180, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A16', 2400, 'EL-002', 24, 128);

echo "-- Summaries --\n";
foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . "\n";
}

echo "\n-- Expiry check on $today --\n";
echo 'Rice: ' . ($rice->isExpired($today) ? 'expired' : 'not expired') . "\n";
echo 'Milk: ' . ($milk->isExpired($today) ? 'expired' : 'not expired') . "\n";

echo "\n-- 10% discount on the phone --\n";
$phone->applyDiscount(10);
echo $phone->getSummary() . "\n";

try {
    $phone->applyDiscount(150);
} catch (InvalidArgumentException $e) {
    echo "150% discount: {$e->getMessage()}\n";
}

echo "\n-- Is a SmartPhone a Product? --\n";
echo 'instanceof Product: ' . ($phone instanceof Product ? 'yes' : 'no') . "\n";
echo 'Parent of SmartPhone: ' . get_parent_class($phone) . "\n";
echo 'Parent of ElectronicItem: ' . get_parent_class(ElectronicItem::class) . "\n";
