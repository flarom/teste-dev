<?php

use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MapController;

// root do laravel
Route::get('/', function () {
    return view('welcome');
});

// pagina de contato
Route::get('/contato', [ContactController::class, 'index']);

// mapa
Route::get('/map', [MapController::class, 'index']);

// salvar contato + enviar email
Route::post('/contato', [ContactController::class, 'store'])
    ->name('contact.store');