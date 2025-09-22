<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GestorCurricularController;
use App\Http\Controllers\DisenoController;
use App\Http\Controllers\CompetenciaController;
use App\Http\Controllers\RapController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/gestor-curricular', [GestorCurricularController::class, 'index'])->name('gestor-curricular');
Route::get('/disenos', [DisenoController::class, 'index'])->name('disenos.index');
Route::get('/competencias', [CompetenciaController::class, 'index'])->name('competencias.index');
Route::get('/raps', [RapController::class, 'index'])->name('raps.index');

// Import routes for competencias
Route::post('/gestor-curricular/import-competencias', [GestorCurricularController::class, 'importCompetencias'])->name('import.competencias');
Route::post('/gestor-curricular/truncate-competencias', [GestorCurricularController::class, 'truncateCompetencias'])->name('truncate.competencias');
