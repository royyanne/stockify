<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemBatchController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RestockOrderController;
use App\Http\Controllers\StockOpnameController;
use App\Http\Controllers\StockTransactionController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Guest Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

// Authenticated Application Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard (Role-aware entry & dedicated role-locked dashboards)
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::get('/admin/dashboard', DashboardController::class)
        ->middleware('role:admin')
        ->name('admin.dashboard');
    Route::get('/staff/dashboard', DashboardController::class)
        ->middleware('role:staff')
        ->name('staff.dashboard');
    Route::get('/dashboard/quick-search', [DashboardController::class, 'quickSearch'])->name('dashboard.quick-search');

    // Items Inventory
    Route::get('/items/export', [ItemController::class, 'export'])
        ->middleware('role:admin')
        ->name('items.export');

    Route::get('/items/print', [ItemController::class, 'printReport'])
        ->name('items.print');

    // Admin-only Item Modifications
    Route::middleware('role:admin')->group(function () {
        Route::get('/items/create', [ItemController::class, 'create'])->name('items.create');
        Route::post('/items', [ItemController::class, 'store'])->name('items.store');
        Route::get('/items/{item}/edit', [ItemController::class, 'edit'])->name('items.edit');
        Route::put('/items/{item}', [ItemController::class, 'update'])->name('items.update');
        Route::delete('/items/{item}', [ItemController::class, 'destroy'])->name('items.destroy');
    });

    // Read Item Listing and Details (Accessible to Admin & Staff)
    Route::get('/items', [ItemController::class, 'index'])->name('items.index');
    Route::get('/items/{item}', [ItemController::class, 'show'])->name('items.show');
    Route::post('/batches/{batch}/write-off', [ItemBatchController::class, 'writeOff'])->name('batches.write-off');

    // Stock Transactions (Admin & Staff)
    Route::prefix('transactions')->name('transactions.')->group(function () {
        Route::get('/', [StockTransactionController::class, 'index'])->name('index');
        Route::get('/create', [StockTransactionController::class, 'create'])->name('create');
        Route::post('/', [StockTransactionController::class, 'store'])->name('store');
        Route::get('/export', [StockTransactionController::class, 'export'])
            ->middleware('role:admin')
            ->name('export');
        Route::get('/print', [StockTransactionController::class, 'printReport'])->name('print');
    });

    // Categories Management (Admin only)
    Route::prefix('categories')->name('categories.')->middleware('role:admin')->group(function () {
        Route::get('/', [CategoryController::class, 'index'])->name('index');
        Route::post('/', [CategoryController::class, 'store'])->name('store');
        Route::put('/{category}', [CategoryController::class, 'update'])->name('update');
        Route::delete('/{category}', [CategoryController::class, 'destroy'])->name('destroy');
    });

    // Suppliers Management (Admin only)
    Route::prefix('suppliers')->name('suppliers.')->middleware('role:admin')->group(function () {
        Route::get('/', [SupplierController::class, 'index'])->name('index');
        Route::post('/', [SupplierController::class, 'store'])->name('store');
        Route::put('/{supplier}', [SupplierController::class, 'update'])->name('update');
        Route::delete('/{supplier}', [SupplierController::class, 'destroy'])->name('destroy');
    });

    // User Management (Admin only)
    Route::prefix('users')->name('users.')->middleware('role:admin')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::put('/{user}', [UserController::class, 'update'])->name('update');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
    });

    // Master Data Audit Logs (Admin only)
    Route::get('/audit-logs', [AuditLogController::class, 'index'])
        ->middleware('role:admin')
        ->name('audit-logs.index');

    // Stock Opname & Approval Workflow
    Route::prefix('opnames')->name('opnames.')->group(function () {
        Route::get('/', [StockOpnameController::class, 'index'])->name('index');
        Route::get('/export', [StockOpnameController::class, 'export'])
            ->middleware('role:admin')
            ->name('export');
        Route::get('/print', [StockOpnameController::class, 'printReport'])->name('print');
        Route::post('/', [StockOpnameController::class, 'store'])->name('store');
        Route::post('/{opname}/approve', [StockOpnameController::class, 'approve'])
            ->middleware('role:admin')
            ->name('approve');
        Route::post('/{opname}/reject', [StockOpnameController::class, 'reject'])
            ->middleware('role:admin')
            ->name('reject');
    });

    // Restock Recommendations & Procurement Orders
    Route::prefix('restocks')->name('restocks.')->group(function () {
        Route::get('/', [RestockOrderController::class, 'index'])->name('index');
        Route::post('/', [RestockOrderController::class, 'store'])->name('store');
        Route::get('/{restock}', [RestockOrderController::class, 'show'])->name('show');
        Route::post('/{restock}/order', [RestockOrderController::class, 'markOrdered'])->name('mark-ordered');
        Route::post('/{restock}/receive', [RestockOrderController::class, 'receive'])->name('receive');
        Route::post('/{restock}/cancel', [RestockOrderController::class, 'cancel'])
            ->middleware('role:admin')
            ->name('cancel');
    });

    // Self-Service Profile & Password (Admin & Staff)
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'edit'])->name('edit');
        Route::put('/', [ProfileController::class, 'update'])->name('update');
        Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password');
    });
});
