<?php

use Illuminate\Support\Facades\Route; 
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PratoController;
use App\Http\Controllers\AlimentoController;
use App\Http\Controllers\AvaliacaoController;

Route::get('/registro', function () {
    return view('registro.registro');
});

Route::get('/', function () {
    return view('auth.login'); 
});

Route::post('/login', [AuthController::class, 'login'])->name('login');

// rota da dashboard
Route::get('/dashboard', function () {
    return view('dashboard.index');
})->name('dashboard');

Route::resource('pratos', PratoController::class);
Route::resource('alimentos', AlimentoController::class);
Route::resource('avaliacoes', AvaliacaoController::class);
Route::get('/menu', [PratoController::class, 'menu'])->name('pratos.menu');




Route::post('/clientes', [ClienteController::class, 'store'])->name('clientes.store');
Route::get('/clientes', [ClienteController::class, 'index'])->name('clientes.index');
