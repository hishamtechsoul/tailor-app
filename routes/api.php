<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CustomerController;

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

// Customer API routes
Route::get('/customers/search', [CustomerController::class, 'search']);
Route::get('/customers/{id}/measurements', [CustomerController::class, 'measurements']);
