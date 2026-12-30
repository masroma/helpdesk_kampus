<?php

use App\Http\Controllers\TicketActionController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('tiket')->name('tickets.')->group(function () {
    Route::get('/', [TicketController::class, 'index'])->name('index');
    Route::get('/buat', [TicketController::class, 'create'])->name('create');
    Route::post('/', [TicketController::class, 'store'])->middleware('throttle:10,1')->name('store');

    Route::prefix('{ticket}')->whereNumber('ticket')->group(function () {
        Route::get('/', [TicketController::class, 'show'])->name('show');
        Route::patch('/', [TicketController::class, 'update'])->name('update');
        Route::post('/balasan', [TicketActionController::class, 'reply'])->middleware('throttle:20,1')->name('reply');
        Route::post('/ambil', [TicketActionController::class, 'claim'])->name('claim');
        Route::post('/selesai', [TicketActionController::class, 'resolve'])->name('resolve');
        Route::post('/buka-kembali', [TicketActionController::class, 'reopen'])->name('reopen');
        Route::post('/tutup', [TicketActionController::class, 'close'])->name('close');
    });
});
