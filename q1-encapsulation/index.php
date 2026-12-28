<?php
declare(strict_types=1);
// Name: ADAMS SAMIRA
// Student ID: 22457557
// Question 1: Encapsulation - Testing Program


require_once 'StudentRecord.php';

echo "===== STUDENT ACADEMIC RECORD =====\n\n";

// Create a student record
$record = new StudentRecord("22457557", "Adams Samira");

echo "Student ID: " . $record->studentId . "\n";
echo "Student Name: " . $record->getName() . "\n\n";

// Add valid scores
echo "===== ADDING SCORES =====\n";

var_dump($record->addScore("DCIT 201", 85.0));
var_dump($record->addScore("DCIT 202", 78.0));
var_dump($record->addScore("MATH 223", 68.0));

// Test invalid score above 100
echo "\n===== INVALID SCORE TEST =====\n";
var_dump($record->addScore("DCIT 203", 105.0));

// Test duplicate course
echo "\n===== DUPLICATE COURSE TEST =====\n";
var_dump($record->addScore("DCIT 201", 90.0));

// Test badly formatted course code
echo "\n===== INVALID COURSE CODE TEST =====\n";
var_dump($record->addScore("dcit201", 75.0));

// Display course count and average
echo "\n===== ACADEMIC SUMMARY =====\n";
echo "DCIT 201 score: " . $record->getScore("DCIT 201") . "\n";
echo "Number of courses: " . $record->getCourseCount() . "\n";
echo "Average score: " . $record->getAverage() . "\n";

// Display grades
echo "\n===== COURSE GRADES =====\n";
echo "DCIT 201: " . $record->getGrade("DCIT 201") . "\n";
echo "DCIT 202: " . $record->getGrade("DCIT 202") . "\n";
echo "MATH 223: " . $record->getGrade("MATH 223") . "\n";
echo "DCIT 204: " . $record->getGrade("DCIT 204") . "\n";

// Test empty name rejection
echo "\n===== EMPTY NAME TEST =====\n";

try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Rejected: " . $e->getMessage() . "\n";
}

// Test private scores property
echo "\n===== PRIVATE SCORES TEST =====\n";

try {
    var_dump($record->scores);
} catch (Error $e) {
    echo "Access denied: " . $e->getMessage() . "\n";
}

// Test readonly student ID
echo "\n===== READONLY STUDENT ID TEST =====\n";

try {
    $record->studentId = "12345678";
} catch (Error $e) {
    echo "Modification denied: " . $e->getMessage() . "\n";
}

echo "\n===== TESTING COMPLETE =====\n";
