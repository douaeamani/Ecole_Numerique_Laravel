<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\SupervisionController;

// Redirection racine
Route::get('/', function () {
    return redirect('/login');
});

// Routes Auth
Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout',[AuthController::class, 'logout'])->name('logout');

// Routes Professeur
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard',             [TaskController::class, 'index'])->name('dashboard');
    Route::post('/tasks',                [TaskController::class, 'store'])->name('tasks.store');
    Route::put('/tasks/{task}',          [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('/tasks/{task}',       [TaskController::class, 'destroy'])->name('tasks.destroy');
    Route::patch('/tasks/{task}/status', [TaskController::class, 'updateStatus'])->name('tasks.status');
});

// Routes Directeur
Route::middleware(['auth'])->group(function () {
    Route::get('/supervision',           [SupervisionController::class, 'index'])->name('supervision');
    Route::get('/supervision/prof/{id}', [SupervisionController::class, 'showProf'])->name('supervision.prof');
    Route::post('/profs',                [SupervisionController::class, 'storeProf'])->name('profs.store');
    Route::delete('/profs/{id}',         [SupervisionController::class, 'destroyProf'])->name('profs.destroy');
    Route::post('/profs/{id}/tasks',     [SupervisionController::class, 'storeTask'])->name('profs.tasks.store');
    Route::delete('/tasks/{id}/admin',   [SupervisionController::class, 'destroyTask'])->name('profs.tasks.destroy');
});