<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlatElektromediController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// API Routes untuk Alat Elektromedis
Route::prefix('alat-elektromedis')->group(function () {
    // GET - Ambil semua data
    Route::get('/', [AlatElektromediController::class, 'index']);
    
    // POST - Tambah data baru
    Route::post('/', [AlatElektromediController::class, 'store']);
    
    // GET - Ambil data berdasarkan ID
    Route::get('/{id}', [AlatElektromediController::class, 'show']);
    
    // PUT/PATCH - Update data
    Route::put('/{id}', [AlatElektromediController::class, 'update']);
    Route::patch('/{id}', [AlatElektromediController::class, 'update']);
    
    // DELETE - Hapus data
    Route::delete('/{id}', [AlatElektromediController::class, 'destroy']);
});
