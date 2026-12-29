# DCIT 201 – PHP OOP Assignment 2

**Name:** Gerrard Noah  
**Student ID:** 22445044  
**Course:** DCIT 201  

**GitHub Repository:** [(https://github.com/iamgan7-spec/dcit201-assignment2-php-22445044.git)]

---

# Question 1 – Encapsulation

### How to run

Open the terminal in the `q1-encapsulation` folder and run:

```bash
php test.php
```

### Program Output

```text
===== STUDENT ACADEMIC RECORD =====

Student Name: Gerrard Noah
Student ID: 22445044

Adding valid scores:
bool(true)
bool(true)
bool(true)

Testing score above 100:
bool(false)

Testing duplicate course:
bool(false)

Testing invalid course code:
bool(false)

Average: 76.33
Course Count: 3

Grades:
DCIT 201: A
MATH 223: B+
PHYS 241: C+
```

### README

**Difference between private and readonly**

Private and readonly do different things in PHP. Private controls where a property can be accessed, while readonly controls whether its value can be changed after it has been set.

I made `$studentId` public and readonly because the student ID should be visible outside the class, but there should be no reason to change it after it has been assigned.

I made `$scores` private because I didn't want scores being changed directly from outside the class. Instead, they have to go through the methods I created, which also allow the scores to be checked before they are added.

---

# Question 2 – Inheritance

### How to run

Open the terminal in the `q2-inheritance` folder and run:

```bash
php test.php
```

### Program Output

```text
===== CAMPUS SHOP INVENTORY =====

Product: Milk | SKU: FOOD001 | Price: GH₵25.00 | Expiry Date: 2026-12-20
Product: Bread | SKU: FOOD002 | Price: GH₵15.00 | Expiry Date: 2027-01-15
Product: Laptop | SKU: ELEC001 | Price: GH₵4,500.00 | Warranty: 24 months
Product: Samsung Galaxy | SKU: PHONE001 | Price: GH₵3,500.00 | Warranty: 12 months | Storage: 256GB

Milk expired? bool(true)
Bread expired? bool(false)

Applying 10% discount to smartphone...
Product: Samsung Galaxy | SKU: PHONE001 | Price: GH₵3,150.00 | Warranty: 12 months | Storage: 256GB

Is SmartPhone a Product? bool(true)
SmartPhone parent class: ElectronicItem
```

### README

**Why can SmartPhone use `$this->name` but not `$this->sku`?**

The reason is how I declared the properties in the Product class. The name property is protected, so classes that inherit from Product can access it. Since SmartPhone inherits through ElectronicItem, it can use `$this->name`.

The SKU property is private, which means it can only be accessed directly inside Product. This is why SmartPhone cannot access `$this->sku` directly.

**Trying to override getSku() in FoodItem**

I tried creating another `getSku()` method inside FoodItem to see what would happen. PHP returned an error because the original `getSku()` method in Product was declared as final.

The error was:

```text
Fatal error: Cannot override final method Product::getSku()
```

This means that once a method is declared final, a child class cannot override it. The original method must remain as it is.

---

# Question 3 – Polymorphism

### How to run

Open the terminal in the `q3-polymorphism` folder and run:

```bash
php index.php
```

### Program Output

```text
===== CAMPUS SHOP PAYMENT SYSTEM =====

Amount: GH₵200.00 | Method: MTN Mobile Money | Fee: GH₵2.00 | Total: GH₵202.00
Amount: GH₵200.00 | Method: Card ending in 3456 | Fee: GH₵5.00 | Total: GH₵205.00
Amount: GH₵200.00 | Method: Cash | Fee: GH₵0.00 | Total: GH₵200.00
Amount: GH₵200.00 | Method: Bank Transfer (GCB Bank) | Fee: GH₵3.50 | Total: GH₵203.50

Total Fees: GH₵10.50

Testing invalid phone number:
Rejected: Phone number must be 10 digits and start with 0.
```

### README

**How does checkout() give different results without changing its code?**

The `checkout()` function accepts any object that implements the PaymentMethod interface. Even though I use the same function for all the payment methods, each class has its own version of `getName()` and `getFee()`.

For example, MobileMoney calculates a 1% fee, CardPayment calculates a 2.5% fee, while CashPayment has no fee. PHP uses the methods belonging to whichever object is passed into `checkout()`.

**Adding a gift voucher payment method**

If I wanted to add gift voucher payments, I would create a new `GiftVoucher` class that implements PaymentMethod. I would then give it its own `getName()` and `getFee()` methods.

I wouldn't have to change the existing `checkout()` function or rewrite the other payment classes. I would only need to make sure the new class follows the interface.

---

# Question 4 – Abstraction

### How to run

Open the terminal in the `q4-abstraction` folder and run:

```bash
php index.php
```

### Program Output

**CSV Report**

```text
Student,Course,Score
Noah,DCIT 201,85
Kwame,MATH 223,78
Ama,PHYS 241,92
Total records: 3
Generated on 2026-12-29
```

**Markdown Report**

```text
# Campus Shop Student Score Report

| Student | Course | Score |
| --- | --- | --- |
| Noah | DCIT 201 | 85 |
| Kwame | MATH 223 | 78 |
| Ama | PHYS 241 | 92 |
Total records: 3
Generated on 2026-12-29
```

**Saving Reports and Testing Abstraction**

```text
===== SAVING REPORTS =====
CSV saved to: output/student_scores.csv
Markdown saved to: output/student_scores.md

===== ABSTRACTION TEST =====
Cannot instantiate ReportExporter: Cannot instantiate abstract class ReportExporter.
```

The two generated files are saved in the `output` folder as `student_scores.csv` and `student_scores.md`.

### README

**Why is export() final while formatHeader() and formatRow() are abstract?**

I made `export()` final because I wanted the main exporting process to stay the same for both formats. It first creates the header, then goes through the rows and finally adds the footer. The child classes shouldn't have to change that process.

I made `formatHeader()` and `formatRow()` abstract because CSV and Markdown don't display information in the same way. Each exporter needs to decide how its own headers and rows should look.

**Difference between the interface, abstract class and trait**

I used the interface to make sure every exporter has the required methods, such as `export()` and `getFileExtension()`.

The abstract class contains the parts that both exporters have in common. It handles the main exporting process and leaves the formatting details for the individual child classes.

The trait is used for the timestamp functionality. Instead of writing the same timestamp method in different classes, I put it in `Timestampable` and reused it in `ReportExporter`.

---

# AI Tool Declaration

I used ChatGPT to help me understand some of the questions, work through the PHP code and troubleshoot errors I encountered while running the programs.

I also used it to clarify some of the OOP concepts and help organise my README. I created and ran the files, checked the outputs and made corrections during the process.