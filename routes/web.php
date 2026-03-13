<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FotoController;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\InteraksiController;
use App\Http\Controllers\AuthController;

Route::get('/', [FotoController::class, 'index']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'postLogin']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'postRegister']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::middleware(['auth'])->group(function () {

    Route::get('/home', [FotoController::class, 'index'])->name('home');
    Route::resource('foto', FotoController::class);
    Route::resource('album', AlbumController::class);
    Route::post('/foto/{fotoId}/like', [InteraksiController::class, 'like'])->name('foto.like');
    Route::post('/foto/{fotoId}/komentar', [InteraksiController::class, 'komentar'])->name('foto.komentar');

});