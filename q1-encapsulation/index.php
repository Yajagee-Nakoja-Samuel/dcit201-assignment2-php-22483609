<?php
declare(strict_types=1);
// Yajagee Nakoja Samuel - 22483609 - Question 1

require_once __DIR__ . '/StudentRecord.php';

function show(string $label, bool $result): void
{
    echo $label . ': ' . ($result ? 'added' : 'rejected') . PHP_EOL;
}

$record = new StudentRecord('22483609', 'Ama Mensah');
echo "Record: {$record->studentId} - {$record->getName()}" . PHP_EOL;
echo 'Average with no scores: ' . $record->getAverage() . PHP_EOL;

show('DCIT 201 = 85', $record->addScore('DCIT 201', 85));
show('MATH 223 = 67.5', $record->addScore('MATH 223', 67.5));
show('UGRC 210 = 74', $record->addScore('UGRC 210', 74));
show('STAT 111 = 105', $record->addScore('STAT 111', 105));
show('DCIT 201 again', $record->addScore('DCIT 201', 90));
show('dcit201 = 60', $record->addScore('dcit201', 60));

echo 'Courses: ' . $record->getCourseCount() . PHP_EOL;
echo 'DCIT 201 score: ' . $record->getScore('DCIT 201') . PHP_EOL;
echo 'Average: ' . $record->getAverage() . PHP_EOL;

foreach (['DCIT 201', 'MATH 223', 'UGRC 210', 'STAT 111'] as $code) {
    echo "Grade for $code: " . $record->getGrade($code) . PHP_EOL;
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}

try {
    echo count($record->scores);
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}

try {
    $record->studentId = '11111111';
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}

try {
    new StudentRecord('123', 'Kofi');
} catch (InvalidArgumentException $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}