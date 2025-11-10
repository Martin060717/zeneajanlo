<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlbumController;

// Route::get('/', function () {
//     return view('welcome');
// });


Route::get("/", [AlbumController::class, 'index'])->name('albums.index');
Route::get("album/{genre}", [AlbumController::class, 'genre'])->name('albums.genre');
Route::get("albums/{id}", [AlbumController::class, 'show'])->name('albums.show');
