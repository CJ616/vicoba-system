<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoanRequestController;
use App\Http\Controllers\ContributionController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Auth\AuthController;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth'])->group(function () {
    // Dashboard Stats
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Loan Governance UI
    Route::get('/loans', [LoanRequestController::class, 'index'])->name('loans.index');
    Route::post('/loans', [LoanRequestController::class, 'store'])->name('loans.store');
    Route::post('/loans/{id}/approve', [LoanRequestController::class, 'approve'])->name('loans.approve');

    // Flexible Shares UI
    Route::get('/shares', [ContributionController::class, 'index'])->name('shares.index');
    Route::post('/shares', [ContributionController::class, 'purchase'])->name('shares.purchase');
});
