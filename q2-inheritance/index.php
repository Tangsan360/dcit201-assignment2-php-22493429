
<?php
declare(strict_types=1);

// Name: Kofi (replace with full name) | Student ID: 22493429 | Question 2

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2026-12-27';

$expiredRice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2026-10-01');
$freshMilk   = new FoodItem('Fresh Milk 1L', 28.50, 'FD-002', '2027-02-15');
$monitor     = new ElectronicItem('Campus Monitor 24"', 1850.00, 'EL-101', 24);
$phone       = new SmartPhone('Pixel 9a', 5200.00, 'SP-301', 12, 256);

echo $expiredRice->getDetailedSummary() . "\n";
echo $freshMilk->getDetailedSummary() . "\n";
echo $monitor->getDetailedSummary() . "\n";
echo $phone->getDetailedSummary() . "\n\n";

echo "Expired rice expired on {$today}? " . ($expiredRice->isExpired($today) ? 'yes' : 'no') . "\n";
echo "Fresh milk expired on {$today}? " . ($freshMilk->isExpired($today) ? 'yes' : 'no') . "\n\n";

$phone->applyDiscount(10.0);
echo "After 10% discount on phone:\n";
echo $phone->getDetailedSummary() . "\n\n";

echo "phone instanceof Product: " . ($phone instanceof Product ? 'true' : 'false') . "\n";
echo "phone instanceof ElectronicItem: " . ($phone instanceof ElectronicItem ? 'true' : 'false') . "\n";
echo "get_parent_class(SmartPhone): " . get_parent_class($phone) . "\n";
echo "get_parent_class(ElectronicItem): " . get_parent_class(ElectronicItem::class) . "\n";