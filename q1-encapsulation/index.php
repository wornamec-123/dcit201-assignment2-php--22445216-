<?php
declare(strict_types=1);
// Name: WORNAME CELESTINE AMI | ID: 22445216 | Q1

require_once __DIR__ . '/StudentRecord.php';

$student = new StudentRecord('22445216', '  Ama Mensah  ');
echo $student->studentId . ' - ' . $student->getName() . PHP_EOL;

var_dump($student->addScore('DCIT 201', 82));
var_dump($student->addScore('STAT 201', 68));
var_dump($student->addScore('DCIT 201', 90)); // duplicate
var_dump($student->addScore('MATH 201', 120)); // out of range
var_dump($student->addScore('dcit201', 75)); // bad format

echo 'Count: ' . $student->getCourseCount() . PHP_EOL;
echo 'Average: ' . $student->getAverage() . PHP_EOL;
echo 'DCIT 201 Grade: ' . $student->getGrade('DCIT 201') . PHP_EOL;
echo 'COMP 201 Grade: ' . $student->getGrade('COMP 201') . PHP_EOL;

try {
    $student->setName('   ');
} catch (Throwable $e) {
    echo 'Name error: ' . $e->getMessage() . PHP_EOL;
}

try {
    echo $student->scores;
} catch (Throwable $e) {
    echo 'Scores error: ' . $e->getMessage() . PHP_EOL;
}

try {
    $student->studentId = '11111111';
} catch (Throwable $e) {
    echo 'ID error: ' . $e->getMessage() . PHP_EOL;
}