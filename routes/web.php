<?php

use App\Http\Controllers\RisetController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('home'));

Route::prefix('/riset')->name("riset.")->group(function () {
    Route::get('/', [RisetController::class, 'index'])
        ->name('index');
    Route::get('/{slug}', [RisetController::class, 'riset'])
        ->where('slug', '[a-z0-9-]+')
        ->name('show');
});