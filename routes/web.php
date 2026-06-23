<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Reports
    Route::get('/reports/profit-loss', [\App\Http\Controllers\ReportController::class, 'profitLoss'])->name('reports.profit_loss');

    // Settings
    Route::get('/settings', [\App\Http\Controllers\SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [\App\Http\Controllers\SettingController::class, 'update'])->name('settings.update');

    // Master Data
    Route::resource('categories', \App\Http\Controllers\CategoryController::class)->except(['show', 'create', 'edit']);
    Route::resource('brands', \App\Http\Controllers\BrandController::class)->except(['show', 'create', 'edit']);
    Route::resource('units', \App\Http\Controllers\UnitController::class)->except(['show', 'create', 'edit']);

    // Products & Inventory
    Route::resource('products', \App\Http\Controllers\ProductController::class);
    Route::post('products/{product}/adjust-stock', [\App\Http\Controllers\ProductController::class, 'adjustStock'])->name('products.adjustStock');

    // People
    Route::resource('customers', \App\Http\Controllers\CustomerController::class)->except(['create', 'edit']);
    Route::resource('suppliers', \App\Http\Controllers\SupplierController::class)->except(['create', 'edit']);

    // Sales
    Route::resource('sales', \App\Http\Controllers\SaleController::class)->except(['edit', 'update', 'destroy']);

    // Expenses
    Route::resource('expense-categories', \App\Http\Controllers\ExpenseCategoryController::class)->except(['create', 'show', 'edit']);
    Route::resource('expenses', \App\Http\Controllers\ExpenseController::class)->except(['create', 'show', 'edit']);
});

require __DIR__.'/auth.php';
