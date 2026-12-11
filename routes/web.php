<?php

use App\Http\Controllers\MediaItemController;
use App\Http\Controllers\MediaLogController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [MediaItemController::class, 'index'])->name('media.index');
Route::get('/media/create', [MediaItemController::class, 'create'])->name('media.create');
Route::post('/media', [MediaItemController::class, 'store'])->name('media.store');
Route::get('/media/{media}', [MediaItemController::class, 'show'])->name('media.show');
Route::get('/media/{media}/edit', [MediaItemController::class, 'edit'])->name('media.edit');
Route::put('/media/{media}', [MediaItemController::class, 'update'])->name('media.update');
Route::delete('/media/{media}', [MediaItemController::class, 'destroy'])->name('media.destroy');

Route::post('/media/{media}/logs', [MediaLogController::class, 'store'])->name('media.logs.store');
Route::delete('/media-logs/{log}', [MediaLogController::class, 'destroy'])->name('media.logs.destroy');
