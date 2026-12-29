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

## Use of AI
I used Claude to guide me through setup and Git, and help me through the processes involved in the work.