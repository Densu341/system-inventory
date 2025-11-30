<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\SupplierController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

// Routes untuk Items
Route::resource('items', ItemController::class);

// Routes untuk Suppliers
Route::resource('suppliers', SupplierController::class);
