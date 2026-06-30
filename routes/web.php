<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TailorController as ApiTailorController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\MeasurementController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\TailorController;

Route::get('/', function () {
    return ['Laravel' => app()->version()];
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

    Route::resource('customers', CustomerController::class);
    Route::resource('measurements', MeasurementController::class);
    Route::resource('tailors', TailorController::class);
    Route::resource('services', \App\Http\Controllers\ServiceController::class);
    Route::resource('orders', \App\Http\Controllers\OrderController::class);
    Route::get('/orders/{order}/cutting', [\App\Http\Controllers\OrderController::class, 'cutting'])->name('orders.cutting');
    Route::patch('/orders/{order}/update-status', [\App\Http\Controllers\OrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::post('/orders/{order}/assign-rack', [\App\Http\Controllers\OrderController::class, 'assignRack'])->name('orders.assign-rack');
    Route::patch('/orders/{order}/delivered', [\App\Http\Controllers\OrderController::class, 'delivered'])->name('orders.delivered');


    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::put('/password', [PasswordController::class, 'update'])->name('password.update');
    Route::resource('invoices', InvoiceController::class);
});

Route::get('/invoices/{invoice}/pdf', [InvoiceController::class, 'downloadPdf'])->name('invoices.pdf');

Route::middleware('auth:sanctum')->group(function () {

    // Commented out to prevent conflict with web Route::resource('tailors')
    // Route::apiResource('tailors', ApiTailorController::class);

    // Commented out to prevent conflict with web Route::resource('services')
    // Route::apiResource('services', ServiceController::class);

    // Commented out to prevent conflict with web Route::resource('orders')
    // Route::apiResource('orders', OrderController::class);
});

Route::get('roles', [RoleController::class, 'index']);
Route::get('roles/{id}', [RoleController::class, 'show']);

require __DIR__ . '/auth.php';
