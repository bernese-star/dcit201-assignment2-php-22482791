[//]: # ( DCIT 201 Assignment 2 - PHP)


Name: Bernice Dwamena Nkansah 
Student ID: 22482791



GitHub Repository:https://github.com/bernese-star/dcit201-assignment2-php-22482791

 Question 1: Encapsulation

 Description

This question demonstrates encapsulation using a StudentRecord class
that stores student information and course scores securely.

[//]: # ( How to Run)

From the project root directory:

php q1-encapsulation/index.php

[//]: # (Explanation: Private vs Readonly)

The private keyword restricts access to a property so that it can
only be accessed within the class where it is declared.

The readonly keyword prevents a property from being modified
after it has been initialized.

The studentId property is public readonly because other parts
of the program need to read the student's ID, but should not
be allowed to change it.

The scores property is private because scores must only be
added through the addScore() method, which validates the input.

[//]: # ( Program Output)

Student record created successfully!
Student ID: 12345678
Student Name: Bernice Dwamena

Testing empty name validation:
Error: Student name cannot be empty.

Testing course scores:
true
true
false
false
false

Testing getScore():
DCIT 201: 85.0
DCIT 205: NULL

Testing course count and average:
Number of courses: 2
Average score: 78.50

Testing grades:
DCIT 201: A
MATH 121: B
STAT 111: N/A
DCIT 205: N/A

Testing private scores access:
Error: Cannot access private property StudentRecord::$scores

Testing readonly student ID:
Error: Cannot modify readonly property StudentRecord::$studentId