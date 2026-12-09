<?php

use App\Http\Controllers\MediaItemController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [MediaItemController::class, 'index'])->name('media.index');
Route::get('/media/create', [MediaItemController::class, 'create'])->name('media.create');
Route::post('/media', [MediaItemController::class, 'store'])->name('media.store');