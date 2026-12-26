<?php
declare(strict_types=1);
// Name: WORNAME CELESTINE AMI | ID: 22445216 | Q4

require_once __DIR__ . '/Alert.php';
require_once __DIR__ . '/Schedulable.php';

class TextAlert extends Alert implements Schedulable
{
    public function getChannel(): string
    {
        return 'SMS';
    }

    public function isValidTarget(): bool
    {
        return (bool) preg_match('/^0(24|54|55|59|20|50|27|57|26|56)\d{7}$/', $this->target);
    }

    public function getCost(): float
    {
        $parts = (int) ceil(max(1, strlen($this->body)) / 160);
        return round($parts * 0.06, 2);
    }

    public function scheduleAt(string $dateTime): string
    {
        return sprintf('[SMS] Scheduled for %s to %s', $dateTime, $this->target);
    }
}