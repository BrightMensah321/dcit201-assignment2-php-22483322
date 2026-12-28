# DCIT 201 Assignment 2: Object-Oriented Programming in PHP

- **Name:** Asare Bright Asinor Mensah Jr.
- **Student ID:** 22483322
- **Repository:** https://github.com/BrightMensah321/dcit201-assignment2-php-22483322

The code needs PHP 8.2 or newer. Run each question's commands from the top folder of the repository.

## Question 1: Encapsulation

Run it:

```bash
cd q1-encapsulation
php index.php
```

Output:

```text
Student: Ama Mensah (12345678)
Average with no scores: 0

-- Valid scores --
DCIT 201 with score 82.5: added
MATH 223 with score 67: added
PHYS 241 with score 44: added

-- Scores that should be rejected --
DCIT 203 with score 120: rejected
DCIT 203 with score -5: rejected
DCIT 201 with score 90: rejected
dcit201 with score 70: rejected

-- Results --
Courses: 3
Average: 64.5
Score in MATH 223: 67
Grade in DCIT 201: A
Grade in MATH 223: C+
Grade in PHYS 241: F
Grade in DCIT 203: N/A

-- Protection checks --
Empty name: Name cannot be empty.
Bad ID: Student ID must be exactly 8 digits.
Reading scores: Cannot access private property StudentRecord::$scores
Changing ID: Cannot modify readonly property StudentRecord::$studentId
```

### Explanation

`private` controls who can use a property: only code inside the class can read or change it. `readonly` controls how often it can be set: once, from inside the class, and never again.

`$studentId` is public and readonly because other code needs to read the ID, but nobody should change it after the record is created. `$scores` is private because it does change, and every change must go through `addScore()`. If it were public, anyone could store a score of 500 and skip the checks. It cannot be readonly, because then `addScore()` could not add to it.

## Question 2: Inheritance

Run it:

```bash
cd q2-inheritance
php index.php
```

Output:

```text
-- Summaries --
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-08-30
Fresh Milk 1L (FD-002) - GHS 25.00, expires 2026-12-10
Electric Kettle (EL-001) - GHS 180.00, 12 months warranty
Galaxy A16 (EL-002) - GHS 2400.00, 24 months warranty, 128 GB storage

-- Expiry check on 2026-12-28 --
Rice: not expired
Milk: expired

-- 10% discount on the phone --
Galaxy A16 (EL-002) - GHS 2160.00, 24 months warranty, 128 GB storage
150% discount: Discount must be between 0 and 100.

-- Is a SmartPhone a Product? --
instanceof Product: yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### Explanation

`$name` is protected in `Product`, so `Product` and all its subclasses can use it, including `SmartPhone`. `$sku` is private, so only code written inside `Product` can use it. The phone still has a SKU, but `SmartPhone` has to get it through `getSku()`.

Adding a `getSku()` method to `FoodItem` makes PHP stop with this error:

```text
Fatal error: Cannot override final method Product::getSku() in FoodItem.php on line 34
```

`getSku()` is marked `final` in `Product`, which means no subclass may replace it. PHP finds this while loading the class, so none of the program runs. The method was removed again after the test.

## Question 3: Polymorphism

Run it:

```bash
cd q3-polymorphism
php index.php
```

Output:

```text
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 1111 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50

-- Invalid mobile money number --
Rejected: Phone number must be 10 digits starting with 0.
```

### Explanation

`checkout()` only knows that it has a `PaymentMethod`, so it can call `getName()` and `getFee()`. PHP runs the version that belongs to the actual object. A `CardPayment` works out 2.5%, while a `CashPayment` returns 0, so the result differs although `checkout()` stays the same.

To support a gift voucher, I would add a `GiftVoucher` class that implements `PaymentMethod`, and create one in `index.php`. I would not need to change `checkout()`, the interface or the other payment classes.

## Question 4: Abstraction

Run it:

```bash
cd q4-abstraction
php index.php
```

Output:

```text
-- CsvExporter --
Student ID,Name,Lab Score
10000001,Ama Mensah,85
10000002,Kofi Boateng,72
10000003,Esi Owusu,91
Records: 3 - Generated on 2026-12-28
Saved: output/lab-scores.csv

-- MarkdownExporter --
# DCIT 201 Lab Scores

| Student ID | Name | Lab Score |
| --- | --- | --- |
| 10000001 | Ama Mensah | 85 |
| 10000002 | Kofi Boateng | 72 |
| 10000003 | Esi Owusu | 91 |

Records: 3 - Generated on 2026-12-28
Saved: output/lab-scores.md

-- Creating a ReportExporter directly --
Error: Cannot instantiate abstract class ReportExporter
```

### Explanation

`export()` is final because the order of the steps (header, rows, footer) must be the same for every report. `formatHeader()` and `formatRow()` are abstract because `ReportExporter` cannot know how a particular format looks, so each subclass must write its own.

- **Interface (`Exportable`)** says what an exporter must be able to do. `saveReport()` depends only on this, so it accepts any exporter.
- **Abstract class (`ReportExporter`)** holds the shared data and steps, and leaves the formatting to its subclasses.
- **Trait (`Timestampable`)** is a small piece of reusable code. Any class can use it, even one that has nothing to do with reports.

## AI use

I used an AI tool, Claude by Anthropic. It wrote the first version of the code and the explanations in this README. It also ran the test programs and the `getSku()` override test to produce the output shown above, and uploaded the files to this repository.
