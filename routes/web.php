<?php
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Registro
Route::get('/registro', [AuthController::class, 'showRegister'])->name('register.show');
Route::post('/registro', [AuthController::class, 'register'])->name('register');

// Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login.show');
Route::post('/login', [AuthController::class, 'login'])->name('login');

// Logout (solo si está autenticado)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/inicio', [App\Http\Controllers\PqrsController::class, 'index'])->name('inicio.index');
Route::post('/inicio', [App\Http\Controllers\PqrsController::class, 'create']);

Route::get('/admin', [App\Http\Controllers\PqrsController::class, 'index_admin'])->name('admin.index');
Route::patch('/admin/{id}/estado', [App\Http\Controllers\PqrsController::class, 'update_state'])->name('pqrs.updateState');
Route::delete('/admin/{id}', [App\Http\Controllers\PqrsController::class, 'destroy'])->name('pqrs.destroy');
Route::get('admin/buscar', [App\Http\Controllers\PqrsController::class, 'buscar_documento'])->name('admin.buscar');


