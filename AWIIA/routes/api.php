<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\HTTP\Controllers\Api\CategoriaController;
use App\HTTP\Controllers\Api\ProductorController;
//Route::get('/user', function (Request $request) {
 //   return $request->user();
//})->middleware('auth:sanctum');

//Declarar rutas de categoria
Route::get('/consultar-todas-categorias', [CategoriaController::class, 'index']);
Route::get('/consultar-una-categoria/{categoria}', [CategoriaController::class, 'show']);
Route::post('/guardar-categoria', [CategoriaController::class, 'store']);
Route::put('/actualizar-categoria/{categoria}', [CategoriaController::class, 'update']);
Route::delete('/eliminar-categoria/{categoria}', [CategoriaController::class, 'destroy']);

//Declarar las rutas de producto

Route::get('/consultar-todos-productos', [ProductorController::class, 'index']);
Route::get('/consultar-un-producto/{producto}', [ProductorController::class, 'show']);
Route::post('/guardar-producto', [ProductorController::class, 'store']);
Route::put('/actualizar-producto/{producto}', [ProductorController::class, 'update']);
Route::delete('/eliminar-producto/{producto}', [ProductorController::class, 'destroy']);
