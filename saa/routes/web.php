<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\ExactCallbackController;
use App\Livewire\AccountingIntegration\CompanyMapper;
use App\Livewire\AccountingIntegration\ConnectExact;
use App\Livewire\Companies\CompanyEdit;
use App\Livewire\Companies\CompanyIndex;
use App\Livewire\Companies\TransactionFetch;
use App\Livewire\Reports\FlagManager;
use App\Livewire\Reports\PeriodComparison;
use App\Livewire\Reports\ReportIndex;
use App\Livewire\Reports\ReportViewer;
use App\Livewire\Users\UserEdit;
use App\Livewire\Users\UserIndex;
use Illuminate\Support\Facades\Route;

// ─────────────────────────────────────────────────────────────────────────────
// Public / Auth routes
// ─────────────────────────────────────────────────────────────────────────────
Route::get('/shared/reports/{company}/{reportId}', App\Livewire\Reports\ReportViewer::class)
    ->name('reports.shared')
    ->middleware('signed');

Route::view('/login', 'auth.login')->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'store'])->name('login.post')->middleware('guest');
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
Route::redirect('/', '/dashboard');

// ── Password Reset ────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/forgot-password',  [ForgotPasswordController::class, 'showForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendLink'])->name('password.email');
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showForm'])->name('password.reset');
    Route::post('/reset-password',        [ResetPasswordController::class, 'reset'])->name('password.update');
});

// ─────────────────────────────────────────────────────────────────────────────
// Authenticated routes
// ─────────────────────────────────────────────────────────────────────────────
Route::middleware(['auth'])->group(function () {

    Route::view('/dashboard', 'dashboard')->name('dashboard');
    
    // ── Global Reports Menu (Screen 13) ───────────────────────────────────────
    Route::get('/reports', \App\Livewire\Reports\CompanySelect::class)->name('reports.index');

    // Exact OAuth callback (must be outside Livewire - does real redirect)
    Route::get('/exact/callback', ExactCallbackController::class)->name('exact.callback');

    // ── Accounting Integration ────────────────────────────────────────────────
    Route::prefix('accounting-integration')->name('accounting-integration.')->group(function () {
        Route::get('/connect',   ConnectExact::class)->name('connect');
        Route::get('/companies', CompanyMapper::class)->name('companies');
    });

    // ── Companies ─────────────────────────────────────────────────────────────
    Route::prefix('companies')->name('companies.')->group(function () {
        Route::get('/',                                    CompanyIndex::class)->name('index');
        Route::get('/create',                              CompanyEdit::class)->name('create');
        Route::get('/{company}/edit',                     CompanyEdit::class)->name('edit');
        Route::get('/{company}/transactions',             TransactionFetch::class)->name('transactions');
        Route::get('/{company}/reports',                  ReportIndex::class)->name('reports');
        Route::get('/import',                             \App\Livewire\Companies\BulkImport::class)->name('import');
        Route::get('/{company}/reports/compare',          PeriodComparison::class)->name('reports.compare');
        Route::get('/{company}/reports/{reportId}',       ReportViewer::class)->name('reports.view');
        Route::get('/{company}/reports/{reportId}/flags', FlagManager::class)->name('reports.flags');
    });

    // ── Users (Admin only) ────────────────────────────────────────────────────
    Route::prefix('users')->name('users.')->middleware('can:manage-users')->group(function () {
        Route::get('/',            UserIndex::class)->name('index');
        Route::get('/create',      UserEdit::class)->name('create');
        Route::get('/import',      \App\Livewire\Users\BulkImport::class)->name('import');
        Route::get('/{user}/edit', UserEdit::class)->name('edit');
    });
});

