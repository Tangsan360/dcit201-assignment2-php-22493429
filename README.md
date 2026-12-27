# DCIT 201 Assignment 2 — PHP 8.x OOP

**Student:** Kelvin Marto Mintah  
**Student ID:** 22493429

## Repository Structure

```text
dcit201-assignment2-php-22493429/
├── q1-encapsulation/
├── q2-inheritance/
├── q3-polymorphism/
├── q4-abstraction/
│   └── output/
└── README.md

Running the Scripts (CLI):
Executed on Windows 11 in PowerShell with PHP 8.5.14 from the repository root (C:\Users\KOFI\dcit201-assignment2-php-22493429).


Commands & Verified Outputs
Q1 — Encapsulation

PowerShell
php q1-encapsulation\index.php
Prints Average: 78.25, DCIT 201 score & grade: 84.5 (A), and MATH 121 grade: N/A.

Verifies guards for empty names, private $scores, and readonly $studentId.

Q2 — Inheritance

PowerShell
php q2-inheritance\index.php
Prints item summaries (including Pixel 9a (SP-301)), instanceof checks (Product, ElectronicItem), and get_parent_class() hierarchy output.

Q3 — Polymorphism

PowerShell
php q3-polymorphism\index.php
Prints payment receipts (including Visa and GCB Bank Transfer), Total Fees: GHS 15.40 | Grand Total: GHS 1,015.40, and confirms invalid mobile money number handling (12345).

Q4 — Abstraction

PowerShell
php q4-abstraction\index.php
Prints formatted export rows, writes q4-abstraction\output\scores_report.md, and confirms Cannot instantiate abstract class ReportExporter.

## AI Usage Disclosure

AI assistance was **not** used to author the OOP class designs or core PHP assignment logic. It was used only as a technical assistant during final verification for CLI troubleshooting (identifying UTF-8 BOM/leading-blank-line issues with `declare(strict_types=1);` and `require_once` path fixes) and for structuring this `README.md` documentation. All code behavior and outputs were manually reviewed and verified before submission.