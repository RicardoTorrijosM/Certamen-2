<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\PanelWebController;
use App\Http\Controllers\Web\RifaWebController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth:web')->group(function () {
    Route::get('/panel', [PanelWebController::class, 'index'])->name('panel.index');
    Route::get('/panel/reserva', [PanelWebController::class, 'reserva'])->name('panel.reserva');
    Route::post('/panel/reserva', [PanelWebController::class, 'actualizarReserva'])->name('panel.reserva.post');
    Route::get('/panel/buscar', [PanelWebController::class, 'buscar'])->name('panel.buscar');
    Route::get('/panel/comprobantes', [PanelWebController::class, 'comprobantes'])->name('panel.comprobantes');
    Route::post('/panel/comprobantes', [PanelWebController::class, 'subirComprobante'])->name('panel.comprobantes.post');

    Route::get('/rifa', [RifaWebController::class, 'index'])->name('rifa.index');
    Route::post('/rifa', [RifaWebController::class, 'store'])->name('rifa.store');
    Route::post('/rifa/sortear', [RifaWebController::class, 'sortear'])->name('rifa.sortear');
    Route::delete('/rifa/{id}', [RifaWebController::class, 'destroy'])->name('rifa.destroy');
});