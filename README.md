# DCIT 201 Assignment 2: OOP in PHP

Name: Yajagee Nakoja Samuel

Student ID: 22483609

Repository: https://github.com/Yajagee-Nakoja-Samuel/dcit201-assignment2-php-22483609

## Question 1: Encapsulation

### How to run

```
cd q1-encapsulation
php index.php
```

### Output

```
Record: 22483609 - Ama Mensah
Average with no scores: 0
DCIT 201 = 85: added
MATH 223 = 67.5: added
UGRC 210 = 74: added
STAT 111 = 105: rejected
DCIT 201 again: rejected
dcit201 = 60: rejected
Courses: 3
DCIT 201 score: 85
Average: 75.5
Grade for DCIT 201: A
Grade for MATH 223: C+
Grade for UGRC 210: B
Grade for STAT 111: N/A
Caught: Name cannot be empty
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId
Caught: Student ID must be exactly 8 digits
```

### Answers

`private` controls who can use a property: only code inside the class. It can still be changed there.

`readonly` controls changing: the property is set once and can never be changed afterwards.

`$studentId` is public so other code can read it, and readonly so nobody can change it.
`$scores` is private because scores must only be added through `addScore()`, which checks them.
It cannot be readonly, because new scores are added over time.

## Question 2: Inheritance

### How to run

```
cd q2-inheritance
php index.php
```

### Output

```
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 18.00 | Expires: 2026-11-15
Electric Kettle (EL-001) - GHS 150.00 | Warranty: 12 months
Tecno Spark (PH-001) - GHS 1,500.00 | Warranty: 12 months | Storage: 128 GB
FD-001 expired? No
FD-002 expired? Yes
After 10% discount: Tecno Spark (PH-001) - GHS 1,350.00 | Warranty: 12 months | Storage: 128 GB
SmartPhone is a Product? Yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### Answers

`$name` is protected, so subclasses such as SmartPhone can use it. `$sku` is private,
so only the Product class can use it. Subclasses read it through `getSku()`.

Error after trying to override `getSku()` in FoodItem:

```
PHP Fatal error:  Cannot override final method Product::getSku() in FoodItem.php on line 25
```

`getSku()` is declared final in Product, so no subclass is allowed to override it.

## Question 3: Polymorphism

### How to run

```
cd q3-polymorphism
php index.php
```

### Output

```
Amount: GHS 200.00 | Method: Mobile Money (MTN) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Caught: Invalid mobile money number: 12345
```

### Answers

`checkout()` accepts any PaymentMethod and calls `getName()` and `getFee()`. Each class has its own
version of these methods, and PHP runs the one belonging to the object it was given.

To add a gift voucher, I would write a new class `GiftVoucher implements PaymentMethod` with
`getName()` and `getFee()`, and then create an object of it. `checkout()`, the interface and the
other payment classes would not need to change.

## Question 4: Abstraction

### How to run

```
cd q4-abstraction
php index.php
```

### Output

```
ID,Name,Score
22483601,Ama Mensah,85
22483602,Kojo Boateng,72
22483603,Efua Owusu,64
Records: 3. Generated on 2026-12-28

Saved: output/lab-scores.csv

# Lab Scores

| ID | Name | Score |
| --- | --- | --- |
| 22483601 | Ama Mensah | 85 |
| 22483602 | Kojo Boateng | 72 |
| 22483603 | Efua Owusu | 64 |

Records: 3. Generated on 2026-12-28

Saved: output/lab-scores.md

Caught: Cannot instantiate abstract class ReportExporter
```

### Answers

`export()` is final so every report follows the same steps: header, rows, footer. `formatHeader()`
and `formatRow()` are abstract because each format writes them differently, so each subclass must
provide them.

- The interface `Exportable` says what an exporter can do. `saveReport()` depends only on it.
- The abstract class `ReportExporter` holds the shared data and steps. It cannot be instantiated.
- The trait `Timestampable` is a reusable piece of code (`stamp()`) that any class can include.

## Use of AI

I used Claude (an AI tool by Anthropic).  It help me explain the codes so i can understand 
and also help me understand why i keep getting some errors. Moreover it help me
in the complexities involved in pushing my work into github by giving me commands that i usually run in the terminal.
