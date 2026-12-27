<?php
// Name: Alfred Kwame Awuah | Student ID: 22440315 | Question 2
declare(strict_types=1);

require __DIR__ . '/classes.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 25, 'FD-002', '2026-11-15');
$tv = new ElectronicItem('LED TV 43in', 2800, 'EL-001', 24);
$phone = new SmartPhone('Galaxy A15', 2000, 'PH-001', 12, 128);

foreach ([$rice, $milk, $tv, $phone] as $p) {
    echo $p->getSummary() . "\n";
}
$today = '2026-12-27';
foreach ([$rice, $milk] as $f) {
    echo "{$f->getSku()} expired on $today? " . ($f->isExpired($today) ? 'Yes' : 'No') . "\n";
}
$phone->applyDiscount(10);
echo "After 10% off: {$phone->getSummary()}\n";
try { $phone->applyDiscount(150); } catch (InvalidArgumentException $e) { echo $e->getMessage() . "\n"; }

echo 'SmartPhone instanceof Product: ' . var_export($phone instanceof Product, true) . "\n";
for ($c = get_class($phone); $c !== false; $c = get_parent_class($c)) {
    echo $c . "\n";
}
