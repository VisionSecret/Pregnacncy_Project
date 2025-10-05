<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\SuperAdmin\AdministratorController;
use App\Http\Controllers\SuperAdmin\CategoryController;

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [LoginController::class, 'showLoginForm'])->name('login.form');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| SuperAdmin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {

    // Dashboard
    Route::view('/dashboard', 'layout.superadmin.dashboard')->name('dashboard');

    // Administrators - Complete CRUD routes
    Route::prefix('administrators')->name('admins.')->group(function () {
        Route::get('/', [AdministratorController::class, 'index'])
            ->name('index')
            ->middleware('permission:view-users');

        Route::get('/create', [AdministratorController::class, 'create'])
            ->name('create')
            ->middleware('permission:edit-users');

        Route::post('/', [AdministratorController::class, 'store'])
            ->name('store')
            ->middleware('permission:edit-users');

        Route::get('/{id}', [AdministratorController::class, 'show'])
            ->name('show')
            ->middleware('permission:view-users');

        Route::get('/{id}/edit', [AdministratorController::class, 'edit'])
            ->name('edit')
            ->middleware('permission:edit-users');

        Route::put('/{id}', [AdministratorController::class, 'update'])
            ->name('update')
            ->middleware('permission:edit-users');

        Route::delete('/{id}', [AdministratorController::class, 'destroy'])
            ->name('destroy')
            ->middleware('permission:edit-users');
    });

    // Categories (Blog Management)
    Route::get('/categories', [CategoryController::class, 'index'])
        ->name('categories.index')
        ->middleware('permission:view-app-settings');

    Route::post('/categories', [CategoryController::class, 'store'])
        ->name('categories.store')
        ->middleware('permission:edit-app-settings');

    Route::put('/categories/{id}', [CategoryController::class, 'update'])
        ->name('categories.update')
        ->middleware('permission:edit-app-settings');

    Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])
        ->name('categories.destroy')
        ->middleware('permission:edit-app-settings');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::view('/dashboard', 'layout.admin.dashboard')->name('dashboard');

    // Doctors Management
    Route::get('/doctors', [DoctorController::class, 'index'])
        ->name('doctors.index')
        ->middleware('permission:view-doctors');

    Route::post('/doctors', [DoctorController::class, 'store'])
        ->name('doctors.store')
        ->middleware('permission:edit-doctors');
});

/*
|--------------------------------------------------------------------------
| Doctor Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:doctor'])->prefix('doctor')->group(function () {
    Route::view('/dashboard', 'dashboard.doctor');
});

/*
|--------------------------------------------------------------------------
| Mother Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:mother'])->prefix('mother')->group(function () {
    Route::view('/dashboard', 'dashboard.mother');
});