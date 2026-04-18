<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\FingerprintController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DataEntryController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\InventoryController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

Route::post('/logout', [LoginController::class, 'destroy'])->name('logout')->middleware('auth');

// Protected HRM Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::resource('departments', DepartmentController::class)->except(['create', 'show', 'edit']);
    Route::resource('roles', RoleController::class)->except(['create', 'show', 'edit']);
    Route::resource('employees', EmployeeController::class);
    
    // Enterprise ERP Resource Routes
    Route::resource('agents', AgentController::class);
    Route::resource('clients', ClientController::class);
    Route::resource('data-entries', DataEntryController::class);
    Route::resource('marketing', CampaignController::class);
    Route::resource('billing', InvoiceController::class);
    Route::get('/billing/{invoice}/download', [InvoiceController::class, 'download'])->name('billing.download');
    Route::resource('inventory', InventoryController::class);

    // Fingerprint Views
    Route::get('/fingerprints', [FingerprintController::class, 'index'])->name('fingerprints.index');
    
    // Attendance Views
    Route::get('/attendances', [AttendanceController::class, 'index'])->name('attendances.index');
});
