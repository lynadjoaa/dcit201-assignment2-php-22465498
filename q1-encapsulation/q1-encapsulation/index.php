<?php
declare(strict_types=1);

// Name: Marilyn Dziedzorm Ayitey
// Student ID: 22465498
// Question 1: Encapsulation - Testing

require_once __DIR__ . '/StudentRecord.php';

echo "STUDENT ACADEMIC RECORD\n";
echo "======================\n";

$record = new StudentRecord("22465498", "Marilyn Dziedzorm Ayitey");

echo "Student: " . $record->getName() . "\n";
echo "Student ID: " . $record->studentId . "\n\n";

// Adding valid scores
echo "ADDING SCORES\n";

echo "DCIT 201: ";
var_export($record->addScore("DCIT 201", 85.0));
echo "\n";

echo "STAT 221: ";
var_export($record->addScore("STAT 221", 78.0));
echo "\n";

echo "MATH 201: ";
var_export($record->addScore("MATH 201", 65.0));
echo "\n\n";

// Testing invalid scores
echo "TESTING INVALID SCORES\n";

echo "Score above 100: ";
var_export($record->addScore("DCIT 202", 120.0));
echo "\n";

echo "Duplicate course: ";
var_export($record->addScore("DCIT 201", 90.0));
echo "\n";

echo "Bad course code: ";
var_export($record->addScore("dcit201", 80.0));
echo "\n\n";

// Average and course count
echo "Course count: " . $record->getCourseCount() . "\n";
echo "Average: " . $record->getAverage() . "\n\n";

// Displaying grades
echo "GRADES\n";

echo "DCIT 201: " . $record->getGrade("DCIT 201") . "\n";
echo "STAT 221: " . $record->getGrade("STAT 221") . "\n";
echo "MATH 201: " . $record->getGrade("MATH 201") . "\n";
echo "Unknown course: " . $record->getGrade("DCIT 203") . "\n\n";

// Testing empty name
echo "TESTING EMPTY NAME\n";

try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Rejected: " . $e->getMessage() . "\n";
}

// Testing private scores
echo "\nTESTING PRIVATE SCORES\n";

try {
    var_dump($record->scores);
} catch (Error $e) {
    echo "Access denied: private property cannot be accessed.\n";
}

// Testing readonly student ID
echo "\nTESTING READONLY STUDENT ID\n";

try {
    $record->studentId = "12345678";
} catch (Error $e) {
    echo "Change denied: student ID is readonly.\n";
}

echo "\nTEST COMPLETE\n";
