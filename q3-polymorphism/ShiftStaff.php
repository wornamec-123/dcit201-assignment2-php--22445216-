<?php
declare(strict_types=1);
// Name: WORNAME CELESTINE AMI | ID: 22445216 | Q3

require_once __DIR__ . '/StaffMember.php';

class ShiftStaff extends StaffMember
{
    public function __construct(
        string $staffId,
        string $fullName,
        private float $hoursWorked,
        private float $hourlyRate
    ) {
        parent::__construct($staffId, $fullName);
    }

    public function calculatePay(): float
    {
        return round($this->hoursWorked * $this->hourlyRate, 2);
    }

    public function getRole(): string
    {
        return 'Shift-Based';
    }
}