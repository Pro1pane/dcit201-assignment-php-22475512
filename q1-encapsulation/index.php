<?php

declare(strict_types=1);


// Name: Jonathan Kwaku Boye Yonnison
// Student ID: 22475512
// Question: 1 - Encapsulation


require_once "StudentRecord.php";

// Create a student record
$student = new StudentRecord("22475512", "Jonathan Kwaku Boye Yonnison");

echo "STUDENT ACADEMIC RECORD\n";
echo "-----------------------\n";

echo "Name: " . $student->getName() . "\n";
echo "Student ID: " . $student->studentId . "\n\n";

// Add valid scores
echo "Adding scores:\n";

var_dump($student->addScore("DCIT 201", 85));
var_dump($student->addScore("MATH 201", 78));
var_dump($student->addScore("DCIT 203", 69));

// Invalid score
echo "\nTesting invalid score:\n";
var_dump($student->addScore("DCIT 204", 110));

// Duplicate course
echo "\nTesting duplicate course:\n";
var_dump($student->addScore("DCIT 201", 90));

// Invalid course code
echo "\nTesting invalid course code:\n";
var_dump($student->addScore("dcit201", 80));

// Display results
echo "\nStudent Results:\n";

echo "Course count: " . $student->getCourseCount() . "\n";
echo "Average: " . $student->getAverage() . "\n";

echo "DCIT 201 Grade: " . $student->getGrade("DCIT 201") . "\n";
echo "MATH 201 Grade: " . $student->getGrade("MATH 201") . "\n";
echo "DCIT 203 Grade: " . $student->getGrade("DCIT 203") . "\n";
echo "Unknown course Grade: " . $student->getGrade("DCIT 205") . "\n";

// Test empty name
echo "\nTesting empty name:\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

// Test access to private scores
echo "\nTesting private scores:\n";

try {
    var_dump($student->scores);
} catch (Error $e) {
    echo "Error: Cannot access private scores.\n";
}

// Test changing readonly student ID
echo "\nTesting readonly student ID:\n";

try {
    $student->studentId = "12345678";
} catch (Error $e) {
    echo "Error: Cannot change readonly student ID.\n";
}
