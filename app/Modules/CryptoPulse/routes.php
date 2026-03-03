<?php

use Illuminate\Support\Facades\Route;
use App\Modules\CryptoPulse\Controllers\CryptoController;

Route::prefix('crypto')->group(function () {

    Route::get('/', [CryptoController::class, 'index'])->name('crypto.index');
    Route::get('/fetch', [CryptoController::class, 'fetch'])->name('crypto.fetch');
    Route::post('/search', [CryptoController::class, 'search'])->name('crypto.search');
    Route::get('/sort', [CryptoController::class, 'sort'])->name('crypto.sort');

});