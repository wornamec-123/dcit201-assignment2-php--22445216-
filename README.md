# DCIT 201 Assignment 2 – Object-Oriented Programming in PHP

- **Name:** WORNAME CELESTINE AMI
- **Student ID:** 22445216
- **Repository:** https://github.com/wornamec-123/dcit201-assignment2-php--22445216-

## How to Run Each Question

- **Q1 (Encapsulation):** `php q1-encapsulation/index.php`
- **Q2 (Inheritance):** `php q2-inheritance/index.php`
- **Q3 (Polymorphism):** `php q3-polymorphism/index.php`
- **Q4 (Abstraction):** `php q4-abstraction/index.php`

## Outputs
### Q1 Output
```text
22445216 - Ama Mensah
bool(true)
bool(true)
bool(false)
bool(false)
bool(false)
Count: 2
Average: 75
DCIT 201 Grade: A
COMP 201 Grade: N/A
Name error: Name cannot be empty.
Scores error: Cannot access private property StudentRecord::$scores
ID error: Cannot modify readonly property StudentRecord::$studentId

### Q2 Output
```text
Kofi Rice 5kg (GR-701) - GHS 135.00 | Exp: 2027-08-15 | Expired: no
Plain Yoghurt 500ml (GR-702) - GHS 28.50 | Exp: 2026-10-10 | Expired: yes
Lab Monitor 24" (TECH-44) - GHS 1950.00 | Warranty: 18m
Tecno Spark 30 (PH-908) - GHS 3100.00 | Warranty: 12m | Storage: 128GB
Discounted phone: Tecno Spark 30 (PH-908) - GHS 2635.00 | Warranty: 12m | Storage: 128GB
bool(true)
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product

### Q3 Output
```text
=== Staff Payroll ===
[EMP-201] Nana Agyemang (Salaried) - GHS 4800.00
[EMP-202] Akosua Mensah (Shift-Based) - GHS 6175.00
[EMP-203] Yaw Darko (Sales & Commission) - GHS 3720.00
[EMP-204] Efua Tetteh (Intern) - GHS 1350.00
Total Payroll: GHS 16045.00

=== Bonus Calculations (for Yaw Darko) ===
Default (10%): GHS 372.00
Custom (15%): GHS 558.00

=== Descriptions ===
Nana Agyemang receives a Salaried payout.
Akosua Mensah is paid per shift/hour.
Yaw Darko recorded GHS 24,000.00 in sales.
Efua Tetteh receives a Intern payout.


### Q4 Output
```text
=== Sending All Alerts ===
[SMS] Sent to 0245551234: "Lectures resume at 8:00 AM tomor..." (Cost: GHS 0.06)
[SMS] Sent to 0508884321: "Reminder: Your DCIT 201 PHP assi..." (Cost: GHS 0.06)
[Email] Sent to ami.worname@ug.edu.gh: "Your practical grades have been p..." (Cost: GHS 0.00)
[Push] Sent to tok_gh9988776655: "New announcement in DCIT 201." (Cost: GHS 0.00)
[SMS] FAILED: Invalid target (99999)
[Email] FAILED: Invalid target (not-an-email)
[Push] FAILED: Invalid target (tok_tiny)

Total Cost (valid alerts): GHS 0.12

=== Scheduling All Valid Schedulable Alerts ===
[SMS] Scheduled for 2026-12-28 09:00 to 0245551234
[SMS] Scheduled for 2026-12-28 09:00 to 0508884321
[Email] Scheduled for 2026-12-28 09:00 to ami.worname@ug.edu.gh

### Written answers

#### Q1: Encapsulation, Validation & Strict Types
Why no `setBalance()` / `getPin()` equivalent (and why `StudentRecord` protects `$scores` / `$studentId`): Keeping state private/protected or `readonly` prevents outside code from bypassing validation rules, corrupting calculated averages/grades, or leaking sensitive data. `declare(strict_types=1);` enforces exact scalar types at runtime instead of silent coercion.

#### Q2: Class Hierarchy & `final` Methods
Marking shared identity/lookup methods `final` stops subclasses from overriding core invariants while still allowing specialized behavior in child classes (`FoodItem`, `ElectronicItem`, `SmartPhone`).

#### Q3: Compile-Time vs. Run-Time Polymorphism in PHP
Dynamic dispatch on `StaffMember` / `Payable` resolves `calculatePay()` and `getRole()` at runtime, while default/optional parameters (such as bonus calculation) handle flexible call signatures in PHP without classic multi-signature overloading.

#### Q4: Abstract Class vs. Interface (`Alert` vs. `Schedulable`)
`Alert` cannot be instantiated directly because it is abstract and defines contracts (`getChannel()`, `isValidTarget()`, `getCost()`) alongside shared state and `final send()`. `Schedulable` is an interface for the optional scheduling capability implemented only by channels that support it (`TextAlert`, `MailAlert`), not `DeviceAlert`.
