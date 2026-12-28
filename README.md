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


### Question 3


### Question 4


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

```

### Question 4 output

```text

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


### Question 4 answers


## AI use statement

