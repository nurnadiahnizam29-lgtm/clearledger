<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\AccountController;

/*
|--------------------------------------------------------------------------
| Redirect
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});

require __DIR__.'/auth.php';


/*
|--------------------------------------------------------------------------
| ALL AUTHENTICATED USERS
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Reports
    Route::get('/reports/profit-and-loss', [ReportController::class, 'profitAndLoss'])->name('reports.pl');
    Route::get('/reports/balance-sheet',   [ReportController::class, 'balanceSheet'])->name('reports.bs');

    // Journal (view)
    Route::get('/journal', [JournalController::class, 'index'])->name('journal.index');

    // Budgets (view)
    Route::get('/budgets', [BudgetController::class, 'index'])->name('budgets.index');

    // Accounts (view)
    Route::get('/accounts', [AccountController::class, 'index'])->name('accounts.index');

    // Profile
    Route::get('/profile',    [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


/*
|--------------------------------------------------------------------------
| ADMIN & HOD
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin,hod'])->group(function () {

    // Journal create
    Route::get('/journal/create', [JournalController::class, 'create'])->name('journal.create');
    Route::post('/journal',       [JournalController::class, 'store'])->name('journal.store');

    // Accounts create
    Route::get('/accounts', [AccountController::class, 'index'])->name('accounts.index');
});


/*
|--------------------------------------------------------------------------
| ADMIN ONLY — BUDGET MANAGEMENT
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->group(function () {

    // Budgets
    Route::get('/budgets/create',  [BudgetController::class, 'create'])->name('budgets.create');
    Route::post('/budgets',        [BudgetController::class, 'store'])->name('budgets.store');
    Route::get('/budgets/{budget}/edit', [BudgetController::class, 'edit'])->name('budgets.edit');
    Route::put('/budgets/{budget}',      [BudgetController::class, 'update'])->name('budgets.update');
    Route::delete('/budgets/{budget}',   [BudgetController::class, 'destroy'])->name('budgets.destroy');

    // Journal approval
    Route::post('/journal/{journalEntry}/approve', [JournalController::class, 'approve'])->name('journal.approve');
    Route::post('/journal/{journalEntry}/reject',  [JournalController::class, 'reject'])->name('journal.reject');

    // Approvals page
    Route::get('/approvals',                          [ApprovalController::class, 'index'])->name('approvals.index');
    Route::post('/approvals/{journalEntry}/approve',  [ApprovalController::class, 'approve'])->name('approvals.approve');
    Route::post('/approvals/{journalEntry}/reject',   [ApprovalController::class, 'reject'])->name('approvals.reject');

    // Users
    Route::get('/users',           [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create',    [UserController::class, 'create'])->name('users.create');
    Route::post('/users',          [UserController::class, 'store'])->name('users.store');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
});


/*
|--------------------------------------------------------------------------
| WILDCARD ROUTES (MUST BE LAST)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    Route::get('/journal/{journalEntry}', [JournalController::class, 'show'])->name('journal.show');

    // ⚠️ MUST BE LAST
    Route::get('/budgets/{budget}', [BudgetController::class, 'show'])->name('budgets.show');
});