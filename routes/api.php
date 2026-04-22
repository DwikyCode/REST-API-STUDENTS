<?php

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// 1. ENDPOINT PUBLIK (Tidak Butuh Token)
Route::group([
    'middleware' => 'api',
    'prefix' => 'auth'
], function ($router) {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

// 2. ENDPOINT TERPROTEKSI (Wajib Pakai Token JWT)
Route::middleware('auth:api')->group(function () {
    
    // Semua endpoint /students sekarang wajib pakai token!
    Route::apiResource('/students', StudentController::class);
    
    // Fitur Auth yang membutuhkan token dipindah ke sini
    Route::post('auth/logout', [AuthController::class, 'logout']);
    Route::post('auth/refresh', [AuthController::class, 'refresh']);
    Route::post('auth/me', [AuthController::class, 'me']);
    
}); 