<?php

use App\Http\Controllers\TopupController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TopupController::class, 'index'])->name('topup.index');
Route::post('/topup', [TopupController::class, 'store'])->name('topup.store');
Route::get('/transaksi', [TopupController::class, 'riwayat'])->name('topup.riwayat');
