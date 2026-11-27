<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::resource('/actor','App\Http\Controllers\ActorController');
Route::get('/actor/eliminar/{x}','App\Http\Controllers\ActorController@verEliminar');
Route::resource('/director','App\Http\Controllers\DirectorController');
Route::get('/director/eliminar/{x}','App\Http\Controllers\DirectorController@verEliminar');
Route::resource('/pelicula','App\Http\Controllers\PeliculaController');
Route::get('/pelicula/eliminar/{x}','App\Http\Controllers\PeliculaController@verEliminar');
Route::resource('/reparto','App\Http\Controllers\RepartoController');
Route::get('/reparto/eliminar/{x}','App\Http\Controllers\RepartoController@verEliminar');