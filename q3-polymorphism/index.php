<?php
declare(strict_types=1);
// Name: WORNAME CELESTINE AMI | ID: 22445216 | Q3

require_once __DIR__ . '/FixedStaff.php';
require_once __DIR__ . '/ShiftStaff.php';
require_once __DIR__ . '/SalesStaff.php';
require_once __DIR__ . '/PayrollRunner.php';

/** @var Payable[] $team */
$team = [
    new FixedStaff('EMP-201', 'Nana Agyemang', 4800.00, 'Salaried'),
    new ShiftStaff('EMP-202', 'Akosua Mensah', 162.5, 38.00),
    new SalesStaff('EMP-203', 'Yaw Darko', 1800.00, 24000.00, 0.08),
    new FixedStaff('EMP-204', 'Efua Tetteh', 1350.00, 'Intern'),
];

echo "=== Staff Payroll ===" . PHP_EOL;
foreach ($team as $member) {
    printf(
        "[%s] %s (%s) - GHS %.2f%s",
        $member instanceof StaffMember ? $member->getStaffId() : 'N/A',
        $member->getName(),
        $member->getRole(),
        $member->calculatePay(),
        PHP_EOL
    );
}

printf("Total Payroll: GHS %.2f%s", PayrollRunner::totalPayroll($team), PHP_EOL);

$salesRep = $team[2];
echo PHP_EOL . "=== Bonus Calculations (for " . $salesRep->getName() . ") ===" . PHP_EOL;
printf("Default (10%%): GHS %.2f%s", PayrollRunner::calculateBonus($salesRep), PHP_EOL);
printf("Custom (15%%): GHS %.2f%s", PayrollRunner::calculateBonus($salesRep, 15.0), PHP_EOL);

echo PHP_EOL . "=== Descriptions ===" . PHP_EOL;
foreach ($team as $member) {
    echo PayrollRunner::describe($member) . PHP_EOL;
}