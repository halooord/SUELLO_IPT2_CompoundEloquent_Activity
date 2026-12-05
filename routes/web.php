
<?php

use App\Http\Controllers\DebtorController;
use App\Http\Controllers\LoanController;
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
