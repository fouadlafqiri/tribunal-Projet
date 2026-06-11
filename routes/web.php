<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

Route::get('/locale/{lang}', [LanguageController::class, 'switch'])
    ->whereIn('lang', ['ar', 'fr'])
    ->name('locale.switch');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('employees', EmployeeController::class);

    Route::get('/certificates', [CertificateController::class, 'index'])->name('certificates.index');
    Route::get('/certificates/preview', [CertificateController::class, 'preview'])->name('certificates.preview');
    Route::post('/certificates/preview', [CertificateController::class, 'preview'])->name('certificates.preview.post');
    Route::get('/certificates/preview/{employee}/{certificateType}', [CertificateController::class, 'previewPage'])->name('certificates.preview.page');
    Route::post('/certificates/generate', [CertificateController::class, 'generate'])->name('certificates.generate');
    Route::get('/certificates/{certificate}/download', [CertificateController::class, 'download'])->name('certificates.download');
    Route::get('/certificates/{certificate}/print', [CertificateController::class, 'print'])->name('certificates.print');

    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::get('/settings/templates', [SettingsController::class, 'templates'])->name('settings.templates');
    Route::post('/settings/templates/{template}', [SettingsController::class, 'updateTemplate'])->name('settings.templates.update');
});

// Employee Routes
Route::middleware(['auth', 'employee'])->prefix('employee')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'employeeIndex'])->name('employee.dashboard');
});

// Redirect root to admin dashboard if authenticated as admin, login otherwise
Route::get('/', function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }
    return auth()->user()->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('login');
})->name('home');
