<?php

use App\Http\Controllers\Api\MediaController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| FlipPlay REST API Routes (Modul 4 Demo)
|--------------------------------------------------------------------------
*/

// Media CRUD Routes
Route::apiResource('media', MediaController::class)->parameters(['media' => 'media']);

// User & Watchlist / Collection Routes
Route::get('users', [UserController::class, 'index']);
Route::get('users/{user}', [UserController::class, 'show']);
Route::post('users/{user}/collection', [UserController::class, 'addToCollection']);
Route::delete('users/{user}/collection/{media}', [UserController::class, 'removeFromCollection']);
