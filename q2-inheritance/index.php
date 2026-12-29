<?php
declare(strict_types=1);

// Name: Bernice Dwamena
// Student ID: YOUR_STUDENT_ID
// Question 2: Inheritance

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

$rice = new FoodItem(
    "Jasmine Rice 5kg",
    120.0,
    "FD-001",
    "2026-01-15"
);

$milk = new FoodItem(
    "Fresh Milk",
    35.0,
    "FD-002",
    "2026-12-30"
);

echo "Testing Food Items:" . PHP_EOL;

echo $rice->getSummary() . PHP_EOL;
echo $milk->getSummary() . PHP_EOL;

echo PHP_EOL;

echo "Rice expired? ";
var_export($rice->isExpired("2026-02-10"));

echo PHP_EOL;

echo "Milk expired? ";
var_export($milk->isExpired("2026-02-10"));

echo PHP_EOL;
echo PHP_EOL . "Testing Electronic Items:" . PHP_EOL;

$laptop = new ElectronicItem(
    "HP Laptop",
    4500.0,
    "EL-001",
    24
);

$phone = new SmartPhone(
    "Samsung Galaxy",
    3000.0,
    "SP-001",
    12,
    128
);

echo $laptop->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;

echo PHP_EOL . "Applying 10% discount to smartphone:" . PHP_EOL;

$phone->applyDiscount(10.0);

echo $phone->getSummary() . PHP_EOL;