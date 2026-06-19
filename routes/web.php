<?php

use App\Http\Controllers\DigitalFileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ConfigurationController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

// Auth Routes
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login'])->name('login.post');
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/', function () {
        return redirect()->route('dashboard');
    });

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Digital Files
    Route::prefix('files')->name('files.')->group(function () {
        Route::get('/', [DigitalFileController::class, 'index'])->name('index');
        Route::get('/upload', [DigitalFileController::class, 'create'])->name('upload');
        Route::post('/store', [DigitalFileController::class, 'store'])->name('store');
        Route::get('/download/{file}', [DigitalFileController::class, 'download'])->name('download');
        Route::get('/preview/{file}', [DigitalFileController::class, 'preview'])->name('preview');
        
        // Admin only actions
        Route::middleware(['admin'])->group(function () {
            Route::delete('/delete/{file}', [DigitalFileController::class, 'destroy'])->name('destroy');
        });
    });

    // Configuration - Admin Only
    Route::prefix('config')->name('config.')->middleware(['admin'])->group(function () {
        Route::get('/', [ConfigurationController::class, 'index'])->name('index');
        Route::post('/categories', [ConfigurationController::class, 'storeCategory'])->name('categories.store');
        Route::delete('/categories/{category}', [ConfigurationController::class, 'deleteCategory'])->name('categories.delete');
        
        // User & Role Management
        Route::post('/users', [ConfigurationController::class, 'storeUser'])->name('users.store');
        Route::delete('/users/{user}', [ConfigurationController::class, 'deleteUser'])->name('users.delete');
        
        Route::post('/roles', [ConfigurationController::class, 'storeRole'])->name('roles.store');
        
        Route::get('/backup', [ConfigurationController::class, 'backupDatabase'])->name('backup');
    });
});
