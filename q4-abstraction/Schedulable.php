<?php
declare(strict_types=1);
// Name: WORNAME CELESTINE AMI | ID: 22445216 | Q4

interface Schedulable
{
    public function scheduleAt(string $dateTime): string;
}