<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DiagnoseController;

Route::get('/', [PageController::class, 'home'])->name('home');

Route::middleware('guest')->group(function () {
  Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
  Route::post('/login', [AuthController::class, 'login'])->name('login.process');
  Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
  Route::post('/register', [AuthController::class, 'register'])->name('register.process');
});

Route::middleware('auth')->group(function () {
  Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

  // Diagnosa Route
  Route::get('/diagnosa', [PageController::class, 'diagnose'])->name('diagnosa');
  Route::post('/diagnosa/process', [DiagnoseController::class, 'diagnoseProcess'])->name('diagnosa.process');
  Route::get('/diagnosa/result/{id}', [DiagnoseController::class, 'result'])->name('diagnosa.result');

  Route::get('/history', [PageController::class, 'history'])->name('history');
});
