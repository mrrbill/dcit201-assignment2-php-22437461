# DCIT 201 Assignment 2 (PHP)

## Student details

- Full name: Enoch Bill Berko
- Student ID: 22437461

## Repository link

https://github.com/mrrbill/dcit201-assignment2-php-22437461

## How to run

### Question 1
```text
cd q1-encapsulation
php index.php
```

### Question 2
```text
cd q2-inheritance
php index.php
```

### Question 3
```text
cd q3-polymorphism
php index.php
```

### Question 4
```text
cd q4-abstraction
php index.php
```



## Output

### Question 1 output

```text
====================================
       STUDENT ACADEMIC RECORD
====================================

Student Name: Ama Mensah
Student ID: 12345678

===== ADDING VALID SCORES =====
bool(true)
bool(true)
bool(true)
bool(true)

===== TESTING INVALID SCORE =====
bool(false)

===== TESTING DUPLICATE COURSE =====
bool(false)

===== TESTING INVALID COURSE CODE =====
bool(false)

===== COURSE INFORMATION =====
DCIT 201 Score: 85
DCIT 203 Score: 72
Total Courses: 4
Average Score: 78.75

===== COURSE GRADES =====
DCIT 201 Grade: A
DCIT 203 Grade: B
MATH 201 Grade: C+
STAT 111 Grade: A
DCIT 207 Grade: N/A

===== TESTING EMPTY NAME =====
Error: Name cannot be empty.

===== TESTING PRIVATE SCORES =====
Error: Cannot access private scores from outside the class.

===== TESTING READONLY STUDENT ID =====
Error: Cannot modify readonly student ID.

====================================
          TESTING COMPLETED
====================================
```

### Question 2 output

```text
======== CAMPUS SHOP PRODUCTS ==========

===== PRODUCT SUMMARIES =====
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry Date: 2026-10-15
Peak Milk (FD-002) - GHS 25.00 | Expiry Date: 2027-12-30
HP Laptop (EL-001) - GHS 4,500.00 | Warranty: 24 months
Samsung Galaxy (SP-001) - GHS 3,000.00 | Warranty: 12 months | Storage: 256GB

===== FOOD EXPIRY CHECK =====
Jasmine Rice Expired: Yes
Peak Milk Expired: No

===== SMARTPHONE DISCOUNT =====
Before Discount: Samsung Galaxy (SP-001) - GHS 3,000.00 | Warranty: 12 months | Storage: 256GB
After 10% Discount: Samsung Galaxy (SP-001) - GHS 2,700.00 | Warranty: 12 months | Storage: 256GB

===== INHERITANCE CHECK =====
Is SmartPhone a Product? bool(true)
SmartPhone Parent Class: ElectronicItem

===== FINAL METHOD CHECK =====
Phone SKU: SP-001
PS C:\Users\dell\dcit201-assignment2-php-22437461> 
```

### Question 3 output

```text
PS C:\Users\dell\dcit201-assignment2-php-22437461> cd q3-polymorphism
>> php index.php
====================================
       CAMPUS ONLINE CHECKOUT
====================================

Payment Method: MTN Mobile Money (0241234567)
Amount: GHS 200.00
Fee: GHS 2.00
Total: GHS 202.00
------------------------------------
Payment Method: Card Payment (****3456)
Amount: GHS 200.00
Fee: GHS 5.00
Total: GHS 205.00
------------------------------------
Payment Method: Cash Payment
Amount: GHS 200.00
Fee: GHS 0.00
Total: GHS 200.00
------------------------------------
Payment Method: Bank Transfer (GCB Bank)
Amount: GHS 200.00
Fee: GHS 3.50
Total: GHS 203.50
------------------------------------

===== TOTAL FEES =====
Total Fees: GHS 10.50

===== INVALID MOBILE MONEY TEST =====
Error: Phone number must contain exactly 10 digits and start with 0.
PS C:\Users\dell\dcit201-assignment2-php-22437461\q3-polymorphism> 
```

### Question 4 output

