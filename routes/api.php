<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('users')->group(function () {
    Route::get('', [UserController::class, 'index'])->middleware('auth:sanctum');
    Route::post('', [UserController::class, 'store']);
});
