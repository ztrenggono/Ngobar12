<?php

use App\Http\Controllers\MuridController;
use App\Http\Controllers\RayonController;
use App\Http\Controllers\RombelController;
use Illuminate\Support\Facades\Route;

// Daftar URL aplikasi: "/" langsung nampilin daftar murid, sisanya route CRUD standar.
Route::get('/', [MuridController::class, 'index'])->name('home');
Route::resource('murids', MuridController::class);
Route::resource('rombels', RombelController::class);
Route::resource('rayons', RayonController::class);
