<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

require __DIR__.'/auth.php';
require __DIR__.'/tickets.php';

if (app()->environment('local', 'testing')) {
    require __DIR__.'/pratinjau.php';
}
