<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\BiologistController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/verify', [DashboardController::class, 'verifyIndex'])->name('verify.index');
Route::get('/verify/{qr_code}', [DashboardController::class, 'verifyQr'])->name('verify.qr');
Route::get('/verify/{qr_code}/download', [DashboardController::class, 'downloadPublicCertificate'])->name('verify.download');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Client Routes
    Route::prefix('client')->name('client.')->group(function () {
        Route::get('/instructions', [ClientController::class, 'instructionsPage'])->name('instructions');
        Route::get('/submit', [ClientController::class, 'submitForm'])->name('submit');
        Route::post('/submit', [ClientController::class, 'storeSample'])->name('store');
        Route::post('/assistant', [ClientController::class, 'assistantChat'])->name('assistant');
        Route::get('/sample/{id}', [ClientController::class, 'showSample'])->name('sample.show');
        Route::delete('/sample/{id}', [ClientController::class, 'destroySample'])->name('sample.destroy');
        Route::get('/sample/{id}/pdf', [ClientController::class, 'printReport'])->name('sample.pdf');
        Route::get('/sample/{id}/download', [ClientController::class, 'downloadReport'])->name('sample.download');
        Route::get('/sample/{id}/qr', [ClientController::class, 'downloadQr'])->name('sample.qr');
    });

    // Biologist Routes
    Route::middleware('role:biologist,admin')->prefix('lab')->name('lab.')->group(function () {
        Route::get('/scan', [BiologistController::class, 'scanQr'])->name('scan');
        Route::get('/samples', [BiologistController::class, 'index'])->name('samples');
        Route::get('/sample/{id}', [BiologistController::class, 'showSample'])->name('sample.show');
        Route::get('/sample/{id}/download', [BiologistController::class, 'downloadCertificate'])->name('sample.download');
        Route::post('/sample/{id}/status', [BiologistController::class, 'updateStatus'])->name('sample.status');
        Route::post('/sample/{id}/analyze', [BiologistController::class, 'submitAnalysis'])->name('sample.analyze');
    });

    // Admin Routes
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::get('/export', [AdminController::class, 'exportCsv'])->name('export');
        Route::post('/sample/{id}/access', [AdminController::class, 'toggleClientAccess'])->name('sample.access');
        Route::post('/sample/{id}/payment', [AdminController::class, 'togglePayment'])->name('sample.payment');
        Route::delete('/sample/{id}', [AdminController::class, 'destroySample'])->name('sample.destroy');
        Route::post('/users', [AdminController::class, 'storeUser'])->name('user.store');
        Route::post('/user/{id}/role', [AdminController::class, 'updateUserRole'])->name('user.role');
        Route::delete('/user/{id}', [AdminController::class, 'destroyUser'])->name('user.destroy');
        Route::post('/species', [AdminController::class, 'storeSpecies'])->name('species.store');
        Route::delete('/species/{id}', [AdminController::class, 'destroySpecies'])->name('species.destroy');
    });
});

require __DIR__.'/auth.php';
