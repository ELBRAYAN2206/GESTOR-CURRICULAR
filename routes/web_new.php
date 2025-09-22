<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GestorCurricularController;
use App\Http\Controllers\DisenoController;
use App\Http\Controllers\CompetenciaController;
use App\Http\Controllers\RapController;
use App\Http\Controllers\GestorCurricular\GestorCurricula;
use App\Http\Controllers\GestorCurricular\Tablas\ControladorTablas;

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

// Main curriculum management routes
Route::prefix('gestor-curricula')->name('gestor-curricula.')->group(function () {
    Route::get('/', [GestorCurricula::class, 'index'])->name('dashboard');
    Route::get('/overview', [GestorCurricula::class, 'overview'])->name('overview');
    Route::get('/programa/{codigoPrograma}', [GestorCurricula::class, 'programaDetail'])->name('programa-detail');
    Route::get('/reports', [GestorCurricula::class, 'reports'])->name('reports');
    Route::get('/sync', [GestorCurricula::class, 'sync'])->name('sync');
    Route::get('/export', [GestorCurricula::class, 'export'])->name('export');
});

// Table management routes
Route::prefix('tablas')->name('tablas.')->group(function () {
    Route::get('/', [ControladorTablas::class, 'index'])->name('index');
    Route::get('/{tableName}', [ControladorTablas::class, 'show'])->name('show');
    Route::get('/{tableName}/create', [ControladorTablas::class, 'create'])->name('create');
    Route::post('/{tableName}', [ControladorTablas::class, 'store'])->name('store');
    Route::get('/{tableName}/{id}/edit', [ControladorTablas::class, 'edit'])->name('edit');
    Route::put('/{tableName}/{id}', [ControladorTablas::class, 'update'])->name('update');
    Route::delete('/{tableName}/{id}', [ControladorTablas::class, 'destroy'])->name('destroy');
    Route::get('/{tableName}/search', [ControladorTablas::class, 'search'])->name('search');
    Route::get('/{tableName}/export', [ControladorTablas::class, 'export'])->name('export');
});
