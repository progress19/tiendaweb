<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActividadController;
use App\Http\Controllers\PaqueteController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\LocalizationController;

// Rutas para paquetes (sin CSRF)
Route::prefix('paquetes')->group(function () {
    Route::get('/', [PaqueteController::class, 'index']);
    Route::get('/{id}', [PaqueteController::class, 'show']);
    Route::get('/tipo/{tipo}', [PaqueteController::class, 'porTipo']);
});

// Rutas para actividades (sin CSRF) - mantenidas por compatibilidad
Route::prefix('actividades')->group(function () {
    Route::get('/', [ActividadController::class, 'index']);
    Route::get('/{id}', [ActividadController::class, 'show']);
    Route::get('/dificultad/{dificultad}', [ActividadController::class, 'porDificultad']);
});

// Rutas para reservas (sin CSRF)
Route::prefix('reservas')->group(function () {
    Route::get('/', [ReservaController::class, 'index']);
    Route::post('/', [ReservaController::class, 'store']);
    Route::get('/{id}', [ReservaController::class, 'show']);
    Route::patch('/{id}/estado', [ReservaController::class, 'updateEstado']);
    Route::patch('/{id}/pago', [ReservaController::class, 'confirmarPago']);
    Route::post('/verificar-disponibilidad', [ReservaController::class, 'verificarDisponibilidad']);
    Route::get('/fecha/{fecha}', [ReservaController::class, 'reservasPorFecha']);
    Route::get('/estadisticas/general', [ReservaController::class, 'estadisticas']);
});

// Ruta para configuración
Route::get('/config/texto-checkout', [PaqueteController::class, 'getTextoCheckout']);

// Rutas para localización/idiomas
Route::prefix('localization')->group(function () {
    Route::get('/translations/{locale?}', [LocalizationController::class, 'getTranslations']);
    Route::post('/set-locale', [LocalizationController::class, 'setLocale']);
    Route::get('/current-locale', [LocalizationController::class, 'getCurrentLocale']);
});