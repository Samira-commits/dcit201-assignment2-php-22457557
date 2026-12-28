<?php
declare(strict_types=1);

// Name: ADAMS SAMIRA
// Student ID: 22457557
// Question 2: Inheritance - Testing Program

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "===== QUESTION 2: INHERITANCE =====\n\n";

// Create two food items
$food1 = new FoodItem("Milk", 25.00, "FD001", "2026-12-20");
$food2 = new FoodItem("Biscuits", 15.00, "FD002", "2027-06-30");

echo "===== FOOD ITEMS =====\n";
echo $food1->getSummary() . "\n";
echo "Is Milk expired? " . ($food1->isExpired("2026-12-28") ? "Yes" : "No") . "\n\n";

echo $food2->getSummary() . "\n";
echo "Are Biscuits expired? " . ($food2->isExpired("2026-12-28") ? "Yes" : "No") . "\n\n";

// Create an electronic item
$electronic = new ElectronicItem("Laptop", 6500.00, "EL001", 24);

echo "===== ELECTRONIC ITEM =====\n";
echo $electronic->getSummary() . "\n\n";

// Create a smartphone
$phone = new SmartPhone("Samsung Galaxy", 8500.00, "SP001", 12, 256);

echo "===== SMARTPHONE =====\n";
echo $phone->getSummary() . "\n";
echo "SKU: " . $phone->getSku() . "\n";
echo "Price before discount: GHS " . number_format($phone->getPrice(), 2) . "\n\n";

// Apply a discount to the smartphone
echo "===== APPLYING DISCOUNT =====\n";
$phone->applyDiscount(10);

echo "Price after 10% discount: GHS "
    . number_format($phone->getPrice(), 2) . "\n";
echo $phone->getSummary() . "\n\n";

// Demonstrate instanceof
echo "===== INSTANCEOF TESTS =====\n";
echo "Is phone a SmartPhone? " . ($phone instanceof SmartPhone ? "Yes" : "No") . "\n";
echo "Is phone an ElectronicItem? " . ($phone instanceof ElectronicItem ? "Yes" : "No") . "\n";
echo "Is phone a Product? " . ($phone instanceof Product ? "Yes" : "No") . "\n";

// Demonstrate get_parent_class()
echo "Parent class of SmartPhone: " . get_parent_class($phone) . "\n\n";

// Demonstrate that SKU is accessible through the public getter
echo "===== SKU ACCESS TEST =====\n";
echo "Phone SKU through getSku(): " . $phone->getSku() . "\n";

// Attempt to override final getSku() is intentionally not included
// because PHP would stop execution with a fatal error.

echo "\n===== TESTING COMPLETE =====\n";
