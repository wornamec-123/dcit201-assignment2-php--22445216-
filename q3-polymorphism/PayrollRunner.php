<?php
declare(strict_types=1);
// Name: WORNAME CELESTINE AMI | ID: 22445216 | Q3

require_once __DIR__ . '/Payable.php';
require_once __DIR__ . '/SalesStaff.php';
require_once __DIR__ . '/ShiftStaff.php';

class PayrollRunner
{
    /**
     * @param Payable[] $staffList
     */
    public static function totalPayroll(array $staffList): float
    {
        $sum = 0.0;
        foreach ($staffList as $member) {
            $sum += $member->calculatePay();
        }
        return round($sum, 2);
    }

    public static function calculateBonus(Payable $member, float $percent = 10.0): float
    {
        return round($member->calculatePay() * ($percent / 100.0), 2);
    }

    public static function describe(Payable $member): string
    {
        if ($member instanceof ShiftStaff) {
            return $member->getName() . ' is paid per shift/hour.';
        }
        if ($member instanceof SalesStaff) {
            return $member->getName() . ' recorded GHS ' . number_format($member->getSalesVolume(), 2) . ' in sales.';
        }
        return $member->getName() . ' receives a ' . $member->getRole() . ' payout.';
    }
}