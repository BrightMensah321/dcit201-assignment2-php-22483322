<?php

declare(strict_types=1);

// Name: Asare Bright Asinor Mensah Jr.
// Student ID: 22483322
// Question 1

require_once __DIR__ . '/StudentRecord.php';

function showAdd(StudentRecord $record, string $courseCode, float $score): void
{
    $result = $record->addScore($courseCode, $score) ? 'added' : 'rejected';
    echo "$courseCode with score $score: $result\n";
}

$record = new StudentRecord('12345678', '  Ama Mensah  ');
echo "Student: {$record->getName()} ({$record->studentId})\n";
echo "Average with no scores: {$record->getAverage()}\n";

echo "\n-- Valid scores --\n";
showAdd($record, 'DCIT 201', 82.5);
showAdd($record, 'MATH 223', 67);
showAdd($record, 'PHYS 241', 44);

echo "\n-- Scores that should be rejected --\n";
showAdd($record, 'DCIT 203', 120);
showAdd($record, 'DCIT 203', -5);
showAdd($record, 'DCIT 201', 90);
showAdd($record, 'dcit201', 70);

echo "\n-- Results --\n";
echo "Courses: {$record->getCourseCount()}\n";
echo "Average: {$record->getAverage()}\n";
echo "Score in MATH 223: {$record->getScore('MATH 223')}\n";
foreach (['DCIT 201', 'MATH 223', 'PHYS 241', 'DCIT 203'] as $courseCode) {
    echo "Grade in $courseCode: {$record->getGrade($courseCode)}\n";
}

echo "\n-- Protection checks --\n";
try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Empty name: {$e->getMessage()}\n";
}

try {
    new StudentRecord('1234', 'Kofi');
} catch (InvalidArgumentException $e) {
    echo "Bad ID: {$e->getMessage()}\n";
}

try {
    print_r($record->scores);
} catch (Error $e) {
    echo "Reading scores: {$e->getMessage()}\n";
}

try {
    $record->studentId = '87654321';
} catch (Error $e) {
    echo "Changing ID: {$e->getMessage()}\n";
}
