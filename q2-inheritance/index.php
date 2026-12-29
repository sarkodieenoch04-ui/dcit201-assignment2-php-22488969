<?php
// Name: Sarkodie Enoch Ofori
// Student ID: 22488969
// Question 2: Inheritance Testing

declare(strict_types=1);

require_once 'Product.php';
require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "===== CAMPUS SHOP PRODUCTS =====\n\n";

// Create food items
$food1 = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2026-01-01");
$food2 = new FoodItem("Milk Powder", 85.00, "FD-002", "2027-12-31");

// Create electronic item
$electronic = new ElectronicItem("Wireless Headphones", 350.00, "EL-001", 12);

// Create smartphone
$phone = new SmartPhone("Samsung Galaxy", 2500.00, "SP-001", 24, 256);

// Display summaries
echo "===== PRODUCT SUMMARIES =====\n";

echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";
echo $electronic->getSummary() . "\n";
echo $phone->getSummary() . "\n";

// Check expiry dates
echo "\n===== FOOD EXPIRY CHECK =====\n";

$today = date('Y-m-d');

echo "Jasmine Rice expired: ";
var_dump($food1->isExpired($today));

echo "Milk Powder expired: ";
var_dump($food2->isExpired($today));

// Apply discount to smartphone
echo "\n===== APPLYING PHONE DISCOUNT =====\n";

echo "Original price: GHS " . number_format($phone->getPrice(), 2) . "\n";

$phone->applyDiscount(10);

echo "Price after 10% discount: GHS " . number_format($phone->getPrice(), 2) . "\n";

echo $phone->getSummary() . "\n";

// Test inheritance
echo "\n===== INHERITANCE TEST =====\n";

echo "Is SmartPhone a Product? ";

var_dump($phone instanceof Product);

echo "SmartPhone parent class: " . get_parent_class($phone) . "\n";

echo "\n===== TEST COMPLETE =====\n";