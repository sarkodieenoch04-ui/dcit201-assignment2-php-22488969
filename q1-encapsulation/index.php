<?php
// Name: Sarkodie Enoch Ofori
// Student ID: 22488969
// Question 1: Encapsulation Testing

declare(strict_types=1);

require_once 'StudentRecord.php';

echo "===== STUDENT ACADEMIC RECORD =====\n\n";

$student = new StudentRecord("22488969", "Sarkodie Enoch Ofori");

echo "Student ID: " . $student->studentId . "\n";
echo "Student Name: " . $student->getName() . "\n\n";

echo "===== ADDING SCORES =====\n";

var_dump($student->addScore("DCIT 201", 85));
var_dump($student->addScore("DCIT 207", 78));
var_dump($student->addScore("MATH 121", 65));

echo "\n===== TESTING INVALID ENTRIES =====\n";

echo "Score above 100: ";
var_dump($student->addScore("DCIT 205", 120));

echo "Duplicate course: ";
var_dump($student->addScore("DCIT 201", 90));

echo "Bad course code: ";
var_dump($student->addScore("dcit201", 70));

echo "\n===== STUDENT RESULTS =====\n";

echo "Number of Courses: " . $student->getCourseCount() . "\n";
echo "Average Score: " . $student->getAverage() . "\n";

echo "DCIT 201 Grade: " . $student->getGrade("DCIT 201") . "\n";
echo "DCIT 207 Grade: " . $student->getGrade("DCIT 207") . "\n";
echo "MATH 121 Grade: " . $student->getGrade("MATH 121") . "\n";

echo "Unknown Course Grade: " . $student->getGrade("DCIT 202") . "\n";

echo "\n===== TESTING EMPTY NAME =====\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\n===== TESTING PRIVATE SCORES =====\n";

try {
    var_dump($student->scores);
} catch (Error $e) {
    echo "Error: Cannot access private scores from outside the class.\n";
}

echo "\n===== TESTING READONLY STUDENT ID =====\n";

try {
    $student->studentId = "12345678";
} catch (Error $e) {
    echo "Error: Cannot change a readonly student ID.\n";
}

echo "\n===== TEST COMPLETE =====\n";