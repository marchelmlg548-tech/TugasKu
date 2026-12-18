<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/tugas');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'role:admin,user'])->group(function () {
    Route::get('/tugas', [TaskController::class, 'index'])->name('tugas.index');
    Route::get('/tugas/create', [TaskController::class, 'create'])->name('tugas.create');
    Route::post('/tugas', [TaskController::class, 'store'])->name('tugas.store');
    Route::get('/tugas/{task}/edit', [TaskController::class, 'edit'])->name('tugas.edit');
    Route::put('/tugas/{task}', [TaskController::class, 'update'])->name('tugas.update');
    Route::delete('/tugas/{task}', [TaskController::class, 'destroy'])->name('tugas.destroy');
    Route::patch('/tugas/{task}/selesai', [TaskController::class, 'toggle'])->name('tugas.selesai');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/pengguna', [PenggunaController::class, 'index'])->name('admin.pengguna.index');
    Route::delete('/admin/pengguna/{user}', [PenggunaController::class, 'destroy'])->name('admin.pengguna.destroy');
});
