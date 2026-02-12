# Software Requirements Specification (SRS)

**Project Title:** Automated Lottery Management & Accounting System
**Prepared By:** Supun Chamod
**Date:** February 11, 2026

---

## 1. Project Overview

The objective of this project is to replace the existing manual Excel-based lottery accounting process with a secure, automated web application. The system will track ticket inventory, manage sales assistant accounts, record daily expenses, and provide a real-time financial balancing sheet with high data integrity.

---

## 2. Detailed Feature Analysis & Requirements

### 2.1 Inventory & Ticket Management

The system handles the stock lifecycle for both NLB and DLB lottery types based on their denominations.

- **Functionality:** Recording stock arrival and tracking issuance to assistants.
- **Example:** If you input 500 tickets of "Mahajana Sampatha" with a face value of 40 LKR, the system automatically calculates a total stock value of 20,000 LKR. When distributed among assistants, the system tracks exactly how many tickets (and their value) each person is carrying.

**Implementation:** `DailyStock` model with auto-calculation via `saving` event. `TicketDistribution` model tracks per-assistant issuance.

### 2.2 Assistant Settlement Module (C+W Logic)

This module automates the daily reconciliation for each sales assistant.

- **Functionality:** Balancing the total tickets issued against the Cash (C) and Winnings (W) returned by the assistant.
- **Example:** Assistant 'Hema' takes tickets worth 10,000 LKR. At the end of the day, she returns 8,000 LKR in Cash and 2,000 LKR in Winning tickets. The system marks her account as "Balanced." If she returns only 7,500 LKR in cash, the system automatically flags a 500 LKR Credit (Shortage) against her name.

**Implementation:** `AssistantSettlement` model with automatic `total_returned`, `balance`, and `status` calculation in `saving` event.

### 2.3 Comprehensive Financial Balancing (The Grand Total)

This is the core "Accounting" feature that mimics and improves the current "Daily AC Report."

- **Functionality:** Aggregating all inflows (Cash, Bank Deposits, Winnings) and outflows (Expenses) to find the net balance.
- **Formula:** `Grand Total = Cash Total + Total Winnings + Bank Deposits - Total Expenses`
- **Discrepancy:** `Discrepancy = Grand Total - Total Tickets Sold Value`
- **Cash Breakdown:** Denomination-based counting (5000, 2000, 1000, 500, 100, 50, 20, 10 notes + coins)

**Implementation:** `DailyAcReport` model with `calculateCashTotal()` and `calculateTotals()` methods. Real-time preview via JavaScript on the create form.

### 2.4 Daily Expenses Tracking

- **Requirement:** A dedicated interface to record miscellaneous business costs.
- **Functionality:** Categorizing expenses (e.g., Staff Salaries, Tea, Vehicle Maintenance).
- **Example:** When a 500 LKR expense for "Office Stationery" is entered, the system automatically deducts this from the "Net Cash" available.

**Implementation:** `DailyExpense` model with `ExpenseCategory` relationship. Pre-seeded categories.

### 2.5 Multi-Level User Access Control (Security)

- **Admin (Owner):** Full access to dashboard, financial summaries, profit/loss reports, and user management.
- **Sub-Admin (Manager):** Permission to enter daily ticket counts and assistant data. Blocked from viewing Grand Totals, Bank Deposits, or overall business profit/loss.

**Implementation:** `RoleMiddleware` with `role:admin` guard on accounting, reports, user management, and audit routes. Sidebar navigation conditionally rendered based on `auth()->user()->isAdmin()`.

### 2.6 Audit Trail & Activity Logging

- **Requirement:** Every "Create" or "Update" action must be logged with the user's identity.
- **Example:** If a sales entry from yesterday is modified, the system displays: "Last updated by Sub-Admin 'Sanka' on Feb 11 at 05:40 PM."

**Implementation:** `Auditable` trait applied to all data models. `AuditLog` model stores user_id, action, model_type, model_id, old_values, new_values, and ip_address. Dedicated admin view for browsing logs.

---

## 3. System Workflow Summary

1. **Morning:** Admin/Sub-Admin enters the daily starting stock and distributes it to assistants.
2. **Evening:** Assistant returns are entered (Cash + Winning tickets).
3. **End of Day:** Expenses and Bank Deposits are recorded.
4. **Finalization:** Admin reviews the automated "Daily AC Report," checks for any "Excess/Shortage" flags, and closes the day.

---

## 4. Technology & Delivery

| Component   | Choice                          |
|------------|--------------------------------|
| Framework  | PHP Laravel 11                  |
| Database   | MySQL (relational data storage) |
| Frontend   | Blade Templates + Bootstrap 5   |
| Auth       | Laravel Built-in Authentication |
| Reporting  | PDF export (via DomPDF)         |
| Timezone   | Asia/Colombo                    |

---

## 5. Database Schema

### Tables

| Table                  | Purpose                                    |
|-----------------------|-------------------------------------------|
| `users`               | Admin and Sub-Admin accounts               |
| `lottery_types`       | NLB/DLB lottery definitions with face values |
| `sales_assistants`    | Sales assistant profiles                   |
| `daily_stocks`        | Daily stock arrival records                |
| `ticket_distributions`| Tickets issued to assistants per day       |
| `assistant_settlements`| C+W daily reconciliation per assistant    |
| `expense_categories`  | Expense type definitions                   |
| `daily_expenses`      | Individual expense entries                 |
| `daily_ac_reports`    | Daily AC reports with denomination breakdown |
| `audit_logs`          | Complete activity trail                    |

---

## 6. Security Measures

- Password hashing via Laravel's bcrypt
- CSRF protection on all forms
- Role-based middleware for admin-only routes
- Active user check middleware
- Session-based authentication with configurable lifetime
- Audit logging with IP address tracking
- Input validation on all controller methods
