<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AuditLogController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. Root Redirect
Route::get('/', function () {
    return redirect()->route('admin.dashboard');
});

// 2. Public Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// 3. Admin Protected Routes (Middleware: auth and admin)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard (Main Overview)
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Firebase Actions: Resolve Incident
    // This allows the "Resolve" button on the dashboard to update Firestore
    Route::post('/resolve/{id}', [AdminController::class, 'resolveIncident'])->name('resolve');
    
    // Locations Management (SQLyog/MySQL)
    Route::resource('locations', LocationController::class);
    
    // News Management (Bridge between MySQL and Firebase)
    Route::resource('news', NewsController::class);

    // User Monitoring (View users)
    Route::get('/users/view', [UserController::class, 'listForAdmin'])->name('users.view');

    // Incident Reports (Full List/Detail view from ReportController)
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/{id}', [ReportController::class, 'show'])->name('reports.show');
    Route::delete('/reports/{id}', [ReportController::class, 'destroy'])->name('reports.destroy');

    // Super Admin Level Routes
    Route::middleware('super')->group(function () {
        Route::resource('users', UserController::class);
        Route::post('/users/{user}/approve', [UserController::class, 'approve'])->name('users.approve');
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit.logs.index');
    });
});