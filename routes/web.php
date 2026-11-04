<?php

use App\Http\Controllers\Admin\UsuarioController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegistroController;
use App\Http\Controllers\PanelController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Aquí se registran las rutas web de autenticación y del panel.
|
*/

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Autenticación
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Registro público de clientes
Route::get('/registro', [RegistroController::class, 'showRegistro'])->name('registro.create');
Route::post('/registro', [RegistroController::class, 'store'])->name('registro.store');

// Panel y administración (requieren sesión activa)
Route::middleware(['auth', 'activo'])->group(function () {
    Route::get('/panel', [PanelController::class, 'index'])->name('panel');

    Route::get('/mi-cuenta', function () {
        abort_unless(auth()->user()->rol === 'cliente', 403);
        return view('cliente.inicio', ['user' => auth()->user()]);
    })->name('cliente.inicio');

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
