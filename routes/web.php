<?php

use App\Http\Controllers\CursoController;

Route::get('/cursos', [CursoController::class, 'index']);
Route::get('/cursos/create', [CursoController::class, 'create']);
Route::post('/cursos', [CursoController::class, 'store']);
Route::get('/cursos/{id}/edit', [CursoController::class, 'edit']);
Route::post('/cursos/{id}', [CursoController::class, 'update']);
Route::get('/cursos/{id}/delete', [CursoController::class, 'destroy']);

#Listar cursos http://localhost:8000/cursos
#Crear curso http://localhost:8000/cursos/create
#Editar /cursos/{id}/edit
#Eliminar /cursos/{id}/delete