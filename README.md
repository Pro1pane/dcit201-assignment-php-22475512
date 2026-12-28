# dcit201-assignment-php-22475512
Name: Jonathan Kwaku Boye Yonnison
Student ID: 22475512
Course: DCIT201
Language: PHP

GitHub Repository: [PASTE YOUR GITHUB REPOSITORY LINK HERE]

Introduction

This assignment demonstrates four major Object-Oriented Programming (OOP) concepts in PHP: Encapsulation, Inheritance, Polymorphism and Abstraction.

Each question is organized in its own folder and contains PHP source files, a test program (index.php) and a README file where applicable.

Question 1: Encapsulation – Student Academic Record

Description

This program manages student academic records using encapsulation.

The StudentRecord class stores the student's ID, name and course scores. It uses private properties to protect data and public methods to control access.

Important Concepts

Private: Restricts direct access to a property from outside its class.

Public: Allows methods to be accessed from outside the class.

Readonly: Prevents the student ID from being changed after initialization.

Getters and setters: Provide controlled access to private properties.

How to Run

cd q1-encapsulation
php index.php

Output

The program demonstrates:

Creating a student record.

Adding valid course scores.

Rejecting invalid scores and duplicate courses.

Rejecting incorrectly formatted course codes.

Calculating the average score.

Displaying course grades.

Rejecting an empty student name.

Confirming that scores are private and the student ID is readonly.

Question 2: Inheritance – Campus Shop Products

Description

This program demonstrates inheritance using a campus shop product system.

The parent class is Product, while the subclasses are FoodItem, ElectronicItem and SmartPhone.

Important Concepts

Inheritance: Allows subclasses to reuse properties and methods from a parent class.

Protected: Allows the parent class and its subclasses to access a property.

Private: Restricts direct access to a property within its declaring class.

Final: Prevents a method from being overridden.

Parent constructor: Uses parent::__construct() to call the parent class constructor.

The SmartPhone class can access $this->name because it is protected. It cannot directly access $this->sku because it is private. It must use getSku() instead.

The getSku() method cannot be overridden because it is declared final in Product.

The assignment requires getSummary() to be final in Product, while also requesting different summaries from subclasses. To handle this conflict, the program uses a protected getAdditionalDetails() method. The final getSummary() method calls this method to obtain subclass-specific details.

How to Run

cd q2-inheritance
php index.php

Output

CAMPUS SHOP PRODUCTS

Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry Date: 2025-06-15
Chocolate Biscuits (FD-002) - GHS 25.00 | Expiry Date: 2027-06-15
Laptop (EL-001) - GHS 4,500.00 | Warranty: 24 months
Samsung Galaxy (SP-001) - GHS 6,000.00 | Warranty: 12 months | Storage: 256GB

FOOD EXPIRY CHECK

Jasmine Rice expired: Yes
Chocolate Biscuits expired: No

SMARTPHONE DISCOUNT

After 10% discount:
Samsung Galaxy (SP-001) - GHS 5,400.00 | Warranty: 12 months | Storage: 256GB

INHERITANCE CHECK

Is SmartPhone an instance of Product? bool(true)
Is SmartPhone an instance of ElectronicItem? bool(true)
SmartPhone's direct parent class: ElectronicItem

Question 3: Polymorphism – Checkout Payment Methods

Description

This program demonstrates polymorphism using an online checkout system.

The payment methods include Mobile Money, Card Payment, Cash Payment and Bank Transfer.

All four classes implement the PaymentMethod interface.

Important Concepts

Interface: Defines methods that implementing classes must provide.

Polymorphism: Allows different objects to be handled through the same interface.

Implementation: Each payment class provides its own getName() and getFee() methods.

The checkout() function accepts any object implementing PaymentMethod. It does not need to check the specific class of the object.

Payment Fees

Mobile Money: 1%.

Card Payment: 2.5%.

Cash Payment: No fee.

Bank Transfer: GHS 3.50.

How to Run

cd q3-polymorphism
php index.php

Output

ONLINE CHECKOUT SYSTEM

Payment Method: MTN Mobile Money (0241234567)
Amount: GHS 200.00
Fee: GHS 2.00
Total: GHS 202.00

Payment Method: Card ending in 3456
Amount: GHS 200.00
Fee: GHS 5.00
Total: GHS 205.00

Payment Method: Cash Payment
Amount: GHS 200.00
Fee: GHS 0.00
Total: GHS 200.00

Payment Method: Bank Transfer (GCB Bank)
Amount: GHS 200.00
Fee: GHS 3.50
Total: GHS 203.50

TOTAL OF ALL PAYMENT FEES: GHS 10.50

INVALID MOBILE MONEY TEST
Payment rejected: Phone number must be 10 digits and start with 0.

Supporting a New Payment Method

To support a new payment method such as a Gift Voucher, I would create a GiftVoucher class that implements the PaymentMethod interface and provides its own getName() and getFee() methods.

I would not need to modify the existing checkout() function because it already accepts any object implementing the interface.

Question 4: Abstraction – Report Exporters

Description

This program exports student laboratory scores into CSV and Markdown formats.

It uses an interface, a trait and an abstract class to organize the exporting process.

Important Concepts

Interface: Defines the required methods that implementing classes must provide.

Abstract class: Provides shared properties and methods while requiring subclasses to implement specific formatting methods.

Trait: Provides reusable methods that can be included in different classes.

The ReportExporter abstract class implements Exportable and uses the Timestampable trait.

Why export() Is Final

The export() method is final because the main exporting process should remain the same for every exporter. It ensures that the header, rows and footer are processed in the correct order.

The formatHeader() and formatRow() methods are abstract because different exporters need different formatting.

CSV uses comma-separated values, while Markdown uses a table format.

How to Run

cd q4-abstraction
php index.php

Output

CSV REPORT

Student ID,Name,Score
22475512,Jonathan,85
22475513,Michael,78
22475514,Daniel,92

Total records: 3
Generated on [date]

MARKDOWN REPORT

# DCIT201 Lab Scores

| Student ID | Name | Score |
| --- | --- | --- |
| 22475512 | Jonathan | 85 |
| 22475513 | Michael | 78 |
| 22475514 | Daniel | 92 |

Total records: 3
Generated on [date]

SAVING REPORTS

CSV saved to: output/lab-scores.csv
Markdown saved to: output/lab-scores.md

ABSTRACT CLASS TEST

Cannot instantiate ReportExporter.

The program also saves the reports inside the output folder as:

lab-scores.csv

lab-scores.md

Project Folder Structure

dcit201-assignment2-php-22475512/
│
├── README.md
│
├── q1-encapsulation/
├── q2-inheritance/
├── q3-polymorphism/
└── q4-abstraction/
    └── output/
        ├── lab-scores.csv
        └── lab-scores.md

Technologies Used

PHP 8.1 or later

Visual Studio Code

Git and GitHub

AI Usage Declaration

AI tools were used during this assignment to explain PHP OOP concepts, assist with code development, identify programming errors and improve understanding of the assignment requirements.

All code was reviewed and tested as part of the assignment work and to get a better READM.md

https://github.com/Pro1pane/dcit201-assignment-php-22475512.git