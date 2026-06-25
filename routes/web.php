<?php

use Illuminate\Support\Facades\Route;
// IMPORTACIONES DE LOS CONTROLADORES: Con esto Laravel ya sabe dónde encontrarlos
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EquipoController;
use App\Http\Controllers\SolicitanteController;
use App\Http\Controllers\PrestamoController;

// 1. Ruta de la página principal (Dashboard)
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// 2. Rutas automáticas para los CRUDs usando Resource
Route::resource('equipos', EquipoController::class);
Route::resource('solicitantes', SolicitanteController::class);
Route::resource('prestamos', PrestamoController::class);

// 3. Ruta personalizada para procesar la devolución de equipos
Route::put('prestamos/{id}/devolver', [PrestamoController::class, 'devolver'])->name('prestamos.devolver');