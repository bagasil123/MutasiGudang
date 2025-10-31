<?php

use App\Http\Controllers\Dashboard;
use Illuminate\Support\Facades\Route;

Route::get('/Akuntansi', [Dashboard::class, 'index'])->name('akuntansi');