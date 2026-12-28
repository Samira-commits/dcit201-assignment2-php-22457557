
# DCIT 201 Assignment 2 — Object-Oriented Programming in PHP

**Student Name:** ADAMS SAMIRA

**Student ID:** 22457557

**Course:** DCIT 201

**Repository:** https://github.com/Samira-commits/dcit201-assignment2-php-22457557

## Project Overview

This assignment demonstrates the four major principles of Object-Oriented Programming (OOP) using PHP:

1. Encapsulation
2. Inheritance
3. Polymorphism
4. Abstraction

Each question is implemented in a separate folder and includes an independent testing program.

## Requirements

- PHP 8.4 or a compatible version
- Command-line interface (CLI)

## Project Structure

```text
dcit201-assignment2-php-22457557/
│
├── q1-encapsulation/
│   ├── StudentRecord.php
│   └── index.php
│
├── q2-inheritance/
│   ├── Product.php
│   ├── FoodItem.php
│   ├── ElectronicItem.php
│   ├── SmartPhone.php
│   ├── FinalMethodTest.php
│   └── index.php
│
├── q3-polymorphism/
│   ├── Network.php
│   ├── PaymentMethod.php
│   ├── MobileMoney.php
│   ├── CardPayment.php
│   ├── CashPayment.php
│   ├── BankTransfer.php
│   └── index.php
│
├── q4-abstraction/
│   ├── Exportable.php
│   ├── Timestampable.php
│   ├── ReportExporter.php
│   ├── CsvExporter.php
│   ├── MarkdownExporter.php
│   ├── index.php
│   └── output/
│       ├── student_report.csv
│       └── student_report.md
│
└── README.md
```

## How to Run the Programs

Open the terminal in the main project directory and execute the following commands separately.

### Question 1 — Encapsulation

```bash
php q1-encapsulation/index.php
```

### Question 2 — Inheritance

```bash
php q2-inheritance/index.php
```

To demonstrate that a final method cannot be overridden:

```bash
cd q2-inheritance
php FinalMethodTest.php
cd ..
```

The final-method test intentionally produces a fatal error because PHP prevents a child class from overriding a final method.

### Question 3 — Polymorphism

```bash
php q3-polymorphism/index.php
```

### Question 4 — Abstraction

```bash
php q4-abstraction/index.php
```

This program generates and saves CSV and Markdown reports in the `output` directory.

---

# Question Implementations and Outputs

## Question 1: Encapsulation

### Implementation

The `StudentRecord` class demonstrates encapsulation by controlling access to student information and academic scores.

- The `$scores` property is private to prevent direct modification.
- The `$name` property is private and can only be updated through `setName()`.
- The `$studentId` property is public readonly, allowing it to be accessed but not modified after initialization.
- Validation is performed when adding scores to prevent invalid course codes, scores outside the 0–100 range, and duplicate courses.

### Program Output

```text
===== STUDENT ACADEMIC RECORD =====

Student ID: 22457557
Student Name: Adams Samira

===== ADDING SCORES =====
bool(true)
bool(true)
bool(true)

===== INVALID SCORE TEST =====
bool(false)

===== DUPLICATE COURSE TEST =====
bool(false)

===== INVALID COURSE CODE TEST =====
bool(false)

===== ACADEMIC SUMMARY =====
DCIT 201 score: 85
Number of courses: 3
Average score: 77

===== COURSE GRADES =====
DCIT 201: A
DCIT 202: B+
MATH 223: C+
DCIT 204: N/A

===== EMPTY NAME TEST =====
Rejected: Name cannot be empty.

===== PRIVATE SCORES TEST =====
Access denied: Cannot access private property StudentRecord::$scores

===== READONLY STUDENT ID TEST =====
Modification denied: Cannot modify readonly property StudentRecord::$studentId

===== TESTING COMPLETE =====
```

## Question 2: Inheritance

### Implementation

The `Product` class serves as the parent class. `FoodItem` and `ElectronicItem` inherit from it, while `SmartPhone` inherits from `ElectronicItem`.

The protected `$name` and `$price` properties are accessible within child classes. However, the private `$sku` property is only accessible inside the `Product` class. Child classes retrieve the SKU through the public `getSku()` method.

The `getSku()`, `getPrice()`, and `getSummary()` methods are declared final to prevent overriding.

The `getAdditionalSummary()` protected method allows child classes to add their own details to the summary while keeping `getSummary()` final.

### Why can SmartPhone access `$this->name` but not `$this->sku`?

`$name` is protected, so it can be accessed by the parent class and its child classes. `$sku` is private, so it can only be accessed directly within the `Product` class. The smartphone can retrieve the SKU using the public `getSku()` method.

### Final Method Test

The `FinalMethodTest.php` program attempts to override the final `getSku()` method.

Expected error:

```text
PHP Fatal error: Cannot override final method Product::getSku()
```

This demonstrates that final methods cannot be overridden by child classes.

### Program Output

