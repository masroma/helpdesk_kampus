<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

// Hanya tampilan. Logika masuk, sesi, dan pembatasan akses menyusul dari pekerjaan login.
Route::view('/login', 'auth.login')->name('login');
Route::view('/dashboard', 'dashboard')->name('dashboard');

if (app()->environment('local', 'testing')) {
    require __DIR__.'/pratinjau.php';
}
