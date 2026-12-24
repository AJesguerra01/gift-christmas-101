<?php

use App\Http\Controllers\GiftController;
use Illuminate\Support\Facades\Route;

Route::get('/', [GiftController::class, 'show'])->name('gift.show');
Route::post('/verify-pin', [GiftController::class, 'verifyPin'])->name('gift.verify-pin');
Route::get('/customize', [GiftController::class, 'customize'])->name('gift.customize');
Route::post('/customize', [GiftController::class, 'update'])->name('gift.update');
Route::get('/qr-download', [GiftController::class, 'downloadQr'])->name('gift.qr-download');
