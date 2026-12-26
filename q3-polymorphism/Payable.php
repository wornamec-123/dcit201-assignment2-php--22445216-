<?php
declare(strict_types=1);
// Name: WORNAME CELESTINE AMI | ID: 22445216 | Q3

interface Payable
{
    public function calculatePay(): float;
    public function getRole(): string;
    public function getName(): string;
}