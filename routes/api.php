<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestingController;

Route::get('/testing', [TestingController::class, 'index']);
Route::post('/testing/store', [TestingController::class, 'store']);

Route::get('/testing/{id}', [TestingController::class, 'show']);

Route::get('/testing/{id}/edit', [TestingController::class, 'edit']);
Route::put('/testing/{id}', [TestingController::class, 'update']);

Route::get('/testing/{id}/delete', [TestingController::class, 'delete']);
Route::delete('/testing/{id}', [TestingController::class, 'destroy']);