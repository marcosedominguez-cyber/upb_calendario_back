<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CarreraController;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\UsuarioController;
use App\Http\Controllers\Api\ModuloController;
use App\Http\Controllers\Api\MateriaController;
use App\Http\Controllers\Api\DocumentoController;
use App\Http\Controllers\Api\InscripcioneController;
use App\Http\Controllers\Api\HorarioMateriumController;
use App\Http\Controllers\Api\CalendarioController;
use App\Http\Controllers\Api\EventosCalendarioController;
use App\Http\Controllers\Api\PlanEstudioController;
use App\Http\Controllers\Api\PlanEstudioMateriumController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('carreras', CarreraController::class);
Route::apiResource('admins', AdminController::class);
Route::apiResource('usuarios', UsuarioController::class);
Route::apiResource('modulos', ModuloController::class);
Route::apiResource('materias', MateriaController::class);
Route::apiResource('documentos', DocumentoController::class);
Route::apiResource('inscripciones', InscripcioneController::class);
Route::apiResource('horario-materia', HorarioMateriumController::class);
Route::apiResource('calendarios', CalendarioController::class);
Route::apiResource('eventos-calendarios', EventosCalendarioController::class);
Route::apiResource('plan-estudios', PlanEstudioController::class);
Route::apiResource('plan-estudio-materia', PlanEstudioMateriumController::class);