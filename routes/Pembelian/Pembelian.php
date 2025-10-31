<?php

use App\Http\Controllers\Dashboard;
use Illuminate\Support\Facades\Route;

Route::get('/Pembelian', [Dashboard::class, 'index'])->name('pembelian');