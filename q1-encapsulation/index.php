<?php
// Name: Nana Kojo Sika Adu, Student ID: 22443617, Question 1
declare(strict_types=1);

require_once 'StudentRecord.php';

$record = new StudentRecord('22443617', '  Ama Mensah  ');
echo $record->studentId . ' - ' . $record->getName() . PHP_EOL;

echo 'Average with no scores: ' . $record->getAverage() . PHP_EOL;

$tests = [
    ['DCIT 201', 82],
    ['DCIT 203', 76.5],
    ['DCIT 205', 64],
    ['DCIT 207', 105],
    ['DCIT 201', 50],
    ['dcit201', 70],
];

foreach ($tests as [$code, $score]) {
    $result = $record->addScore($code, $score) ? 'added' : 'rejected';
    echo "$code ($score): $result" . PHP_EOL;
}

echo 'Courses: ' . $record->getCourseCount() . PHP_EOL;
echo 'DCIT 201 score: ' . $record->getScore('DCIT 201') . PHP_EOL;
echo 'Average: ' . $record->getAverage() . PHP_EOL;

foreach (['DCIT 201', 'DCIT 203', 'DCIT 205', 'DCIT 207'] as $code) {
    echo "$code grade: " . $record->getGrade($code) . PHP_EOL;
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . PHP_EOL;
}

try {
    echo $record->scores['DCIT 201'];
} catch (Error $e) {
    echo $e->getMessage() . PHP_EOL;
}

try {
    $record->studentId = '11111111';
} catch (Error $e) {
    echo $e->getMessage() . PHP_EOL;
}