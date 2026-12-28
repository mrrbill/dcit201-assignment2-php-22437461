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

```

### Question 2 output

```text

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

