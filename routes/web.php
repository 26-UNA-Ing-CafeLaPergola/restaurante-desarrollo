<?php

use App\Http\Controllers\Admin\UsuarioController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegistroController;
use App\Http\Controllers\Cliente\ClienteController;
use App\Http\Controllers\PanelController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/registro', [RegistroController::class, 'showRegistro'])->name('registro.create');
Route::post('/registro', [RegistroController::class, 'store'])->name('registro.store');

Route::middleware(['auth', 'activo'])->group(function () {
    Route::get('/panel', [PanelController::class, 'index'])->name('panel');

    Route::middleware('rol:cliente,mesero,cocina')->group(function () {
        Route::get('/mi-cuenta', [ClienteController::class, 'inicio'])->name('cliente.inicio');
        Route::get('/mi-cuenta/perfil', [ClienteController::class, 'perfil'])->name('cliente.perfil');
        Route::get('/mi-cuenta/editar', [ClienteController::class, 'editarForm'])->name('cliente.editar');
        Route::put('/mi-cuenta/editar', [ClienteController::class, 'actualizar'])->name('cliente.actualizar');
        Route::put('/mi-cuenta/contrasena', [ClienteController::class, 'cambiarPassword'])->name('cliente.contrasena');
    });

    Route::middleware('rol:administrador')->group(function () {
        Route::get('/admin/usuarios', [UsuarioController::class, 'index'])->name('admin.usuarios');
        Route::get('/admin/usuarios/exportar', [UsuarioController::class, 'exportar'])->name('admin.usuarios.exportar');
        Route::get('/admin/usuarios/create', [UsuarioController::class, 'create'])->name('admin.usuarios.create');
        Route::post('/admin/usuarios', [UsuarioController::class, 'store'])->name('admin.usuarios.store');
        Route::get('/admin/usuarios/{usuario}/edit', [UsuarioController::class, 'edit'])->name('admin.usuarios.edit');
        Route::put('/admin/usuarios/{usuario}', [UsuarioController::class, 'update'])->name('admin.usuarios.update');
        Route::patch('/admin/usuarios/{usuario}/estado', [UsuarioController::class, 'cambiarEstado'])->name('admin.usuarios.estado');
        Route::patch('/admin/usuarios/{usuario}/desbloquear', [UsuarioController::class, 'desbloquear'])->name('admin.usuarios.desbloquear');
        Route::delete('/admin/usuarios/{usuario}', [UsuarioController::class, 'destroy'])->name('admin.usuarios.destroy');
    });
});
