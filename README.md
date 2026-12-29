# DCIT 201 Assignment 2 (PHP)

**Name:** Nana Kojo Sika Adu
**Student ID:** 22443617
**Repository:** https://github.com/sikaweb/dcit201-assignment2-php-22443617

## Question 1: Encapsulation

**How to run:** `cd q1-encapsulation` then `php index.php`

**Output:**
```
22443617 - Ama Mensah
Average with no scores: 0
DCIT 201 (82): added
DCIT 203 (76.5): added
DCIT 205 (64): added
DCIT 207 (105): rejected
DCIT 201 (50): rejected
dcit201 (70): rejected
Courses: 3
DCIT 201 score: 82
Average: 74.17
DCIT 201 grade: A
DCIT 203 grade: B+
DCIT 205 grade: C
DCIT 207 grade: N/A
Name cannot be empty.
Cannot access private property StudentRecord::$scores
Cannot modify readonly property StudentRecord::$studentId
```

**Answer:** A private property can only be accessed by code inside its class. A readonly property can be set once and never changed. $studentId is public so other code can read it, and readonly so nobody can change it. $scores is private because it changes as courses are added, but only through addScore(), which checks each entry first.

## Question 2: Inheritance

**How to run:** `cd q2-inheritance` then `php index.php`

**Output:**
```
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00, expires 2026-11-30
Electric Kettle (EL-001) - GHS 180.00, warranty 12 months
Galaxy A15 (PH-001) - GHS 2,500.00, warranty 24 months, 128 GB
FD-001 is not expired
FD-002 is expired
After 10% discount: Galaxy A15 (PH-001) - GHS 2,250.00, warranty 24 months, 128 GB
Is a Product: yes
Parent: ElectronicItem
Grandparent: Product
```

**Answer:** SmartPhone can use $this->name because it is protected, so subclasses can access it. It cannot use $this->sku because sku is private to Product, so it must use getSku().

**Override error:**
```
Fatal error: Cannot override final method Product::getSku() in C:\Users\rynod\Desktop\dcit201-assignment2-php-22443617\q2-inheritance\Products.php on line 42
```

This happens because getSku() is declared final in Product, so no subclass is allowed to redefine it.

## Question 3: Polymorphism

**How to run:** `cd q3-polymorphism` then `php index.php`

**Output:**
```
Amount: GHS 200.00 | Method: MTN Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Phone number must be 10 digits starting with 0.
```

**Answer:** checkout() accepts any object that implements PaymentMethod. It calls getName() and getFee(), and each object runs its own version, so the results differ although checkout() never changes. To support a gift voucher, I would add a new class that implements PaymentMethod and create an object of it. I would not need to change checkout(), the interface or the other classes.

## Question 4: Abstraction

**How to run:** `cd q4-abstraction` then `php index.php`

**Output:**
```
ID,Name,Score
10000001,Ama Mensah,18
10000002,Kofi Boateng,15
10000003,Efua Owusu,19
Records: 3. Generated on 2026-12-29

Saved to output/lab-scores.csv

# Lab Scores

| ID | Name | Score |
| --- | --- | --- |
| 10000001 | Ama Mensah | 18 |
| 10000002 | Kofi Boateng | 15 |
| 10000003 | Efua Owusu | 19 |

Records: 3. Generated on 2026-12-29

Saved to output/lab-scores.md

Cannot instantiate abstract class ReportExporter
```

**Answer:** export() is final because the order (header, rows, footer) must be the same for every report. formatHeader() and formatRow() are abstract because each format writes them differently, so each subclass must supply its own. The interface Exportable says what an exporter must be able to do. The abstract class ReportExporter holds the shared data and steps. The trait Timestampable is reusable code for adding the date, which any class can use.

## Use of AI
I used Claude to guide me through setup and Git, and help me through the processes involved in the work.