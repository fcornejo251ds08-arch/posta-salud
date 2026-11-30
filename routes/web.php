<?php

use App\Http\Controllers\PacienteController;
use App\Http\Controllers\SesionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('inicio');
})->name('inicio');

Route::resource('pacientes', PacienteController::class);

Route::get('/login', [SesionController::class, 'create'])->name('login');
Route::post('/login', [SesionController::class, 'store'])->name('login.store');
Route::post('/logout', [SesionController::class, 'destroy'])->name('logout');