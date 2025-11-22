<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockInController;
use App\Http\Controllers\StockOutController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Cashier (and admin) routes
Route::middleware(['auth','role:cashier'])->group(function(){
    Route::get('/stock/in', [StockInController::class, 'index'])->name('stock.in.index');
    Route::post('/stock/in', [StockInController::class, 'store'])->name('stock.in.store');

    Route::get('/stock/out', [StockOutController::class, 'index'])->name('stock.out.index');
    Route::post('/stock/out', [StockOutController::class, 'store'])->name('stock.out.store');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::post('/reports/generate', [ReportController::class, 'generate'])->name('reports.generate');
});

// Admin only
Route::middleware(['auth','role:admin'])->group(function(){
    Route::resource('products', ProductController::class);
    Route::post('products/bulk-update', [ProductController::class, 'bulkUpdate'])->name('products.bulkUpdate');
});

require __DIR__.'/auth.php';