```text
===== QUESTION 2: INHERITANCE =====

===== FOOD ITEMS =====
Product: Milk, Price: GHS 25.00, Expiry Date: 2026-12-20
Is Milk expired? Yes

Product: Biscuits, Price: GHS 15.00, Expiry Date: 2027-06-30
Is Biscuits expired? No

===== ELECTRONIC ITEM =====
Product: Laptop, Price: GHS 6,500.00, Warranty: 24 months

===== SMARTPHONE =====
Product: Samsung Galaxy, Price: GHS 8,500.00, Warranty: 12 months, Storage: 256 GB
SKU: SP001
Price before discount: GHS 8,500.00

===== APPLYING DISCOUNT =====
Price after 10% discount: GHS 7,650.00
Product: Samsung Galaxy, Price: GHS 7,650.00, Warranty: 12 months, Storage: 256 GB

===== INSTANCEOF TESTS =====
Is phone a SmartPhone? Yes
Is phone an ElectronicItem? Yes
Is phone a Product? Yes
Parent class of SmartPhone: ElectronicItem

===== SKU ACCESS TEST =====
Phone SKU through getSku(): SP001

===== TESTING COMPLETE =====
```

## Question 3: Polymorphism

### Implementation

Polymorphism is demonstrated through the `PaymentMethod` interface, which defines two methods:

- `getName()`
- `getFee()`

The `MobileMoney`, `CardPayment`, `CashPayment`, and `BankTransfer` classes implement the same interface but provide different fee calculations.

The `checkout()` function accepts any object implementing `PaymentMethod`. It does not need to know the specific payment class being used.

### How can a new payment method be added without modifying checkout()?

A new payment class, such as `GiftVoucher`, can be created by implementing the `PaymentMethod` interface and defining its `getName()` and `getFee()` methods. The new object can then be added to the `$payments` array. The existing `checkout()` function does not need to change because it already accepts any implementation of the interface.

### Program Output

```text
===== QUESTION 3: POLYMORPHISM =====

Payment Method: MTN Mobile Money (0241234567)
Amount: GHS 200.00
Fee: GHS 2.00
Total: GHS 202.00

Payment Method: Card ending in 5678
Amount: GHS 200.00
Fee: GHS 5.00
Total: GHS 205.00

Payment Method: Cash
Amount: GHS 200.00
Fee: GHS 0.00
Total: GHS 200.00

Payment Method: Bank Transfer (Ghana Commercial Bank)
Amount: GHS 200.00
Fee: GHS 3.50
Total: GHS 203.50

===== PAYMENT SUMMARY =====
Total fees for all payment methods: GHS 10.50

===== INVALID MOBILE MONEY TEST =====
Rejected: Phone number must contain 10 digits and start with 0.

===== TESTING COMPLETE =====
```

## Question 4: Abstraction

### Implementation

Abstraction is demonstrated using an interface, an abstract class, and a trait.

- **Exportable interface:** Defines the contract that exporting classes must follow through the `export()` and `getFileExtension()` methods.
- **ReportExporter abstract class:** Provides shared properties, a constructor, the timestamp functionality, and a common export process. It also declares abstract formatting methods that child classes must implement.
- **Timestampable trait:** Provides reusable date-stamping functionality through the `stamp()` method.
- **CsvExporter:** Implements CSV formatting.
- **MarkdownExporter:** Implements Markdown formatting.

The `export()` method is final to ensure that all exporters follow the same export process while allowing their formatting to differ.

### Difference Between an Interface, Abstract Class, and Trait

An interface defines methods that implementing classes must provide. An abstract class can contain shared properties, constructors, implemented methods, and abstract methods. A trait provides reusable methods that can be included in different classes without requiring inheritance.

### Program Output

```text
===== QUESTION 4: ABSTRACTION =====

===== CSV EXPORT =====
Student Report
Student ID,Name,Programme
22457557,Adams Samira,Computer Science
22457558,Student Two,Information Technology
22457559,Student Three,Computer Science
Total Records: 3
Generated on 2026-12-28

===== MARKDOWN EXPORT =====
# Student Report

| Student ID | Name | Programme |
| --- | --- | --- |
| 22457557 | Adams Samira | Computer Science |
| 22457558 | Student Two | Information Technology |
| 22457559 | Student Three | Computer Science |

**Total Records:** 3

Generated on 2026-12-28

===== SAVING REPORTS =====
CSV report saved to: /workspaces/dcit201-assignment2-php-22457557/q4-abstraction/output/student_report.csv
Markdown report saved to: /workspaces/dcit201-assignment2-php-22457557/q4-abstraction/output/student_report.md

===== ABSTRACT CLASS TEST =====
Instantiation rejected: Cannot instantiate abstract class ReportExporter

===== TESTING COMPLETE =====
```

---

## AI Use Statement

ChatGPT was used as an AI assistance tool during the development of this assignment. It assisted with understanding object-oriented programming concepts, planning the program structure, reviewing code, identifying errors, and explaining debugging results. The code was tested in the PHP command-line environment, and I(Adams Samira) reviewed and worked through the implementation.

---

**End of Assignment 2**
