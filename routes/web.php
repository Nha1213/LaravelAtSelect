<?php

use App\Http\Controllers\BrandController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestingController;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('index');
})->name('home');

Route::resource('/testing', TestingController::class);

Route::resource('/products',ProductController::class);
Route::get('/products/search',[ProductController::class, 'search'])->name('products.search');

Route::resource('/brands',BrandController::class);



// Route::get('/testing', [TestingController::class, 'index']);
// Route::post('/testing/create', [TestingController::class, 'store']);

// Route::get('/testing/{id}', [TestingController::class, 'show']);

// Route::get('/testing/{id}/edit', [TestingController::class, 'edit']);
// Route::put('/testing/{id}', [TestingController::class, 'update']);


// Route::delete('/testing/{id}', [TestingController::class, 'destroy']);
