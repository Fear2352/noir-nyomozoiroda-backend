<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProceedingController;
use App\Http\Controllers\SuspectController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/cases', [ProceedingController::class, 'index']);
Route::post('/cases', [ProceedingController::class, 'store']);
Route::put('/cases/{id}', [ProceedingController::class, 'update']);

Route::get('/suspects', [SuspectController::class, 'index']);
Route::post('/suspects', [SuspectController::class, 'store']);
