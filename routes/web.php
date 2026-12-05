<?php

use App\Http\Controllers\DebtorController;
use App\Http\Controllers\LoanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('debtor', DebtorController::class)
    ->only(['index', 'show'])
    ->names(['index' => 'debtors.index', 'show' => 'debtors.show']);

Route::resource('loans', LoanController::class)
    ->only(['index', 'show']);