```text
PS C:\Users\dell\dcit201-assignment2-php-22437461> cd q4-abstraction
>> php index.php
========== CSV REPORT ==========

Name,Course,Score
Ama Mensah,DCIT 201,85
Kofi Asante,DCIT 203,72
Abena Owusu,MATH 201,68
Number of records: 3
Generated on 2026-12-28

========== MARKDOWN REPORT ==========

# Student Academic Report

| Name | Course | Score |
| --- | --- | --- |
| Ama Mensah | DCIT 201 | 85 |
| Kofi Asante | DCIT 203 | 72 |
| Abena Owusu | MATH 201 | 68 |
Number of records: 3
Generated on 2026-12-28

========== SAVING REPORTS ==========
CSV saved to: output/student_report.csv
Markdown saved to: output/student_report.md

========== ABSTRACT CLASS TEST ==========
Error: Cannot instantiate abstract class ReportExporter
PS C:\Users\dell\dcit201-assignment2-php-22437461\q4-abstraction> 
```

## README answers

### Question 1 answers

**Difference between private and readonly**

`private` controls who can access a property. It means the property can only be accessed directly inside its class. `readonly` controls whether a property can be changed. Once initialized, it cannot be modified.

**Why `$studentId` is public and readonly**

Other code needs to read the student's ID, but it must not be changed after the record has been created.

**Why `$scores` is private**

If `$scores` were public, someone could add invalid scores or modify existing scores directly, which would skip the validation checks in `addScore()`.

### Question 2 answers
Why SmartPhone Can Access $this->name but Not $this->sku

The $name property is protected, so it can be accessed by the parent class and its child classes, including SmartPhone.

However, $sku is private, meaning it can only be accessed directly inside the Product class. SmartPhone must use the public getSku() method to retrieve it.

```text
Fatal error: Cannot override final method Product::getSku() in C:\Users\dell\dcit201-assignment2-php-22437461\q2-inheritance\FoodItem.php on line 43
```
Why SmartPhone Can Access $this->name but Not $this->sku

The $name property is protected, so it can be accessed by the parent class and its child classes, including SmartPhone.

However, $sku is private, meaning it can only be accessed directly inside the Product class. SmartPhone must use the public getSku() method to retrieve it.

Final Method Demonstration

The getSku() method is declared final in the Product class. This prevents child classes from overriding it.

If we try to override it in FoodItem, PHP produces an error similar to:

Cannot override final method Product::getSku()

This happens because a final method cannot be redefined in a child class.

### Question 3 answers
How checkout() demonstrates polymorphism

The checkout() function accepts any object that implements the PaymentMethod interface. Although the function's code remains the same, each payment object provides its own implementation of getName() and getFee().

This allows the same function to produce different results depending on the payment object passed to it.

Supporting a New Payment Method

To support a new payment method, such as a Gift Voucher, I would create a new class that implements the PaymentMethod interface and defines its own getName() and getFee() methods.

I would not need to change the existing checkout() function because it already accepts any object that implements the interface.

### Question 4 answers
### 1. Why is export() final while formatHeader() and formatRow() are abstract?

The `export()` method is final because every report exporter should follow the same export process. This prevents child classes from changing the main process. However, `formatHeader()` and `formatRow()` are abstract because different exporters need different formatting methods. For example, CSV uses commas, while Markdown uses table formatting.

### 2. Difference between an Interface, Abstract Class and Trait

An **interface** defines methods that implementing classes must provide. It specifies what a class must do.

An **abstract class** provides a common structure and can contain properties, implemented methods and abstract methods. It cannot be instantiated directly.

A **trait** allows methods to be reused in different classes without requiring inheritance. In this assignment, the `Timestampable` trait provides the reusable `stamp()` method.

## AI use statement
### AI Usage Statement

I used ChatGPT as a learning and support tool while completing this assignment. It helped me understand PHP concepts such as encapsulation, inheritance, polymorphism and abstraction, as well as review code structure and identify errors. I reviewed, tested and worked through the implementation to improve my understanding of the concepts. The final submission reflects my understanding of the solutions.
