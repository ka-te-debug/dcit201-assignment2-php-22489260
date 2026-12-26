Name: kate Anane
Student ID: 22489260
Question: Q2 - In
<?php

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "CAMPUS SHOP PRODUCT SYSTEM\n";
echo "=========================\n\n";

// Create two food items
$food1 = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2025-12-01"
);

$food2 = new FoodItem(
    "Milk Powder",
    85.00,
    "FD-002",
    "2027-06-15"
);

// Create an electronic item
$electronic = new ElectronicItem(
    "Laptop",
    4500.00,
    "EL-001",
    24
);

// Create a smartphone
$phone = new SmartPhone(
    "Samsung Galaxy",
    3500.00,
    "SP-001",
    12,
    256
);

// Print product summaries
echo "PRODUCT SUMMARIES\n";

echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";
echo $electronic->getSummary() . "\n";
echo $phone->getSummary() . "\n\n";

// Check expiry dates
echo "EXPIRY CHECK\n";

echo "Jasmine Rice expired: ";
var_dump($food1->isExpired("2026-12-25"));

echo "Milk Powder expired: ";
var_dump($food2->isExpired("2026-12-25"));

// Apply discount to smartphone
echo "\nSMARTPHONE DISCOUNT\n";

$phone->applyDiscount(10);

echo "After 10% discount:\n";
echo $phone->getSummary() . "\n";

// Test inheritance
echo "\nINHERITANCE TEST\n";

var_dump($phone instanceof Product);

echo "Parent class of SmartPhone: ";
echo get_parent_class($phone) . "\n";

echo "Is SmartPhone a subclass of Product? ";
var_dump(is_subclass_of($phone, Product::class));

echo "\nStudent ID: 22489260\n";
echo "Question: Q2 - Inheritance\n";
