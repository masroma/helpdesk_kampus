<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

require __DIR__.'/auth.php';

if (app()->environment('local', 'testing')) {
    require __DIR__.'/pratinjau.php';
}
