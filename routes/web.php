<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OperacionesController;
use App\Http\Controllers\SaludoController;
use App\Http\Controllers\AdivNumAleatorioController;
use App\Http\Controllers\CalcularFactorialController;
use App\Http\Controllers\PedirNotasController;
use App\Http\Controllers\TablasMultiplicarController;
use App\Http\Controllers\NumerosAleatoriosController;
use App\Http\Controllers\CategoryController;


Route::get('saludo', [SaludoController::class, 'saludar']);

Route::get('suma/{num1}/{sum2}', [OperacionesController::class, 'sumar']);


Route::get('frmcuadratica', [OperacionesController::class, 'frmcuadratica']);
Route::post('cuadratica', [OperacionesController::class, 'cuadratica'])->name('cuadratica.calcular');


Route::get('/adivinar', [AdivNumAleatorioController::class, 'index']);
Route::post('/adivinar', [AdivNumAleatorioController::class, 'verificar'])->name('adivinar.verificar');

Route::get('/factorial', [CalcularFactorialController::class, 'index']);
Route::post('/factorial', [CalcularFactorialController::class, 'calculate'])->name('factorial.calculate');

Route::get('/notas', [PedirNotasController::class, 'index']);
Route::post('/notas', [PedirNotasController::class, 'verificar'])->name('notas.verificar');

Route::get('/tabla', [TablasMultiplicarController::class, 'index']);
Route::post('/tabla', [TablasMultiplicarController::class, 'mostrar'])->name('tabla.mostrar');

Route::get('/numeros', [NumerosAleatoriosController::class, 'index']);

Route::get('categories', [CategoryController::class, 'index'])->name('categories.index' );
Route::get('Category/create', [CategoryController::class, 'create'])->name('category.create');
Route::post('Category/store', [CategoryController::class, 'store'])->name('category.store');
Route::get('category/{category}', [CategoryController::class, 'show'])->name('category.show');
Route::put('Category/{category}', [CategoryController::class, 'update'])->name('category.update');
Route::delete('Category/{category}', [CategoryController::class, 'destroy'])->name('category.destroy');
Route::get('Category/{Category}/editar', [CategoryController::class, 'edit'])->name('category.edit');
