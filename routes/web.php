<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AuthController,
    PoliController,
    DokterDetailController,
    PendaftaranController,
    AntrianController,
    AdminController
};

// AUTH
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);

// POLI
Route::apiResource('poli', PoliController::class)->middleware('auth:sanctum');

// DOKTER
Route::apiResource('dokter', DokterDetailController::class)->middleware('auth:sanctum');

// PENDAFTARAN
Route::apiResource('pendaftaran', PendaftaranController::class)->middleware('auth:sanctum');

// ANTRIAN
Route::get('/antrian', [AntrianController::class, 'index']);
Route::put('/antrian/{id}/panggil', [AntrianController::class, 'panggil']);
Route::put('/antrian/{id}/selesai', [AntrianController::class, 'selesai']);
Route::put('/antrian/{id}/batal', [AntrianController::class, 'batal']);

// ADMIN
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->middleware('auth:sanctum');
Route::get('/admin/antrian', [AdminController::class, 'listAntrian'])->middleware('auth:sanctum');
