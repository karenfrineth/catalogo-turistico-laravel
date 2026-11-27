<?php

use App\Http\Controllers\ContactoController;
use App\Http\Controllers\DestinoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DestinoController::class, 'index'])->name('destinos.index');
Route::get('/destinos/{slug}', [DestinoController::class, 'show'])->name('destinos.show');
Route::post('/destinos/{slug}/contacto', [ContactoController::class, 'store'])->name('contacto.store');
