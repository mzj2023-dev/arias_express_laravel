<?php

use App\Http\Controllers\AriasExpressController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'mostrarLogin'])->name('login');
Route::post('/login', [AuthController::class, 'iniciarSesion']);
Route::post('/logout', [AuthController::class, 'cerrarSesion'])->name('logout');

Route::get('/', [AriasExpressController::class, 'inicio']);
Route::get('/entregas', [AriasExpressController::class, 'entregas']);
Route::post('/entregas', [AriasExpressController::class, 'guardarEntrega']);
Route::post('/entregas/{id}/estado', [AriasExpressController::class, 'actualizarEstadoEntrega']);

Route::get('/rutas', [AriasExpressController::class, 'rutas'])->name('rutas.index');
Route::post('/rutas', [AriasExpressController::class, 'guardarRuta'])->name('rutas.guardar');
Route::post('/rutas/{id}/asignar-paquete', [AriasExpressController::class, 'asignarPaqueteRuta'])->name('rutas.asignarPaquete');
Route::post('/rutas/{id}/asignar-mensajero', [AriasExpressController::class, 'asignarMensajeroRuta'])->name('rutas.asignarMensajero');

Route::get('/usuarios', [AriasExpressController::class, 'usuarios'])->name('usuarios.index');
Route::post('/usuarios', [AriasExpressController::class, 'guardarUsuario'])->name('usuarios.guardar');
Route::post('/usuarios/{id}/estado', [AriasExpressController::class, 'cambiarEstadoUsuario'])->name('usuarios.estado');

Route::get('/perfil', [AriasExpressController::class, 'perfil'])->name('perfil.index');
Route::post('/perfil/datos', [AriasExpressController::class, 'actualizarPerfil'])->name('perfil.datos');
Route::post('/perfil/password', [AriasExpressController::class, 'cambiarPassword'])->name('perfil.password');

Route::get('/historial', [AriasExpressController::class, 'historial'])->name('historial.index');

Route::get('/reportes', [AriasExpressController::class, 'reportes'])->name('reportes.index');
Route::get('/reportes/exportar-csv', [AriasExpressController::class, 'exportarReportesCsv'])->name('reportes.csv');