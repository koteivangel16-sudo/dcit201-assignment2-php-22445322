# dcit201-assignment2-php-22445322# DCIT 201 – Assignment 2: Object-Oriented Programming in PHP

## Student Information

-Student Name:Kotei Vangel Nikoi
- Student ID: 22445322
- Course: DCIT 201 – Programming I
- Programming Language: PHP
- GitHub Repository:[View my GitHub Repository](https://github.com/koteivangel16-sudo/dcit201-assignment2-php-22445322)

---

## Project Description

This assignment demonstrates the four major principles of Object-Oriented Programming (OOP) using PHP:

1. Encapsulation
2. Inheritance
3. Polymorphism
4. Abstraction

Each question is implemented in its own folder.

## Project Structure

```text
dcit201-assignment2-php-22445322/
│
├── q1-encapsulation/
│   └── index.php
│
├── q2-inheritance/
│   ├── index.php
│   └── final-test.php
│
├── q3-polymorphism/
│   └── index.php
│
├── q4-abstraction/
│   ├── index.php
│   └── output/
│       ├── student-report.csv
│       └── student-report.md
│
└── README.md
```

## Requirements

- PHP 8.1 or later
- Visual Studio Code or another PHP-compatible editor
- Terminal or command prompt

## How to Run the Programs

Open the terminal in the main project folder.

### Question 1 – Encapsulation

```bash
cd q1-encapsulation
php index.php
```

**Expected output:** Student information, course scores, average score, grade and validation tests.

### Question 2 – Inheritance

```bash
cd q2-inheritance
php index.php
```

**Expected output:** Product information, food expiry information, electronic warranty information, smartphone details and discount calculation.

To test the final method restriction:

```bash
php final-test.php
```

**Expected result:** PHP prevents a subclass from overriding the final `getSku()` method.

### Question 3 – Polymorphism

```bash
cd q3-polymorphism
php index.php
```

**Expected output:** Different payment methods calculate their own transaction fees through the shared PaymentMethod interface.

Payment methods include:
- Mobile Money
- Card Payment
- Cash Payment
- Bank Transfer

### Question 4 – Abstraction

```bash
cd q4-abstraction
php index.php
```

**Expected output:** The program generates CSV and Markdown reports and demonstrates that an abstract class cannot be instantiated directly.

Generated files are saved in the `output` folder.

---

## Explanation of OOP Principles

### 1. Encapsulation

Encapsulation protects the internal data of a class by restricting direct access to its properties.

In Question 1, the StudentRecord class uses private properties for the student's name and scores. Public methods control how the data is accessed and modified.

### 2. Inheritance

Inheritance allows a child class to reuse properties and methods from a parent class.

In Question 2, FoodItem and ElectronicItem inherit from Product. SmartPhone further extends ElectronicItem.

This reduces code duplication and allows specialized classes to extend existing functionality.

### 3. Polymorphism

Polymorphism allows different classes to respond differently to the same method call.

In Question 3, different payment classes implement the PaymentMethod interface. Each class calculates its transaction fee differently.

The checkout function accepts any PaymentMethod implementation without needing to identify its specific class.

### 4. Abstraction

Abstraction hides implementation details and exposes essential functionality.

In Question 4, the abstract ReportExporter class defines the structure of report generation. CsvExporter and MarkdownExporter provide their own formatting implementations.

The Exportable interface defines the required methods, while the Timestampable trait provides reusable timestamp functionality.

---

## Design Decisions

- In Question 2, `getSku()` and `getPrice()` are final methods. `getSummary()` remains overridable because the child classes are required to provide specialized summaries.
- In Question 3, the checkout function uses the PaymentMethod interface rather than checking individual payment classes.
- In Question 4, the main `export()` method is final to preserve the common export process, while formatting methods are abstract so that child classes can customize their output.

## AI Usage Statement

AI tools were used as learning and development support during this assignment. They assisted with understanding object-oriented programming concepts, code structure, debugging and testing.

The code was reviewed, implemented and tested as part of the assignment development process.

---

## Conclusion

This project demonstrates the practical application of the four major OOP principles in PHP. It shows how encapsulation, inheritance, polymorphism and abstraction help create reusable, organized and maintainable programs.