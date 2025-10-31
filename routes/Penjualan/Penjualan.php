<?php

use App\Http\Controllers\Dashboard;
use Illuminate\Support\Facades\Route;

Route::get('/Penjualan', [Dashboard::class, 'index'])->name('penjualan');