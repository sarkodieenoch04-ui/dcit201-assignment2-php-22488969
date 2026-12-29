# DCIT 201 – Assignment 2: PHP Object-Oriented Programming

## Student Information

- Name: Sarkodie Enoch Ofori
- Student ID: 22488969
- Course: DCIT 201
- Assignment: Assignment 2 – PHP

## GitHub Repository

https://github.com/sarkodieenoch04-ui/dcit201-assignment2-php-22488969

## Project Description

This project demonstrates four Object-Oriented Programming principles using PHP:

1. Encapsulation
2. Inheritance
3. Polymorphism
4. Abstraction

Each question is stored in its own folder and contains PHP files and a test program.

## Project Structure

```text
DCIT-201-ASSIGNMENT2-PHP-22488969/
├── q1-encapsulation/
│   ├── StudentRecord.php
│   └── index.php
├── q2-inheritance/
│   ├── Product.php
│   ├── FoodItem.php
│   ├── ElectronicItem.php
│   ├── SmartPhone.php
│   └── index.php
├── q3-polymorphism/
│   ├── PaymentMethod.php
│   ├── Network.php
│   ├── MobileMoney.php
│   ├── CardPayment.php
│   ├── CashPayment.php
│   ├── BankTransfer.php
│   └── index.php
└── q4-abstraction/
    ├── Exportable.php
    ├── Timestampable.php
    ├── ReportExporter.php
    ├── CsvExporter.php
    ├── MarkdownExporter.php
    ├── index.php
    └── output/
        ├── student-scores.csv
        └── student-scores.md
```

## How to Run the Programs

PHP must be installed to run the programs.

Open PowerShell in the main project folder.

### Question 1 – Encapsulation

```powershell
cd q1-encapsulation
& "C:\php\php.exe" index.php
```

### Question 2 – Inheritance

```powershell
cd ..
cd q2-inheritance
& "C:\php\php.exe" index.php
```

### Question 3 – Polymorphism

```powershell
cd ..
cd q3-polymorphism
& "C:\php\php.exe" index.php
```

### Question 4 – Abstraction

```powershell
cd ..
cd q4-abstraction
& "C:\php\php.exe" index.php
```

## Question 1: Encapsulation

The StudentRecord class stores student information and scores. It uses private properties to protect data and public methods to access and manage the records.

The program tests valid scores, invalid scores, duplicate courses, grades, private properties and readonly properties.

## Question 2: Inheritance

The Product class serves as the parent class. FoodItem and ElectronicItem inherit from it, while SmartPhone inherits from ElectronicItem.

The program demonstrates code reuse, inheritance, method overriding and product information.

## Question 3: Polymorphism

The program uses a PaymentMethod interface implemented by MobileMoney, CardPayment, CashPayment and BankTransfer.

A common checkout function processes the different payment methods using the same interface.

## Question 4: Abstraction

The ReportExporter abstract class provides the common structure for exporting reports.

CsvExporter and MarkdownExporter implement different report formats. The program displays and saves student reports in CSV and Markdown formats.

## AI Usage Declaration

I used ChatGPT to help me understand PHP concepts, explain errors, troubleshoot problems and test my programs. I also received code suggestions and explanations during development.