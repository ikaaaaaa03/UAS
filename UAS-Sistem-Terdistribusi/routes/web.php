<?php

use App\Http\Controllers\FinanceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get("/my-balance/{user_id}", [FinanceController::class, 'index']);

Route::get('/topup/{user_id}', [FinanceController::class, 'topupView']);
Route::post('/topup/process', [FinanceController::class, 'processTopup'])->name('finance.topup.process');