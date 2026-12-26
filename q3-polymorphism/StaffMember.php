<?php
declare(strict_types=1);
// Name: WORNAME CELESTINE AMI | ID: 22445216 | Q3

require_once __DIR__ . '/Payable.php';

abstract class StaffMember implements Payable
{
    public function __construct(
        protected string $staffId,
        protected string $fullName
    ) {}

    public function getStaffId(): string
    {
        return $this->staffId;
    }

    public function getName(): string
    {
        return $this->fullName;
    }
}