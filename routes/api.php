<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AbsensiApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::get('/ping', fn() => response()->json(['ok' => true]));

// Auth (token Sanctum)
Route::post('/login',  [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me',     [AuthController::class, 'me']);

    // Absensi API untuk aplikasi mobile
    Route::post('/absensi',            [AbsensiApiController::class, 'store']);
    Route::post('/absensi/recognize',  [AbsensiApiController::class, 'recognize']); // opsional: test pengenalan saja
});
