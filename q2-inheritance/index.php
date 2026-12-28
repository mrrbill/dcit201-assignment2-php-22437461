<?php
// Name: Enoch Bill Berko
// Student ID: 22437461
// Question 2: Inheritance

declare(strict_types=1);


require_once "Product.php";
require_once "FoodItem.php";
require_once "ElectronicItem.php";
require_once "SmartPhone.php";

echo "========== CAMPUS SHOP PRODUCTS ==========\n\n";

// Create food items
$rice = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2026-10-15"
);

$milk = new FoodItem(
    "Peak Milk",
    25.00,
    "FD-002",
    "2027-12-30"
);

// Create electronic item
$laptop = new ElectronicItem(
    "HP Laptop",
    4500.00,
    "EL-001",
    24
);

// Create smartphone
$phone = new SmartPhone(
    "Samsung Galaxy",
    3000.00,
    "SP-001",
    12,
    256
);

// Print product summaries
echo "===== PRODUCT SUMMARIES =====\n";

echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $laptop->getSummary() . "\n";
echo $phone->getSummary() . "\n";

// Check expiry dates
echo "\n===== FOOD EXPIRY CHECK =====\n";

$today = "2026-12-28";

echo "Jasmine Rice Expired: "
    . ($rice->isExpired($today) ? "Yes" : "No") . "\n";

echo "Peak Milk Expired: "
    . ($milk->isExpired($today) ? "Yes" : "No") . "\n";

// Apply discount
echo "\n===== SMARTPHONE DISCOUNT =====\n";

echo "Before Discount: " . $phone->getSummary() . "\n";

$phone->applyDiscount(10);

echo "After 10% Discount: " . $phone->getSummary() . "\n";

// Test inheritance
echo "\n===== INHERITANCE CHECK =====\n";

echo "Is SmartPhone a Product? ";

var_dump($phone instanceof Product);

echo "SmartPhone Parent Class: "
    . get_parent_class($phone) . "\n";

// Test final method
echo "\n===== FINAL METHOD CHECK =====\n";

echo "Phone SKU: " . $phone->getSku() . "\n";