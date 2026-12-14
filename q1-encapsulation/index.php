<?php

declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

echo "=== Question 1: StudentRecord Tests ===\n\n";

$record = new StudentRecord('22467227', '  Maay  ');
echo "Student ID: " . $record->studentId . "\n";
echo "Student Name: " . $record->getName() . "\n";
echo "Initial Average: " . $record->getAverage() . " | Courses: " . $record->getCourseCount() . "\n\n";

echo "--- Adding Valid Scores ---\n";
var_dump($record->addScore('DCIT 201', 85.5));
var_dump($record->addScore('DCIT 203', 76.0));
var_dump($record->addScore('CBAS 210', 62.0));

echo "\n--- Rejecting Invalid Score / Duplicate / Bad Course Code ---\n";
echo "Score > 100 (DCIT 207 = 105): ";
var_dump($record->addScore('DCIT 207', 105.0));

echo "Duplicate course (DCIT 201 = 90): ";
var_dump($record->addScore('DCIT 201', 90.0));

echo "Bad course code ('dcit201'): ";
var_dump($record->addScore('dcit201', 80.0));

echo "Bad course code ('DCIT201'): ";
var_dump($record->addScore('DCIT201', 80.0));

echo "\n--- Average & Grades ---\n";
echo "Courses count: " . $record->getCourseCount() . "\n";
echo "Average score: " . $record->getAverage() . "\n";
echo "DCIT 201 score & grade: " . $record->getScore('DCIT 201') . " (" . $record->getGrade('DCIT 201') . ")\n";
echo "DCIT 203 score & grade: " . $record->getScore('DCIT 203') . " (" . $record->getGrade('DCIT 203') . ")\n";
echo "CBAS 210 score & grade: " . $record->getScore('CBAS 210') . " (" . $record->getGrade('CBAS 210') . ")\n";
echo "Unadded course grade (DCIT 209): " . $record->getGrade('DCIT 209') . "\n\n";

echo "--- Exception Tests (try/catch) ---\n";
try {
    $record->setName('   ');
} catch (Throwable $e) {
    echo "Empty name rejected: " . $e->getMessage() . "\n";
}

try {
    $testScores = $record->scores;
} catch (Throwable $e) {
    echo "External \$scores access blocked: " . $e->getMessage() . "\n";
}

try {
    $record->studentId = '99999999';
} catch (Throwable $e) {
    echo "\$studentId modification blocked: " . $e->getMessage() . "\n";
}