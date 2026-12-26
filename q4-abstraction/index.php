<?php
declare(strict_types=1);
// Name: WORNAME CELESTINE AMI | ID: 22445216 | Q4

require_once __DIR__ . '/TextAlert.php';
require_once __DIR__ . '/MailAlert.php';
require_once __DIR__ . '/DeviceAlert.php';
require_once __DIR__ . '/AlertDispatcher.php';

/** @var Alert[] $alerts */
$alerts = [
    new TextAlert('0245551234', 'Lectures resume at 8:00 AM tomorrow in Lab B.'),
    new TextAlert('0508884321', 'Reminder: Your DCIT 201 PHP assignment is due Friday evening.'),
    new MailAlert('ami.worname@ug.edu.gh', 'Your practical grades have been published.'),
    new DeviceAlert('tok_gh9988776655', 'New announcement in DCIT 201.'),
    new TextAlert('99999', 'Should fail phone check.'),
    new MailAlert('not-an-email', 'Should fail email check.'),
    new DeviceAlert('tok_tiny', 'Should fail token check.'),
];

echo "=== Sending All Alerts ===" . PHP_EOL;
foreach ($alerts as $alert) {
    echo $alert->send() . PHP_EOL;
}

printf(
    "%sTotal Cost (valid alerts): GHS %.2f%s",
    PHP_EOL,
    AlertDispatcher::totalValidCost($alerts),
    PHP_EOL
);

echo PHP_EOL . "=== Scheduling All Valid Schedulable Alerts ===" . PHP_EOL;
$scheduleTime = '2026-12-28 09:00';
foreach (AlertDispatcher::validSchedulables($alerts) as $schedulable) {
    echo $schedulable->scheduleAt($scheduleTime) . PHP_EOL;
}