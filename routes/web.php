<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\TarefaController;
use Illuminate\Support\Facades\Route;



Route::get('/',                [TarefaController::class, 'index'])->name('tarefa.index');
Route::get('/tarefa/create',         [TarefaController::class, 'create'])->name('tarefa.create');
Route::post('/tarefa',               [TarefaController::class, 'store'])->name('tarefa.store');
Route::get('/tarefa/{id}/view',      [TarefaController::class, 'view'])->name('tarefa.view');
Route::post('/tarefa/{id}/update',   [TarefaController::class, 'update'])->name('tarefa.update');
Route::get('/tarefa/{id}/destroy',   [TarefaController::class, 'destroy'])->name('tarefa.destroy');
Route::get('/tarefa/search',         [TarefaController::class, 'search'])->name('tarefa.search');


Route::get('/categoria',                	[CategoriaController::class, 'index'])->name('categoria.index');
Route::get('/categoria/create',         	[CategoriaController::class, 'create'])->name('categoria.create');
Route::post('/categoria',               	[CategoriaController::class, 'store'])->name('categoria.store');
Route::get('/categoria/{id}/view',      	[CategoriaController::class, 'view'])->name('categoria.view');
Route::post('/categoria/{id}/update',  [CategoriaController::class, 'update'])->name('categoria.update');
Route::get('/categoria/{id}/destroy',   [CategoriaController::class, 'destroy'])->name('categoria.destroy');
Route::get('/categoria/search',         	[CategoriaController::class, 'search'])->name('categoria.search');





