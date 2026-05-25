<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IncidenciaController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Models\Incidencia;


// LOGIN
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// REGISTRO
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

// LOGOUT
Route::post('/logout', [AuthController::class, 'logout']);

// RUTAS PROTEGIDAS
Route::middleware('auth')->group(function () {

// USUARIOS
Route::get('/usuarios', [UserController::class, 'index']);
Route::get('/usuarios/{id}/password', [UserController::class, 'editPassword']);
Route::put('/usuarios/{id}/password', [UserController::class, 'updatePassword']);

    // DASHBOARD (con datos reales)
    Route::get('/', function () {

        $total = Incidencia::count();
        $abiertas = Incidencia::where('estado', 'abierta')->count();
        $enProceso = Incidencia::where('estado', 'en_proceso')->count();
        $resueltas = Incidencia::where('estado', 'resuelta')->count();

        return view('dashboard', compact(
            'total',
            'abiertas',
            'enProceso',
            'resueltas'
        ));
    });

    // INCIDENCIAS
    Route::get('/incidencias', [IncidenciaController::class, 'index']);
    Route::get('/incidencias/create', [IncidenciaController::class, 'create']);
    Route::post('/incidencias', [IncidenciaController::class, 'store']);

    Route::get('/incidencias/imprimir', [IncidenciaController::class, 'imprimir']);

    Route::get('/incidencias/{id}', [IncidenciaController::class, 'show']);
    Route::get('/incidencias/{id}/edit', [IncidenciaController::class, 'edit']);
    Route::put('/incidencias/{id}', [IncidenciaController::class, 'update']);
    Route::put('/incidencias/{id}/estado', [IncidenciaController::class, 'updateEstado']);
    Route::delete('/incidencias/{id}', [IncidenciaController::class, 'destroy']);

    // REPORTES
    Route::get('/reportes', [IncidenciaController::class, 'reportes']);

    // USUARIOS
    Route::get('/usuarios', [UserController::class, 'index']);

    Route::get('/notificaciones/resumen', function () {
    return response()->json([
        'abiertas'   => \App\Models\Incidencia::where('estado', 'abierta')->count(),
        'en_proceso' => \App\Models\Incidencia::where('estado', 'en_proceso')->count(),
        'altas'      => \App\Models\Incidencia::where('prioridad', 'alta')->where('estado', '!=', 'resuelta')->count(),
        'total_pendientes' => \App\Models\Incidencia::where('estado', '!=', 'resuelta')->count(),
    ]);
});
});





