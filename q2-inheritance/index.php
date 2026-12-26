<?php
declare(strict_types=1);
// Name: WORNAME CELESTINE AMI | ID: 22445216 | Q2

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2026-12-26';

$rice = new FoodItem('Kofi Rice 5kg', 135.00, 'GR-701', '2027-08-15');
$yoghurt = new FoodItem('Plain Yoghurt 500ml', 28.50, 'GR-702', '2026-10-10');
$monitor = new ElectronicItem('Lab Monitor 24"', 1950.00, 'TECH-44', 18);
$phone = new SmartPhone('Tecno Spark 30', 3100.00, 'PH-908', 12, 128);

echo $rice->getSummaryWithExpiry() . ' | Expired: ' . ($rice->isExpired($today) ? 'yes' : 'no') . PHP_EOL;
echo $yoghurt->getSummaryWithExpiry() . ' | Expired: ' . ($yoghurt->isExpired($today) ? 'yes' : 'no') . PHP_EOL;
echo $monitor->getSummaryWithWarranty() . PHP_EOL;
echo $phone->getSummaryWithStorage() . PHP_EOL;

$phone->applyDiscount(15.0);
echo 'Discounted phone: ' . $phone->getSummaryWithStorage() . PHP_EOL;

var_dump($phone instanceof Product);
echo 'Parent of SmartPhone: ' . get_parent_class($phone) . PHP_EOL;
echo 'Parent of ElectronicItem: ' . get_parent_class($monitor) . PHP_EOL;