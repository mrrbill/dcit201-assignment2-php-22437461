<?php
// Name: Enoch Bill Berko
// Student ID: 22437461
// Question 1: Encapsulation

declare(strict_types=1);

<?php

require_once "StudentRecord.php";

echo "====================================\n";
echo "       STUDENT ACADEMIC RECORD\n";
echo "====================================\n\n";

// Create student record
$student = new StudentRecord("12345678", "Ama Mensah");

echo "Student Name: " . $student->getName() . "\n";
echo "Student ID: " . $student->studentId . "\n\n";

// Add valid scores
echo "===== ADDING VALID SCORES =====\n";

var_dump($student->addScore("DCIT 201", 85));
var_dump($student->addScore("DCIT 203", 72));
var_dump($student->addScore("MATH 201", 68));
var_dump($student->addScore("STAT 111", 90));

echo "\n";

// Test invalid score
echo "===== TESTING INVALID SCORE =====\n";

var_dump($student->addScore("DCIT 205", 105));

// Test duplicate course
echo "\n===== TESTING DUPLICATE COURSE =====\n";

var_dump($student->addScore("DCIT 201", 95));

// Test badly formatted course code
echo "\n===== TESTING INVALID COURSE CODE =====\n";

var_dump($student->addScore("dcit201", 80));

// Display course information
echo "\n===== COURSE INFORMATION =====\n";

echo "DCIT 201 Score: " . $student->getScore("DCIT 201") . "\n";
echo "DCIT 203 Score: " . $student->getScore("DCIT 203") . "\n";

echo "Total Courses: " . $student->getCourseCount() . "\n";

echo "Average Score: " . number_format($student->getAverage(), 2) . "\n";

// Display grades
echo "\n===== COURSE GRADES =====\n";

echo "DCIT 201 Grade: " . $student->getGrade("DCIT 201") . "\n";
echo "DCIT 203 Grade: " . $student->getGrade("DCIT 203") . "\n";
echo "MATH 201 Grade: " . $student->getGrade("MATH 201") . "\n";
echo "STAT 111 Grade: " . $student->getGrade("STAT 111") . "\n";

// Test course that does not exist
echo "DCIT 207 Grade: " . $student->getGrade("DCIT 207") . "\n";

// Test empty name
echo "\n===== TESTING EMPTY NAME =====\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

// Test accessing private scores
echo "\n===== TESTING PRIVATE SCORES =====\n";

try {
    echo $student->scores;
} catch (Error $e) {
    echo "Error: Cannot access private scores from outside the class.\n";
}

// Test changing readonly student ID
echo "\n===== TESTING READONLY STUDENT ID =====\n";

try {
    $student->studentId = "87654321";
} catch (Error $e) {
    echo "Error: Cannot modify readonly student ID.\n";
}

echo "\n====================================\n";
echo "          TESTING COMPLETED\n";
echo "====================================\n";
