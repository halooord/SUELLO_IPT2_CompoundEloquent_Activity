<?php

use App\Http\Controllers\DebtorController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Debtor routes
Route::get('/debtor', [DebtorController::class, 'index'])
    ->name('debtors.index');

Route::get('/debtor/{debtor}', [DebtorController::class, 'show'])
    ->name('debtors.show');

// Loan routes
Route::resource('loans', LoanController::class)
    ->only(['index', 'show']);

// Daily Collection Report route
Route::get('/reports/daily-collection', [PaymentController::class, 'dailyCollection'])
    ->name('reports.daily-collection');
