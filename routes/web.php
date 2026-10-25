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
});

// Autenticación
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Registro público de clientes
Route::get('/registro', [RegistroController::class, 'showRegistro'])->name('registro.create');
Route::post('/registro', [RegistroController::class, 'store'])->name('registro.store');

// Panel y administración (requieren sesión activa)
Route::middleware(['auth'])->group(function () {
    Route::get('/panel', [PanelController::class, 'index'])->name('panel');

    Route::middleware('rol:administrador')->group(function () {
        Route::get('/admin/usuarios', [UsuarioController::class, 'index'])->name('admin.usuarios');
        Route::get('/admin/usuarios/create', [UsuarioController::class, 'create'])->name('admin.usuarios.create');
        Route::post('/admin/usuarios', [UsuarioController::class, 'store'])->name('admin.usuarios.store');
    });
});
