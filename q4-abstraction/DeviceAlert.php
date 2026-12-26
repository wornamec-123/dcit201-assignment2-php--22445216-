<?php
declare(strict_types=1);
// Name: WORNAME CELESTINE AMI | ID: 22445216 | Q4

require_once __DIR__ . '/Alert.php';

class DeviceAlert extends Alert
{
    public function getChannel(): string
    {
        return 'Push';
    }

    public function isValidTarget(): bool
    {
        return str_starts_with($this->target, 'tok_') && strlen($this->target) >= 12;
    }

    public function getCost(): float
    {
        return 0.00;
    }
}