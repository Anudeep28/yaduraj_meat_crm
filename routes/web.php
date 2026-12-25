<?php

use App\Http\Controllers\ExportController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/admin');

// Fallback named route so Laravel's auth middleware never errors on an
// undefined "login" route (e.g. a stale session after a password change).
Route::redirect('/login', '/admin/login')->name('login');

Route::get('/exports/sales', [ExportController::class, 'sales'])->name('exports.sales');
Route::get('/exports/register', [ExportController::class, 'register'])->name('exports.register');
Route::get('/exports/stock', [ExportController::class, 'stock'])->name('exports.stock');
Route::get('/exports/workbook', [ExportController::class, 'workbook'])->name('exports.workbook');
