<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Dashboard;
use Illuminate\Support\Facades\Route;

Route::get('/', [Dashboard::class, 'index'])->name('home');
Route::get('/Dashboard', [Dashboard::class, 'index'])->name('dashboard');
Route::get('/login', [LoginController::class, 'create'])->name('login'); // Menampilkan form login
Route::post('/login', [LoginController::class, 'store'])->name('login.store'); // Memproses login
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
Route::get('/Dashboard', [Dashboard::class, 'index'])->name('dashboard');