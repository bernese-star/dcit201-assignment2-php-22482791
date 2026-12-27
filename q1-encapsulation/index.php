<?php
declare(strict_types=1);

// Name: Bernice Dwamena
// Student ID: 22482791
// Question 1: Encapsulation

require_once 'StudentRecord.php';

try {
    $student = new StudentRecord("12345678", "Bernice");

    echo "Student record created successfully!" . PHP_EOL;
    echo "Student ID: " . $student->studentId . PHP_EOL;

$student->setName("   Bernice Dwamena   ");

echo "Student Name: " . $student->getName() . PHP_EOL;


} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
}
echo PHP_EOL . "Testing empty name validation:" . PHP_EOL;

try {
    $student->setName("     ");
    echo "Name updated successfully!" . PHP_EOL;

} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
}
echo PHP_EOL . "Testing course scores:" . PHP_EOL;

var_export($student->addScore("DCIT 201", 85.0));
echo PHP_EOL;

var_export($student->addScore("MATH 121", 72.0));
echo PHP_EOL;

var_export($student->addScore("DCIT 201", 90.0));
echo PHP_EOL;

var_export($student->addScore("DCIT201", 75.0));
echo PHP_EOL;

var_export($student->addScore("DCIT 202", 105.0));
echo PHP_EOL;
echo PHP_EOL . "Testing getScore():" . PHP_EOL;

echo "DCIT 201: ";
var_export($student->getScore("DCIT 201"));

echo PHP_EOL;

echo "DCIT 205: ";
var_export($student->getScore("DCIT 205"));

echo PHP_EOL;

echo PHP_EOL . "Testing course count and average:" . PHP_EOL;

echo "Number of courses: " . $student->getCourseCount() . PHP_EOL;

echo "Average score: " . number_format($student->getAverage(), 2) . PHP_EOL;
echo PHP_EOL . "Testing grades:" . PHP_EOL;

echo "DCIT 201: " . $student->getGrade("DCIT 201") . PHP_EOL;

echo "MATH 121: " . $student->getGrade("MATH 121") . PHP_EOL;

echo "STAT 111: " . $student->getGrade("STAT 111") . PHP_EOL;

echo "DCIT 205: " . $student->getGrade("DCIT 205") . PHP_EOL;

echo PHP_EOL . "Testing private scores access:" . PHP_EOL;

try {
    echo $student->scores;
} catch (Error $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
}
echo PHP_EOL . "Testing readonly student ID:" . PHP_EOL;

try {
    $student->studentId = "87654321";
} catch (Error $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
}
