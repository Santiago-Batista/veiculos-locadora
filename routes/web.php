<?php

use App\Http\Controllers\CarroController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\AluguelController;
use App\Http\Controllers\HomeController;


Route::resource('carros', CarroController::class);
Route::resource('usuarios', UsuarioController::class);
Route::resource('alugueis', AluguelController::class);
Route::get('/', [HomeController::class, 'index']);
