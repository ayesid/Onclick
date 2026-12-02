<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\CanchaController;
use App\Http\Controllers\CentroDeportivoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReservaController;
use Illuminate\Support\Facades\Route;

// Rutas públicas
Route::get('/', [HomeController::class, 'homes'])->name('homes');
Route::get('/homes', [HomeController::class, 'homes']);
Route::get('/Nosotros', [HomeController::class, 'nowelcome'])->name('nowelcome');
Route::get('/Serwelcome', [HomeController::class, 'seservicios'])->name('seservicios');
Route::get('/centroDeportivo/listarwel', [CentroDeportivoController::class, 'listaCentrosDeportivosWelcome'])
    ->name('listaCentrosDeportivosWelcome');
Route::get('/CanchaUser', [CanchaController::class, 'CanchasUser'])->name('CanchaUser');

require __DIR__.'/auth.php';

// Rutas autenticadas (Usuario / Cliente y Administrador)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return auth()->user()?->isAdministrador()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('home');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Portal Cliente
    Route::get('/home', [HomeController::class, 'home'])->name('home');
    Route::get('/Nosotros/cliente', [HomeController::class, 'Nosotros'])->name('Nosotros');
    Route::get('/Servicios', [HomeController::class, 'Servicios'])->name('Servicios');
    Route::get('/centroDeportivo/listaruser', [CentroDeportivoController::class, 'listaCentrosDeportivosuser'])
        ->name('listaCentrosDeportivosuser');
    Route::get('/listaCancha', [CanchaController::class, 'listarCanchas'])->name('listarCancha');

    // Reservas Cliente
    Route::get('/canchas/{cancha}/disponibilidad', [ReservaController::class, 'disponibilidadPorCancha'])->name('canchas.disponibilidad');
    Route::get('/reservas/listar', [ReservaController::class, 'listaReservas'])->name('Reservas.listar');
    Route::get('/reservas/create/{cancha_id}', [ReservaController::class, 'disponibilidad'])->name('reservas.create');
    Route::post('/reservas', [ReservaController::class, 'store'])->name('reservas.store');
    Route::post('/reservas/{id}/simular-pago', [ReservaController::class, 'simularPago'])->name('reservas.simularPago');
    Route::get('/reservas/{id}/comprobante', [ReservaController::class, 'comprobante'])->name('reservas.comprobante');
    Route::patch('/reservas/{id}/cancelar', [ReservaController::class, 'cancelar'])->name('reservas.cancelar');
    Route::delete('/reservas/{id}', [ReservaController::class, 'destroy'])->name('reservas.destroy');
    Route::get('/reservas/disponibilidad', [ReservaController::class, 'getDisponibilidad'])->name('reservas.disponibilidad');
    Route::get('/reservas/eventos', [ReservaController::class, 'getReservas'])->name('reservas.getReservas');
});

// Rutas exclusivas de Administrador (blindaje ISO 27001 con middleware role:Administrador)
Route::middleware(['auth', 'role:Administrador'])->group(function () {
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/reservas', [AdminDashboardController::class, 'reservas'])->name('reservas.index');
        Route::post('/reservas', [AdminDashboardController::class, 'storeReservaManual'])->name('reservas.store');
        Route::patch('/reservas/{id}/cancelar', [AdminDashboardController::class, 'cancelarReserva'])->name('reservas.cancelar');

        Route::get('/pagos', [AdminDashboardController::class, 'pagos'])->name('pagos.index');
        Route::patch('/pagos/{id}', [AdminDashboardController::class, 'updatePago'])->name('pagos.update');

        Route::get('/usuarios', [AdminDashboardController::class, 'usuarios'])->name('usuarios.index');
        Route::patch('/usuarios/{id}/rol', [AdminDashboardController::class, 'updateUsuarioRol'])->name('usuarios.rol');
        Route::patch('/usuarios/{id}/estado', [AdminDashboardController::class, 'toggleUsuarioEstado'])->name('usuarios.estado');

        Route::patch('/centros-deportivos/{id}/estado', [CentroDeportivoController::class, 'toggleEstado'])
            ->name('centros.toggle');
        Route::patch('/canchas/{id}/estado', [CanchaController::class, 'toggleEstado'])
            ->name('canchas.toggle');
    });

    // Gestión de Sedes (Centros Deportivos)
    Route::get('/centroDeportivo/listar', [CentroDeportivoController::class, 'listaCentrosDeportivos'])->name('centroDeportivo.listar');
    Route::get('/centroDeportivo/create', [CentroDeportivoController::class, 'create'])->name('centroDeportivo.create');
    Route::post('/centroDeportivo/store', [CentroDeportivoController::class, 'store'])->name('centroDeportivo.store');
    Route::get('/centroDeportivo/{centroDeportivo}/editar', [CentroDeportivoController::class, 'edit'])->name('centroDeportivo.edit');
    Route::put('/centroDeportivo/{centroDeportivo}', [CentroDeportivoController::class, 'update'])->name('centroDeportivo.update');
    Route::delete('/centroDeportivo/{centroDeportivo}', [CentroDeportivoController::class, 'destroy'])->name('centroDeportivo.destroy');

    // Gestión de Canchas
    Route::get('/canchas', [CanchaController::class, 'listar'])->name('canchas.listar');
    Route::get('/canchas/create', [CanchaController::class, 'create'])->name('canchas.create');
    Route::post('/canchas/store', [CanchaController::class, 'store'])->name('canchas.store');
    Route::get('/canchas/{cancha}/editar', [CanchaController::class, 'edit'])->name('canchas.edit');
    Route::put('/canchas/{cancha}', [CanchaController::class, 'update'])->name('canchas.update');
    Route::delete('/canchas/{cancha}', [CanchaController::class, 'destroy'])->name('canchas.destroy');
});
