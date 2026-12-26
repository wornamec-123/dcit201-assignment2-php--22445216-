<?php
declare(strict_types=1);
// Name: WORNAME CELESTINE AMI | ID: 22445216 | Q2

require_once __DIR__ . '/ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGb
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function getSummaryWithStorage(): string
    {
        return $this->getSummaryWithWarranty() . ' | Storage: ' . $this->storageGb . 'GB';
    }
}