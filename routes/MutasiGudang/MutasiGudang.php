<?php

use App\Http\Controllers\MutationRequestController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StockController;

Route::get('/mutasi-gudang', [MutationRequestController::class, 'index'])->name('mutasigudang.index');

Route::middleware('auth')->group(function () {
    Route::get('/mutasi-gudang/create', [MutationRequestController::class, 'create'])->name('mutasigudang.create');
    Route::post('/mutasi-gudang', [MutationRequestController::class, 'store'])->name('mutasigudang.store');
    Route::get('/mutasi-gudang/{mutation}', [MutationRequestController::class, 'show'])->name('mutasigudang.show');
    Route::post('/mutasi-gudang/{mutation}/ship', [MutationRequestController::class, 'ship'])->name('mutasigudang.ship');
    Route::post('/mutasi-gudang/{mutation}/receive', [MutationRequestController::class, 'receive'])->name('mutasigudang.receive');
    Route::post('/mutasi-gudang/{mutation}/cancel', [MutationRequestController::class, 'cancel'])->name('mutasigudang.cancel');
});

Route::get('/laporan-stok', [StockController::class, 'overview'])->name('stocks.overview')->middleware('auth');