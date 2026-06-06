<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Protected Routes
Route::middleware('auth')->group(function () {
    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // User Management Routes (Admin only)
    Route::prefix('users')->name('users.')->middleware('role:admin')->group(function () {
        Route::get('/', [UserManagementController::class, 'index'])->name('index');
        Route::get('/create', [UserManagementController::class, 'create'])->name('create');
        Route::post('/', [UserManagementController::class, 'store'])->name('store');
        Route::get('/{user}/edit', [UserManagementController::class, 'edit'])->name('edit');
        Route::put('/{user}', [UserManagementController::class, 'update'])->name('update');
        Route::delete('/{user}', [UserManagementController::class, 'destroy'])->name('destroy');
    });

    // Property Routes (Agents and Admins)
    // Property Routes (Agents and Admins)
    Route::resource('properties', PropertyController::class);
    Route::get('/properties/search/ajax', [PropertyController::class, 'search'])->name('properties.search');
    Route::get('/properties/map/data', [PropertyController::class, 'mapData'])->name('properties.map.data');

    // Property Gallery Routes
    Route::post('/properties/{property}/gallery', [PropertyController::class, 'uploadGallery'])->name('properties.gallery.upload');
    Route::delete('/properties/{property}/gallery/{image}', [PropertyController::class, 'deleteGallery'])->name('properties.gallery.delete');

    // Client Routes (Agents and Admins)
    Route::resource('clients', ClientController::class);
    Route::get('/clients/search/ajax', [ClientController::class, 'search'])->name('clients.search');

    // Transaction Routes (Agents and Admins)
    Route::resource('transactions', TransactionController::class);
    Route::get('/transactions/search/ajax', [TransactionController::class, 'search'])->name('transactions.search');

    // Report Routes (Admin only for reports)
    Route::prefix('reports')->name('reports.')->middleware('role:admin')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/properties', [ReportController::class, 'properties'])->name('properties');
        Route::get('/clients', [ReportController::class, 'clients'])->name('clients');
        Route::get('/sales', [ReportController::class, 'sales'])->name('sales');
        Route::get('/rentals', [ReportController::class, 'rentals'])->name('rentals');
        Route::get('/revenue', [ReportController::class, 'revenue'])->name('revenue');

        // PDF Export Routes
        Route::get('/export/properties/pdf', [ReportController::class, 'exportPropertiesPdf'])->name('export.properties.pdf');
        Route::get('/export/transactions/pdf', [ReportController::class, 'exportTransactionsPdf'])->name('export.transactions.pdf');
        Route::get('/export/revenue/pdf', [ReportController::class, 'exportRevenuePdf'])->name('export.revenue.pdf');

        // Excel Export Routes
        Route::get('/export/properties/excel', [ReportController::class, 'exportPropertiesExcel'])->name('export.properties.excel');
        Route::get('/export/transactions/excel', [ReportController::class, 'exportTransactionsExcel'])->name('export.transactions.excel');
        Route::get('/export/revenue/excel', [ReportController::class, 'exportRevenueExcel'])->name('export.revenue.excel');
    });
});

require __DIR__ . '/auth.php';
