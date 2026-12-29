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

Question 2 -Inheritance
1. Why can SmartPhone access $this->name but not $this->sku?
   The SmartPhone class can access $this->name because the property is declared protected in the Product class. Protected properties are accessible within the declaring class and its subclasses.

However, $this->sku is declared private, meaning it can only be accessed directly within Product. Although SmartPhone inherits from ElectronicItem, which extends Product, it cannot directly access the private SKU property.

Instead, SmartPhone can use the inherited public getSku() method to retrieve the SKU.

2. Why can't FoodItem override getSku()?
   The getSku() method in Product is declared final, which prevents subclasses from overriding it.

When I attempted to override getSku() in FoodItem, PHP displayed the following error:
(Fatal error: Cannot override final method Product::getSku() in C:\Users\FIXya TECH\Desktop\dcit201-assignment2-php\q2-inheritance\FoodItem.php on line 32)
This demonstrates that a final method can be inherited and called by subclasses but cannot be redefined by them.
Output for question
Testing Food Items:
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry Date: 2026-01-15
Fresh Milk (FD-002) - GHS 35.00 | Expiry Date: 2026-12-30

Rice expired? true
Milk expired? false

Testing Electronic Items:
HP Laptop (EL-001) - GHS 4500.00 | Warranty: 24 months
Samsung Galaxy (SP-001) - GHS 3000.00 | Warranty: 12 months | Storage: 128GB

Applying 10% discount to smartphone:
Samsung Galaxy (SP-001) - GHS 2700.00 | Warranty: 12 months | Storage: 128GB

[//]: # (How to Run)

From the project root directory:
php q2-abstraction/index.php


 Question 3: Polymorphism

Description
This question demonstrates polymorphism using different payment
methods that implement a common PaymentMethod interface.

The supported payment methods are MobileMoney, CardPayment,
CashPayment and BankTransfer.

[//]: # (How to Run)

From the project root directory:

php q3-polymorphism/index.php

How checkout() Demonstrates Polymorphism

The checkout() function accepts an object implementing the
PaymentMethod interface.

Although different payment objects are passed to checkout(),
the function does not need to check their specific classes.

Each payment class provides its own implementation of
getName() and getFee().

When checkout() calls these methods, PHP executes the
implementation belonging to the actual payment object.

This allows the same checkout() function to produce different
results without changing its code.

[//]: # (Supporting a New Payment Type)

To support a new payment type such as GiftVoucher, I would
create a new class called GiftVoucher that implements the
PaymentMethod interface.

The new class would implement getName() and getFee() according
to the voucher's requirements.

I would also create an object of GiftVoucher and include it
in the payment methods being tested.

I would not need to modify the PaymentMethod interface or
the checkout() function because they already support any
class implementing PaymentMethod.

[//]: # (Program Output)

Testing Payment Methods:
Amount: GHS 200.00 | Method: MTN Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 9876 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: GCB Bank Transfer | Fee: GHS 3.50 | Total: GHS 203.50

Total Fees: GHS 10.50

Testing invalid mobile money number:
Error: Phone number must contain 10 digits and start with 0.


Question 4: Abstraction

 Description
This question demonstrates abstraction by implementing a report
exporting system that generates student scores in CSV and Markdown
formats.

How to Run

From the project root directory:
php q4-abstraction/index.php

[//]: # ( Why export&#40;&#41; Is Final)
The export() method is declared final because it defines the
common report-generation process.

Every exporter must follow the same sequence:
header, rows, and footer.

Declaring export() as final prevents subclasses from overriding
this process.

[//]: # ( Why formatHeader&#40;&#41; and formatRow&#40;&#41; Are Abstract)

The formatHeader() and formatRow() methods are abstract because
different exporters require different formatting.

CsvExporter implements these methods using comma-separated values,
while MarkdownExporter implements them using Markdown table syntax.

This allows each subclass to provide its own formatting while
following the same export process.

[//]: # (Interface, Abstract Class, and Trait)
The Exportable interface defines the contract that all exporters
must follow. It requires export() and getFileExtension().

The ReportExporter abstract class provides shared functionality
such as the constructor, export() process, and formatFooter().
It also declares abstract formatting methods that subclasses
must implement.

The Timestampable trait provides a reusable stamp() method,
which generates the timestamp message included in the report footer.

[//]: # (Program Output)
Testing Report Exporters:

CSV Report:
Student,Course,Score
Bernice,DCIT 201,85
Ama,DCIT 201,92
Kofi,DCIT 201,78
Total records: 3
Generated on 2026-12-26

Markdown Report:

[//]: # ( Student Lab Scores)

| Student | Course | Score |
| --- | --- | --- |
| Bernice | DCIT 201 | 85 |
| Ama | DCIT 201 | 92 |
| Kofi | DCIT 201 | 78 |
Total records: 3
Generated on 2026-12-26

Saving Reports:
CSV saved to: C:\Users\FIXya TECH\Desktop\dcit201-assignment2-php\q4-abstraction/output/student_scores.csv
Markdown saved to: C:\Users\FIXya TECH\Desktop\dcit201-assignment2-php\q4-abstraction/output/student_scores.md

Testing abstract class instantiation:
Error: Cannot instantiate abstract class ReportExporter

[//]: # (AI Tools Usage)
Yes , I leveraged on AI tools.
The tool gave me a deeper understanding on OOP concepts
such as encapsulation, inheritance, polymorphism, and abstraction.
It also provided guidance on PHP syntax, debugging errors etc.