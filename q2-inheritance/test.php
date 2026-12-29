<?php
declare(strict_types=1);

require_once 'Product.php';
require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "===== CAMPUS SHOP INVENTORY =====\n\n";

// Create food items
$food1 = new FoodItem("Milk", 25.00, "FOOD001", "2026-12-20");
$food2 = new FoodItem("Bread", 15.00, "FOOD002", "2027-01-15");

// Create electronic item
$electronic = new ElectronicItem("Laptop", 4500.00, "ELEC001", 24);

// Create smartphone
$phone = new SmartPhone("Samsung Galaxy", 3500.00, "PHONE001", 12, 256);

// Print summaries
echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";
echo $electronic->getSummary() . "\n";
echo $phone->getSummary() . "\n\n";

// Test expiry dates
echo "Milk expired? ";
var_dump($food1->isExpired("2026-12-29"));

echo "Bread expired? ";
var_dump($food2->isExpired("2026-12-29"));

// Test discount
echo "\nApplying 10% discount to smartphone...\n";
$phone->applyDiscount(10);

echo $phone->getSummary() . "\n";

// Test inheritance
echo "\nIs SmartPhone a Product? ";
var_dump($phone instanceof Product);

echo "SmartPhone parent class: ";
echo get_parent_class($phone) . "\n";
