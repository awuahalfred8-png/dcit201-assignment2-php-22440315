# DCIT 201 Assignment 2: OOP Principles in PHP

- **Name:** Alfred Kwame Awuah
- **Student ID:** 22440315
- **Repository:** https://github.com/awuahalfred8-png/dcit201-assignment2-php-22440315

## How to run
Requires PHP 8.1 or later. Go into a question folder, then run `php index.php`.

    cd q1-encapsulation && php index.php
    cd q2-inheritance && php index.php
    cd q3-polymorphism && php index.php
    cd q4-abstraction && php index.php

## q1-encapsulation

### Output

```text
Record: 12345678, Ama Mensah
Average with no scores: 0
Add DCIT 201 (85): added
Add DCIT 203 (72.5): added
Add MATH 223 (44): added
Add DCIT 205 (105): rejected
Add DCIT 207 (-1): rejected
Add DCIT 201 (60): rejected
Add dcit201 (70): rejected
Courses: 3
DCIT 201 score: 85
Average: 67.17
DCIT 201 grade: A
DCIT 203 grade: B
MATH 223 grade: F
STAT 111 grade: N/A
Empty name: Name cannot be empty.
Bad ID: Student ID must be exactly 8 digits.
Outside access: Cannot access private property StudentRecord::$scores
Change ID: Cannot modify readonly property StudentRecord::$studentId
```

### Answer

`private` controls **where** a property can be reached: only inside its own class. `readonly` controls **how often** it can be written: once, then never again. `$studentId` is public so other code can read it, and readonly so nobody can change it. `$scores` is private because it must change over time, but only through `addScore()`, which checks each score.

## q2-inheritance

### Output

```text
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00, expires 2026-11-15
LED TV 43in (EL-001) - GHS 2800.00, 24 months warranty
Galaxy A15 (PH-001) - GHS 2000.00, 12 months warranty, 128GB storage
FD-001 expired on 2026-12-27? No
FD-002 expired on 2026-12-27? Yes
After 10% off: Galaxy A15 (PH-001) - GHS 1800.00, 12 months warranty, 128GB storage
Discount must be from 0 to 100.
SmartPhone instanceof Product: true
SmartPhone
ElectronicItem
Product
```

### Answer

`$name` is `protected`, so subclasses such as `SmartPhone` can use it. `$sku` is `private` to `Product`, so `SmartPhone` must call `getSku()` to read it.

Overriding `getSku()` in `FoodItem` gave:

```text
PHP Fatal error:  Cannot override final method Product::getSku() in q2-inheritance/classes.php on line 33
```

The method is declared `final` in `Product`, so no subclass may replace it. PHP stops before the program runs.

## q3-polymorphism

### Output

```text
Amount: GHS 200.00 | MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Card ending 1111 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Rejected: Phone number must be 10 digits starting with 0.
```

### Answer

`checkout()` calls `getName()` and `getFee()` on whatever object it receives, and PHP runs the version belonging to that object's class. To support a gift voucher, I would add a `GiftVoucher` class that implements `PaymentMethod`, then create an object of it. `checkout()`, the interface and the other classes would not change.

## q4-abstraction

### Output

```text
ID,Name,Score
11111111,Ama Mensah,88
22222222,Kofi Boateng,74
33333333,Esi Owusu,66
Records: 3. Generated on 2026-12-27
Saved: output/lab-scores.csv

# Lab Scores

| ID | Name | Score |
| --- | --- | --- |
| 11111111 | Ama Mensah | 88 |
| 22222222 | Kofi Boateng | 74 |
| 33333333 | Esi Owusu | 66 |

Records: 3. Generated on 2026-12-27
Saved: output/lab-scores.md

Cannot instantiate abstract class ReportExporter
```

### Answer

`export()` is `final` so every exporter follows the same steps: header, rows, footer. `formatHeader()` and `formatRow()` are abstract because each format must supply its own version. The interface states what any exporter can do, so `saveReport()` depends only on that. The abstract class holds the shared properties and steps. The trait supplies reusable timestamp code that any class could use, without being its parent.
