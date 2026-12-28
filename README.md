# DCIT 201 Assignment 2 – PHP

**Student name:** Philip Botchway  
**Student ID:** 22452221  
**Course:** DCIT 201  
**Repository:** `dcit201-assignment2-php-22452221`

## Project overview

This individual assignment demonstrates the four principles of object-oriented programming (OOP) using PHP:

1. Encapsulation – student academic records.
2. Inheritance – campus shop products.
3. Polymorphism – checkout payment methods.
4. Abstraction – report exporters.

## Requirements

- PHP 8.1 or later (the assignment uses a backed enum and a `match` expression).
- A terminal or command prompt.
- No external PHP packages are required.

## Folder structure

```text
q1-encapsulation/
q2-inheritance/
q3-polymorphism/
q4-abstraction/
README.md
```

Each question has its own `index.php` test program and the classes/interfaces/trait required for that question.

## How to run each question

Open a terminal in the repository's top-level folder and run:

```bash
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

Question 4 creates two report files in `q4-abstraction/output/`:
- `student-scores.csv`
- `student-scores.md`

## Question 1 – Encapsulation (Student Academic Record)

### What the program demonstrates

`StudentRecord` stores scores in a private array. It validates the student ID, name, course code and score. The test program demonstrates valid scores, rejection of an invalid score, duplicate course and malformed course code, the average, grades, an empty name, and attempts to access or change protected data directly.

### Difference between `private` and `readonly`

A `private` property can only be accessed from inside the class that declares it. The `$scores` array is private so outside code cannot directly add, remove or change scores. The class controls access through methods such as `addScore()` and `getScore()`.

A `readonly` property can be assigned once during object construction and cannot be reassigned afterwards. The promoted `public readonly string $studentId` is publicly readable, so other code can identify the student, but it cannot change the ID after the record has been created. It is public because the assignment requires it to be publicly readable; it is readonly to protect its value.

### Sample output

```text
Student: Philip Botchway
Student ID: 22452221
DCIT 201 added: true
MATH 123 added: true
Duplicate DCIT 201: false
Score above 100: false
Badly formatted course code: false
Course count: 2
Average: 80.75
Grade for DCIT 201: A
Grade for MATH 123: B+
Grade for missing course: N/A
Empty name: rejected
Direct access to private scores: rejected
Change to readonly studentId: rejected
```

The exact labels in the terminal output may differ slightly from this shortened illustration.

## Question 2 – Inheritance (Campus Shop Products)

### What the program demonstrates

`Product` is the parent class. `FoodItem` and `ElectronicItem` extend it. `SmartPhone` extends `ElectronicItem`, and therefore also inherits the features of `Product`. The test creates two food items, one electronic item and one smartphone. It checks expiry dates, applies a discount to the phone, and tests the inheritance relationship.

### Note about the `final getSummary()` requirement

The assignment says that `Product::getSummary()` must be `final`, but it also asks child classes to override `getSummary()`. Those two instructions conflict in PHP: a final method cannot be overridden. This solution keeps `getSummary()` final and uses a protected template method named `getAdditionalDetails()` instead. Each child class adds its own details through that method, while the final public `getSummary()` builds the complete summary. This preserves the intended output and the final-method restriction without causing a fatal error.

### Why `SmartPhone` can use `$this->name` but not `$this->sku`

`$name` is declared `protected` in `Product`. A protected property is accessible inside the class and its child classes. `SmartPhone` is a descendant of `Product`, so it can access `$this->name`.

`$sku` is declared `private` in `Product`. A private property is accessible only inside `Product`, not directly inside child classes. `SmartPhone` can still obtain the SKU through the public `getSku()` method.

### Attempt to override `getSku()` and the error

`Product::getSku()` is declared `final`. PHP does not allow a child class to replace a final method. For example, adding this method to `FoodItem`:

```php
public function getSku(): string
{
    return 'NEW-SKU';
}
```

causes a fatal error similar to:

```text
Fatal error: Cannot override final method Product::getSku()
```

The invalid override is documented in the Question 2 test file as a comment, rather than being executed, because executing it would stop the whole test program.

### Sample output

```text
Jasmine Rice 5kg (F-D-001) - GHS 120.00 | Expires: 2025-12-01
Milk 1L (F-D-002) - GHS 18.50 | Expires: 2027-06-30
LED Television (E-L-010) - GHS 2500.00 | Warranty: 24 months
Smartphone X (E-P-021) - GHS 4200.00 | Warranty: 12 months | Storage: 256 GB
Jasmine Rice expired? Yes
Milk expired? No
After 10% discount: Smartphone X (E-P-021) - GHS 3780.00
SmartPhone is a Product? Yes
SmartPhone direct parent class: ElectronicItem
```

## Question 3 – Polymorphism (Checkout Payment Methods)

### What the program demonstrates

`PaymentMethod` defines the common methods `getName()` and `getFee()`. `MobileMoney`, `CardPayment`, `CashPayment` and `BankTransfer` implement the interface in their own ways.

`checkout()` accepts any object implementing `PaymentMethod`. It does not need to check the object's class. It calls `getName()` and `getFee()` and uses the returned values to calculate the total.

### Fees for a GHS 200.00 checkout

| Payment method | Fee calculation | Fee |
|---|---:|---:|
| MTN Mobile Money | 1% × 200 | GHS 2.00 |
| Card | 2.5% × 200 | GHS 5.00 |
| Cash | No fee | GHS 0.00 |
| Bank transfer | Flat fee | GHS 3.50 |
| **Total fees** | | **GHS 10.50** |

The checkout total is GHS 202.00 for Mobile Money, GHS 205.00 for card, GHS 200.00 for cash and GHS 203.50 for bank transfer.

### Adding a gift voucher payment type

Create a `GiftVoucher` class that implements `PaymentMethod`, then implement `getName()` and `getFee()` according to the voucher's rules. Add a `GiftVoucher` object to the payments array. The existing `checkout()` function does not need to change because it already accepts the `PaymentMethod` interface.

## Question 4 – Abstraction (Report Exporters)

### What the program demonstrates

`Exportable` is an interface that requires an export method and a file-extension method. `Timestampable` is a trait that provides the reusable `stamp()` method. `ReportExporter` is an abstract class that implements the interface, uses the trait and defines the shared export process. `CsvExporter` and `MarkdownExporter` provide their own formatting.

`saveReport()` accepts any `Exportable` object, creates the output folder when necessary, saves the export using the correct extension and returns the saved file path.

### Why `export()` is final while `formatHeader()` and `formatRow()` are abstract

`export()` is final because every report exporter must follow the same process: create a header, format each row and add a footer. Making it final prevents subclasses from changing that shared process.

`formatHeader()` and `formatRow()` are abstract because CSV and Markdown have different formatting rules. Each concrete exporter must provide its own implementation of those methods.

### Interface, abstract class and trait

- **Interface (`Exportable`):** defines a contract. Any class that implements it must provide `export()` and `getFileExtension()`.
- **Abstract class (`ReportExporter`):** provides shared state and behaviour, including the title, date, timestamp and common export workflow. It cannot be instantiated directly.
- **Trait (`Timestampable`):** provides a reusable method, `stamp()`, that can be included in a class without creating another parent class.

### Sample output files

The test program generates:

- `q4-abstraction/output/student-scores.csv`
- `q4-abstraction/output/student-scores.md`

Both contain the three student records, a record count and a generated-on date. The CSV uses comma-separated values; the Markdown file uses a heading and a Markdown table.

## AI tool statement

I used ChatGPT (an AI tool) to help interpret the assignment requirements, plan the folder structure, draft and review PHP code, and prepare explanations and sample outputs. I reviewed the generated work and should be able to explain and demonstrate the classes, methods, validation and OOP concepts. The final submission should be checked and understood by me before submission.

## GitHub submission checklist

1. Create a **public** repository named `dcit201-assignment2-php-22452221`.
2. Add these four question folders and this `README.md` to the repository.
3. Commit work as you go using clear messages. The assignment requires at least five commits.
4. Push all files to GitHub.
5. Open the repository in a private/incognito browser window to confirm that it is public.
6. On GitHub, select **Code → Download ZIP**.
7. Open the ZIP and confirm that it contains `README.md` and all four question folders.
8. Upload that ZIP to Sakai before the deadline.

### Suggested commit messages

```text
Initial project structure and README
Add StudentRecord encapsulation implementation and tests
Add Product inheritance classes and tests
Add payment polymorphism classes and checkout tests
Add report abstraction exporters and generated output files
```

**Important:** The code files and local ZIP can be prepared here, but the GitHub repository must be created and pushed from your GitHub account. Do not claim that the repository is public until you have completed and verified those steps.
