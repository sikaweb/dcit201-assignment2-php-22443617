<?php
// Name: Nana Kojo Sika Adu, Student ID: 22443617, Question 2
declare(strict_types=1);

require_once 'Products.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 25, 'FD-002', '2026-11-30');
$kettle = new ElectronicItem('Electric Kettle', 180, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A15', 2500, 'PH-001', 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}

foreach ([$rice, $milk] as $food) {
    $status = $food->isExpired('2026-12-28') ? 'expired' : 'not expired';
    echo "{$food->getSku()} is $status" . PHP_EOL;
}

$phone->applyDiscount(10);
echo 'After 10% discount: ' . $phone->getSummary() . PHP_EOL;

echo 'Is a Product: ' . ($phone instanceof Product ? 'yes' : 'no') . PHP_EOL;
$parent = get_parent_class($phone);
echo 'Parent: ' . $parent . PHP_EOL;
echo 'Grandparent: ' . get_parent_class($parent) . PHP_EOL;