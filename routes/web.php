<?php

use App\Http\Controllers\AccountingController;
use App\Http\Controllers\AssistantController;
use App\Http\Controllers\AuditController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DistributionController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettlementController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/', fn() => redirect()->route('login'));
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Authenticated Routes (Admin + Sub-Admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Inventory & Stock Management
    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::get('/inventory/create', [InventoryController::class, 'create'])->name('inventory.create');
    Route::post('/inventory', [InventoryController::class, 'store'])->name('inventory.store');
    Route::get('/inventory/{stock}/edit', [InventoryController::class, 'edit'])->name('inventory.edit');
    Route::put('/inventory/{stock}', [InventoryController::class, 'update'])->name('inventory.update');
    Route::delete('/inventory/{stock}', [InventoryController::class, 'destroy'])->name('inventory.destroy');

    // Lottery Types
    Route::get('/lottery-types', [InventoryController::class, 'lotteryTypes'])->name('inventory.lottery-types');
    Route::post('/lottery-types', [InventoryController::class, 'storeLotteryType'])->name('inventory.lottery-types.store');
    Route::put('/lottery-types/{lotteryType}', [InventoryController::class, 'updateLotteryType'])->name('inventory.lottery-types.update');

    // Ticket Distribution
    Route::get('/distributions', [DistributionController::class, 'index'])->name('distributions.index');
    Route::post('/distributions', [DistributionController::class, 'store'])->name('distributions.store');
    Route::delete('/distributions/{distribution}', [DistributionController::class, 'destroy'])->name('distributions.destroy');

    // Sales Assistants
    Route::get('/assistants', [AssistantController::class, 'index'])->name('assistants.index');
    Route::get('/assistants/create', [AssistantController::class, 'create'])->name('assistants.create');
    Route::post('/assistants', [AssistantController::class, 'store'])->name('assistants.store');
    Route::get('/assistants/{assistant}/edit', [AssistantController::class, 'edit'])->name('assistants.edit');
    Route::put('/assistants/{assistant}', [AssistantController::class, 'update'])->name('assistants.update');
    Route::delete('/assistants/{assistant}', [AssistantController::class, 'destroy'])->name('assistants.destroy');

    // Settlements (C+W Logic)
    Route::get('/settlements', [SettlementController::class, 'index'])->name('settlements.index');
    Route::get('/settlements/create', [SettlementController::class, 'create'])->name('settlements.create');
    Route::post('/settlements', [SettlementController::class, 'store'])->name('settlements.store');
    Route::get('/settlements/{settlement}/edit', [SettlementController::class, 'edit'])->name('settlements.edit');
    Route::put('/settlements/{settlement}', [SettlementController::class, 'update'])->name('settlements.update');
    Route::get('/api/settlements/issued-value', [SettlementController::class, 'getIssuedValue'])->name('settlements.issued-value');

    // Expenses
    Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
    Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
    Route::put('/expenses/{expense}', [ExpenseController::class, 'update'])->name('expenses.update');
    Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');
    Route::get('/expense-categories', [ExpenseController::class, 'categories'])->name('expenses.categories');
    Route::post('/expense-categories', [ExpenseController::class, 'storeCategory'])->name('expenses.categories.store');

    /*
    |--------------------------------------------------------------------------
    | Admin-Only Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:admin'])->group(function () {

        // Daily AC Reports (Grand Total / Financial Balancing)
        Route::get('/accounting', [AccountingController::class, 'index'])->name('accounting.index');
        Route::get('/accounting/create', [AccountingController::class, 'create'])->name('accounting.create');
        Route::post('/accounting', [AccountingController::class, 'store'])->name('accounting.store');
        Route::get('/accounting/{report}', [AccountingController::class, 'show'])->name('accounting.show');
        Route::get('/accounting/{report}/edit', [AccountingController::class, 'edit'])->name('accounting.edit');
        Route::put('/accounting/{report}', [AccountingController::class, 'update'])->name('accounting.update');
        Route::post('/accounting/{report}/finalize', [AccountingController::class, 'finalize'])->name('accounting.finalize');

        // Reports (Profit/Loss, Summaries)
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/daily', [ReportController::class, 'daily'])->name('reports.daily');
        Route::get('/reports/monthly', [ReportController::class, 'monthly'])->name('reports.monthly');
        Route::get('/reports/assistant-performance', [ReportController::class, 'assistantPerformance'])->name('reports.assistant-performance');

        // User Management
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::post('/users/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('users.toggle-active');

        // Audit Logs
        Route::get('/audit-logs', [AuditController::class, 'index'])->name('audit.index');
    });
});
