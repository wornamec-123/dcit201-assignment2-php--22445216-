<?php
declare(strict_types=1);
// Name: WORNAME CELESTINE AMI | ID: 22445216 | Q4

require_once __DIR__ . '/Alert.php';
require_once __DIR__ . '/Schedulable.php';

class AlertDispatcher
{
    /**
     * @param Alert[] $alerts
     */
    public static function totalValidCost(array $alerts): float
    {
        $total = 0.0;
        foreach ($alerts as $alert) {
            if ($alert->isValidTarget()) {
                $total += $alert->getCost();
            }
        }
        return round($total, 2);
    }

    /**
     * @param Alert[] $alerts
     * @return Schedulable[]
     */
    public static function validSchedulables(array $alerts): array
    {
        $result = [];
        foreach ($alerts as $alert) {
            if ($alert->isValidTarget() && $alert instanceof Schedulable) {
                $result[] = $alert;
            }
        }
        return $result;
    }
}