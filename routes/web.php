<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/inicio', [App\Http\Controllers\PqrsController::class, 'index']);
Route::post('/inicio', [App\Http\Controllers\PqrsController::class, 'create']);
Route::get('/admin', [App\Http\Controllers\PqrsController::class, 'index_admin'])->name('admin.index');
Route::patch('/admin/{id}/estado', [App\Http\Controllers\PqrsController::class, 'update_state'])->name('pqrs.updateState');
Route::delete('/admin/{id}', [App\Http\Controllers\PqrsController::class, 'destroy'])->name('pqrs.destroy');
Route::get('admin/buscar', [App\Http\Controllers\PqrsController::class, 'buscar_documento'])->name('admin.buscar'); 
