<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\WorkerController;
use App\Http\Controllers\DebtController;
use App\Http\Controllers\SummaryController;

Route::get('products', [ProductController::class, 'index']);
Route::post('prodcreate', [ProductController::class, 'store']);
Route::put('/products/{id}', [ProductController::class, 'update']);
Route::delete('/products/{id}', [ProductController::class, 'destroy']);





Route::apiResource('sales', SaleController::class)->only(['index','store','destroy']);
Route::apiResource('workers', WorkerController::class)->except(['show']);
Route::apiResource('debts', DebtController::class);

Route::get('summary', [SummaryController::class, 'index']);
