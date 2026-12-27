
<?php
declare(strict_types=1);

// Name: Kofi (replace with full name) | Student ID: 22493429 | Question 1

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('22493429', '  Kofi Mensah  ');
echo "Student: {$record->getName()} ({$record->studentId})\n";

var_dump($record->addScore('DCIT 201', 84.5));
var_dump($record->addScore('STAT 112', 72.0));

// Rejected cases
var_dump($record->addScore('DCIT 201', 90.0));     // duplicate
var_dump($record->addScore('MATH 121', 105.0));    // score > 100
var_dump($record->addScore('dcit201', 80.0));     // bad format

echo "Courses: {$record->getCourseCount()}\n";
echo "Average: {$record->getAverage()}\n";
echo "DCIT 201 score & grade: " . ($record->getScore('DCIT 201') ?? 'N/A') . " ({$record->getGrade('DCIT 201')})\n";
echo "MATH 121 grade: {$record->getGrade('MATH 121')}\n";

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected: {$e->getMessage()}\n";
}

try {
    /** @phpstan-ignore-next-line */
    $scores = $record->scores;
} catch (Error $e) {
    echo "Private \$scores blocked: {$e->getMessage()}\n";
}

try {
    /** @phpstan-ignore-next-line */
    $record->studentId = '99999999';
} catch (Error $e) {
    echo "Readonly \$studentId blocked: {$e->getMessage()}\n";
}