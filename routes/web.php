<?php

use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::get('/',[\App\Http\Controllers\TimeController::Class,'paginaInicial']);
Route::get('/cadastrar',[\App\Http\Controllers\TimeController::Class,'cad']);
Route::get('/cad/salvar',[\App\Http\Controllers\TimeController::Class,'inserir']);
Route::get('/consultar',[\App\Http\Controllers\TimeController::Class,'consultar']);
Route::get('/editar/{id}',[\App\Http\Controllers\TimeController::Class,'editar']);
Route::get('/atualizar/{id}',[\App\Http\Controllers\TimeController::Class,'atualizar']);
Route::get('/excluir/{id}',[\App\Http\Controllers\TimeController::Class,'excluir']);

Route::get('/cadastrarPartida',[\App\Http\Controllers\PartidaController::Class,'cadastrarPartida']);
Route::get('/cadastrar/salvar',[\App\Http\Controllers\PartidaController::Class,'inserirPartida']);
Route::get('/consultarPartida',[\App\Http\Controllers\PartidaController::Class,'consultarPartida']);
Route::get('/editarPartida/{id}',[\App\Http\Controllers\PartidaController::Class,'editarPartida']);
Route::get('/atualizarPartida/{id}',[\App\Http\Controllers\PartidaController::Class,'atualizarPartida']);
Route::get('/excluirPartida/{id}',[\App\Http\Controllers\PartidaController::Class,'excluirPartida']);

