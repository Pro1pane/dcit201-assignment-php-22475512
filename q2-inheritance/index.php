<?php

declare(strict_types=1);


// Name: Jonathan Kwaku Boye Yonnison
// Student ID: 22475512
// Question: 2 - Inheritance
require_once "Product.php";
require_once "FoodItem.php";
require_once "ElectronicItem.php";
require_once "SmartPhone.php";

$today = "2026-12-28";

// Create two food items
$food1 = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2025-06-15"
);

$food2 = new FoodItem(
    "Chocolate Biscuits",
    25.00,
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
    6000.00,
    "SP-001",
    12,
    256
);

// Print product summaries
echo "CAMPUS SHOP PRODUCTS\n";
echo "--------------------\n\n";

echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";
echo $electronic->getSummary() . "\n";
echo $phone->getSummary() . "\n";

// Check expiry dates
echo "\nFOOD EXPIRY CHECK\n";
echo "-----------------\n";

echo "Jasmine Rice expired: ";
echo $food1->isExpired($today) ? "Yes\n" : "No\n";

echo "Chocolate Biscuits expired: ";
echo $food2->isExpired($today) ? "Yes\n" : "No\n";

// Apply a discount to the smartphone
echo "\nSMARTPHONE DISCOUNT\n";
echo "-------------------\n";

$phone->applyDiscount(10);

echo "After 10% discount:\n";
echo $phone->getSummary() . "\n";

// Check inheritance
echo "\nINHERITANCE CHECK\n";
echo "-----------------\n";

echo "Is SmartPhone an instance of Product? ";

var_dump($phone instanceof Product);

echo "Is SmartPhone an instance of ElectronicItem? ";

var_dump($phone instanceof ElectronicItem);

echo "SmartPhone's direct parent class: "
    . get_parent_class($phone) . "\n";
