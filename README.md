# Automated Lottery Management & Accounting System

A secure, automated web application built with **PHP Laravel** to replace manual Excel-based lottery accounting. The system tracks ticket inventory, manages sales assistant accounts, records daily expenses, and provides real-time financial balancing with high data integrity.

**Prepared By:** Supun Chamod
**Date:** February 11, 2026

---

## Features

### 1. Inventory & Ticket Management
- Record stock arrival for NLB and DLB lottery types by denomination
- Auto-calculate total stock value (quantity x face value)
- Track ticket issuance to sales assistants

### 2. Assistant Settlement Module (C+W Logic)
- Daily reconciliation for each sales assistant
- Balance tickets issued against Cash (C) and Winnings (W) returned
- Automatic status flagging: **Balanced**, **Shortage** (Credit), or **Excess**

### 3. Comprehensive Financial Balancing (Daily AC Report)
- Cash denomination breakdown (5000, 2000, 1000, 500, 100, 50, 20, 10 + coins)
- Aggregate all inflows (Cash + Bank Deposits + Winnings) and outflows (Expenses)
- Grand Total calculation with automatic discrepancy detection
- Report finalization to lock data

### 4. Daily Expenses Tracking
- Categorized expense recording (Staff Salaries, Tea, Vehicle Maintenance, etc.)
- Automatic deduction from net cash available

### 5. Multi-Level User Access Control
- **Admin (Owner):** Full access to dashboard, financial summaries, profit/loss reports, user management
- **Sub-Admin (Manager):** Can enter daily ticket counts and assistant data; blocked from viewing Grand Totals, Bank Deposits, or profit/loss

### 6. Audit Trail & Activity Logging
- Every Create/Update/Delete action logged with user identity, timestamp, and IP address
- Full change history with old and new values

---

## Technology Stack

| Component    | Technology           |
|-------------|---------------------|
| Framework   | PHP Laravel 11      |
| Database    | MySQL               |
| Frontend    | Blade + Bootstrap 5 |
| Auth        | Laravel Auth        |
| Timezone    | Asia/Colombo (LKR)  |

---

## Installation

### Prerequisites
- PHP >= 8.2
- Composer
- MySQL 8.0+
- Node.js (optional, for asset compilation)

### Setup Steps

```bash
# 1. Clone the repository
git clone <repository-url>
cd Automated-Lottery-Management-Accounting-System

# 2. Install dependencies
composer install

# 3. Configure environment
cp .env.example .env
php artisan key:generate

# 4. Configure database in .env
# DB_DATABASE=lottery_management
# DB_USERNAME=root
# DB_PASSWORD=your_password

# 5. Run migrations and seed
php artisan migrate
php artisan db:seed

# 6. Start the development server
php artisan serve
```

### Default Login Credentials

| Role      | Email              | Password  |
|-----------|-------------------|-----------|
| Admin     | admin@lottery.lk  | password  |
| Sub-Admin | sanka@lottery.lk  | password  |

---

## System Workflow

1. **Morning:** Admin/Sub-Admin enters the daily starting stock and distributes tickets to assistants
2. **Evening:** Assistant returns are entered (Cash + Winning tickets)
3. **End of Day:** Expenses and Bank Deposits are recorded
4. **Finalization:** Admin reviews the automated Daily AC Report, checks for Excess/Shortage flags, and finalizes the day

---

## Project Structure

```
app/
├── Http/
│   ├── Controllers/     # All controllers (Auth, Dashboard, Inventory, etc.)
│   └── Middleware/       # Role-based access & active user checks
├── Models/              # Eloquent models with relationships
├── Providers/           # Service providers
├── Services/            # Business logic services
└── Traits/              # Auditable trait for audit logging
config/                  # Application configuration
database/
├── migrations/          # Database schema definitions
└── seeders/             # Initial data seeders
resources/views/
├── layouts/             # Main application layout
├── auth/                # Login page
├── dashboard/           # Dashboard with summary stats
├── inventory/           # Stock management & lottery types
├── assistants/          # Sales assistants & C+W settlements
├── accounting/          # Daily AC Reports (Grand Total)
├── expenses/            # Daily expense tracking
├── reports/             # Daily, monthly, and performance reports
├── users/               # User management (Admin only)
└── audit/               # Audit trail viewer
routes/
├── web.php              # All web routes with role middleware
└── api.php              # API routes (for future expansion)
```

---

## License

This project is licensed under the MIT License.
