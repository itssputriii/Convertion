<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConversionController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockAttributeController;
use App\Http\Controllers\ConversionProcessController;

Route::get('/', function () {
    return view('welcome');
});

// CRUD PRODUCT
Route::post('/products', [ProductController::class, 'store'])->name('products.store');
Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

// CRUD ATTRIBUTE
Route::post('/attributes', [StockAttributeController::class, 'store'])->name('attributes.store');
Route::put('/attributes/{stock_attribute}', [StockAttributeController::class, 'update'])->name('attributes.update');
Route::delete('/attributes/{stock_attribute}', [StockAttributeController::class, 'destroy'])->name('attributes.destroy');

// CRUD KONVERSI
Route::get('/conversions', [ConversionController::class, 'index'])->name('conversions.index');
Route::post('/conversions', [ConversionController::class, 'store'])->name('conversions.store');
Route::get('/conversions/{id}/edit', [ConversionController::class, 'edit']);
Route::put('/conversions/{id}', [ConversionController::class, 'update'])->name('conversions.update');
Route::delete('/conversions/{id}', [ConversionController::class, 'destroy'])->name('conversions.destroy');

// PROSES KONVERSI
Route::post('/conversion-process', [ConversionProcessController::class, 'store'])->name('conversion.process');
