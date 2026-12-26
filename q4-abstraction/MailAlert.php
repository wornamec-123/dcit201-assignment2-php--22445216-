<?php
declare(strict_types=1);
// Name: WORNAME CELESTINE AMI | ID: 22445216 | Q4

require_once __DIR__ . '/Alert.php';
require_once __DIR__ . '/Schedulable.php';

class MailAlert extends Alert implements Schedulable
{
    public function getChannel(): string
    {
        return 'Email';
    }

    public function isValidTarget(): bool
    {
        return filter_var($this->target, FILTER_VALIDATE_EMAIL) !== false;
    }

    public function getCost(): float
    {
        return 0.00;
    }

    public function scheduleAt(string $dateTime): string
    {
        return sprintf('[Email] Scheduled for %s to %s', $dateTime, $this->target);
    }
}