<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PropertyController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\FavoriteController;

// ======================================
// ROUTE PUBLIK
// ======================================

// Katalog properti
Route::get('/properties', [PropertyController::class, 'index']);

// Detail properti
Route::get('/properties/{id}', [PropertyController::class, 'show']);

// Mengirim pesan kepada penjual
Route::post('/properties/{propertyId}/inquiries', [InquiryController::class, 'store']);


// ======================================
// ROUTE KHUSUS PENGGUNA LOGIN
// ======================================

Route::middleware('auth:sanctum')->group(function () {

    // ==================================
    // SELLER DAN DEVELOPER
    // ==================================

    Route::middleware('role:seller,developer')->group(function () {

        // Menambahkan properti
        Route::post('/properties', [PropertyController::class, 'store']);

        // Mengubah properti
        Route::put('/properties/{id}', [PropertyController::class, 'update']);

        // Menghapus properti
        Route::delete('/properties/{id}', [PropertyController::class, 'destroy']);

        // Melihat inquiry masuk
        Route::get('/inquiries', [InquiryController::class, 'index']);

        // Mengubah status inquiry
        Route::patch('/inquiries/{id}/status', [InquiryController::class, 'updateStatus']);
    });


    // ==================================
    // BUYER
    // ==================================

    Route::middleware('role:buyer')->group(function () {

        // Melihat daftar favorit
        Route::get('/favorites', [FavoriteController::class, 'index']);

        // Menambahkan properti ke favorit
        Route::post('/favorites/{propertyId}', [FavoriteController::class, 'store']);

        // Menghapus properti dari favorit
        Route::delete('/favorites/{propertyId}', [FavoriteController::class, 'destroy']);
    });

});
