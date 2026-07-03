<?php

use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');
Route::get('/dashboard', [MahasiswaController::class, 'index'])->name('dashboard');
Route::redirect('/mahasiswa', '/dashboard');
Route::resource('mahasiswa', MahasiswaController::class)->except(['index']);
