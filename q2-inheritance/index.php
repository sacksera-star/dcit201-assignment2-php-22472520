<?php
// Name: Agumbillah Ted Sacksera | Student ID: 22472520 | Question 02

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$rice = new FoodItem("Jasmine Rice 5kg", 120, "FD-001", "2027-06-30");
$milk = new FoodItem("Fresh Milk 1L", 25, "FD-002", "2026-01-15");
$kettle = new ElectronicItem("Electric Kettle", 150, "EL-001", 12);
$phone = new SmartPhone("Galaxy A15", 1800, "PH-001", 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}

$today = date('Y-m-d');
foreach ([$rice, $milk] as $food) {
    echo $food->getSku() . ($food->isExpired($today) ? " is expired" : " is not expired") . PHP_EOL;
}

$phone->applyDiscount(10);
echo "After 10% off: " . $phone->getSummary() . PHP_EOL;

echo "Phone is a Product: " . ($phone instanceof Product ? "yes" : "no") . PHP_EOL;
echo "Parent of SmartPhone: " . get_parent_class($phone) . PHP_EOL;
echo "Parent of ElectronicItem: " . get_parent_class(get_parent_class($phone)) . PHP_EOL;
