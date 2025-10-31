<?php

use App\Http\Controllers\Dashboard;
use Illuminate\Support\Facades\Route;

Route::get('/Retur', [Dashboard::class, 'index'])->name('retur');