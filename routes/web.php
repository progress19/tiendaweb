<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActividadController;
use App\Http\Controllers\ReservaController;

Route::get('/', function () {
    return view('welcome');
});

// Rutas para actividades
Route::prefix('api/actividades')->group(function () {
    Route::get('/', [ActividadController::class, 'index']);
    Route::get('/{id}', [ActividadController::class, 'show']);
    Route::get('/dificultad/{dificultad}', [ActividadController::class, 'porDificultad']);
});

// Ruta para configuración
Route::get('/api/config/texto-checkout', [ActividadController::class, 'getTextoCheckout']);

// Ruta de prueba para verificar conexión a la base de datos
Route::get('/test-db', function () {
    try {
        // Probar conexión básica
        $pdo = DB::connection('eucatigre')->getPdo();
        
        // Probar consulta simple
        $actividades = DB::connection('eucatigre')->table('actividades')->count();
        
        return response()->json([
            'status' => 'success',
            'message' => 'Conexión exitosa a la base de datos eucatigre',
            'total_actividades' => $actividades,
            'connection_info' => [
                'driver' => $pdo->getAttribute(PDO::ATTR_DRIVER_NAME),
                'server_version' => $pdo->getAttribute(PDO::ATTR_SERVER_VERSION)
            ]
        ]);
    } catch (Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage()
        ], 500);
    }
});

// Vista para mostrar actividades
Route::get('/actividades', [ActividadController::class, 'vista']);

// Rutas para reservas
Route::prefix('api/reservas')->group(function () {
    Route::get('/', [ReservaController::class, 'index']);
    Route::post('/', [ReservaController::class, 'store']);
    Route::get('/{id}', [ReservaController::class, 'show']);
    Route::patch('/{id}/estado', [ReservaController::class, 'updateEstado']);
    Route::patch('/{id}/pago', [ReservaController::class, 'confirmarPago']);
    Route::post('/verificar-disponibilidad', [ReservaController::class, 'verificarDisponibilidad']);
    Route::get('/fecha/{fecha}', [ReservaController::class, 'reservasPorFecha']);
    Route::get('/estadisticas/general', [ReservaController::class, 'estadisticas']);
});
