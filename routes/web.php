<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JenisAlatController;
use App\Http\Controllers\AlatController;
use App\Http\Controllers\TransaksiPenggunaanController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::resource('jenis', JenisAlatController::class);
Route::resource('alat', AlatController::class);
Route::resource('transaksi', TransaksiPenggunaanController::class);