# DCIT 201 Assignment 2: OOP in PHP

- Name: Agumbillah Ted Sacksera
- Student ID: 22472520
- Repository: https://github.com/sacksera-star/dcit201-assignment2-php-22472520

Requires PHP 8.1 or later.

## Question 1: Encapsulation

Run:

```
cd q1-encapsulation
php index.php
```

Output:

```
Student: Ama Mensah (12345678)
Average with no scores: 0
DCIT 201, 85: added
MATH 223, 72: added
PHYS 143, 44: added
UGRC 210, 101 (above 100): rejected
UGRC 210, -1 (below 0): rejected
DCIT 201 again (duplicate): rejected
dcit201 (bad format): rejected
Course count: 3
Score for DCIT 201: 85
Average: 67
Grade for DCIT 201: A
Grade for MATH 223: B
Grade for PHYS 143: F
Grade for STAT 111: N/A
Bad ID: Student ID must be exactly 8 digits.
Empty name: Name cannot be empty.
Outside access: Cannot access private property StudentRecord::$scores
Changing ID: Cannot modify readonly property StudentRecord::$studentId
```

### Explanation

`private` controls **who** can access a property: only code inside the class. It can still be changed by that code. `readonly` controls **how often** it can be written: once, then never again, even inside the class.

`$studentId` is public so other code can read it, and readonly so nobody can change it. `$scores` is private because outside code must not edit it directly (every score has to pass the checks in `addScore()`). It is not readonly because scores are added over time.

## Question 2: Inheritance

Run:

```
cd q2-inheritance
php index.php
```

Output:

```
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00, expires 2026-01-15
Electric Kettle (EL-001) - GHS 150.00, 12-month warranty
Galaxy A15 (PH-001) - GHS 1,800.00, 24-month warranty, 128GB storage
FD-001 is not expired
FD-002 is expired
After 10% off: Galaxy A15 (PH-001) - GHS 1,620.00, 24-month warranty, 128GB storage
Phone is a Product: yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### Explanation

`$name` is `protected`, so `Product` and all its subclasses can use it, including `SmartPhone`. `$sku` is `private`, so only code written in `Product` can use it. Subclasses read it through `getSku()`.

When I override `getSku()` in `FoodItem`, PHP stops with:

```
PHP Fatal error:  Cannot override final method Product::getSku() in q2-inheritance/FoodItem.php on line 14
```

`final` forbids subclasses from replacing the method. PHP detects this while loading the class, so the script cannot run and `try/catch` cannot handle it.

## Question 3: Polymorphism

Run:

```
cd q3-polymorphism
php index.php
```

Output:

```
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1111 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Rejected: Phone number must be 10 digits starting with 0.
```

### Explanation

`checkout()` only knows it has a `PaymentMethod`. When it calls `getName()` and `getFee()`, PHP runs the version belonging to the actual object's class, so the results differ.

To add a gift voucher, I would write a new `GiftVoucher` class that implements `PaymentMethod` and create an object of it. I would not change `checkout()`, the interface or the other payment classes.

## Question 4: Abstraction

Run:

```
cd q4-abstraction
php index.php
```

Output:

```
Student ID,Name,Score
10000001,Ama Mensah,85
10000002,Kofi Boateng,72
10000003,Esi Owusu,64
Records: 3. Generated on 2026-12-26

Saved to output/lab_scores.csv

# Lab Scores

| Student ID | Name | Score |
| --- | --- | --- |
| 10000001 | Ama Mensah | 85 |
| 10000002 | Kofi Boateng | 72 |
| 10000003 | Esi Owusu | 64 |

Records: 3. Generated on 2026-12-26

Saved to output/lab_scores.md

Cannot instantiate abstract class ReportExporter
```

### Explanation

`export()` is final so every report follows the same steps: header, rows, footer. `formatHeader()` and `formatRow()` are abstract because each format must supply its own version.

The interface says what an exporter can do, and `saveReport()` depends only on that. The abstract class holds the shared data and steps, and cannot be instantiated. The trait is a reusable piece of code (`stamp()`) that any class can use without inheriting from another class.

## AI use statement

I used Claude (an AI tool by Anthropic). I gave it the assignment sheet and it wrote the code, the test programs and the explanations in this README, and ran the tests to produce the output shown.
