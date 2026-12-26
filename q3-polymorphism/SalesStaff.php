<?php
declare(strict_types=1);
// Name: WORNAME CELESTINE AMI | ID: 22445216 | Q3

require_once __DIR__ . '/StaffMember.php';

class SalesStaff extends StaffMember
{
    public function __construct(
        string $staffId,
        string $fullName,
        private float $baseRetainer,
        private float $salesVolume,
        private float $commissionRate
    ) {
        parent::__construct($staffId, $fullName);
    }

    public function calculatePay(): float
    {
        return round($this->baseRetainer + ($this->salesVolume * $this->commissionRate), 2);
    }

    public function getRole(): string
    {
        return 'Sales & Commission';
    }

    public function getSalesVolume(): float
    {
        return $this->salesVolume;
    }
}