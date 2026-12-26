<?php
declare(strict_types=1);
// Name: WORNAME CELESTINE AMI | ID: 22445216 | Q3

require_once __DIR__ . '/StaffMember.php';

class FixedStaff extends StaffMember
{
    public function __construct(
        string $staffId,
        string $fullName,
        private float $monthlyPay,
        private string $roleLabel = 'Full-Time'
    ) {
        parent::__construct($staffId, $fullName);
    }

    public function calculatePay(): float
    {
        return $this->monthlyPay;
    }

    public function getRole(): string
    {
        return $this->roleLabel;
    }
}