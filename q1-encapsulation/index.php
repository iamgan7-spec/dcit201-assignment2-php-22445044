<?php
declare(strict_types=1);

// Name: Gerrard Noah
// Student ID: 22445044
// Question 1: Encapsulation Testing

require_once 'StudentRecord.php';

echo "===== STUDENT ACADEMIC RECORD =====\n\n";

$student = new StudentRecord("22445044", "Gerrard Noah");

echo "Student Name: " . $student->getName() . "\n";
echo "Student ID: " . $student->studentId . "\n\n";

// Valid scores
echo "Adding valid scores:\n";

var_dump($student->addScore("DCIT 201", 85.0));
var_dump($student->addScore("MATH 223", 76.0));
var_dump($student->addScore("PHYS 241", 68.0));

// Invalid score
echo "\nTesting score above 100:\n";
var_dump($student->addScore("DCIT 203", 105.0));

// Duplicate course
echo "\nTesting duplicate course:\n";
var_dump($student->addScore("DCIT 201", 90.0));

// Invalid course code
echo "\nTesting invalid course code:\n";
var_dump($student->addScore("dcit201", 80.0));

// Average and course count
echo "\nAverage: " . $student->getAverage() . "\n";
echo "Course Count: " . $student->getCourseCount() . "\n";

// Grades
echo "\nGrades:\n";

echo "DCIT 201: " . $student->getGrade("DCIT 201") . "\n";
echo "MATH 223: " . $student->getGrade("MATH 223") . "\n";
echo "PHYS 241: " . $student->getGrade("PHYS 241") . "\n";
echo "DCIT 203: " . $student->getGrade("DCIT 203") . "\n";

// Empty name test
echo "\nTesting empty name:\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Rejected: " . $e->getMessage() . "\n";
}

// Private scores test
echo "\nTesting private scores:\n";

try {
    var_dump($student->scores);
} catch (Error $e) {
    echo "Rejected: " . $e->getMessage() . "\n";
}

// Readonly student ID test
echo "\nTesting readonly student ID:\n";

try {
    $student->studentId = "12345678";
} catch (Error $e) {
    echo "Rejected: " . $e->getMessage() . "\n";
}