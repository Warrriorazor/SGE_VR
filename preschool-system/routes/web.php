<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\DocenteDashboardController;
use App\Http\Controllers\SecretariaDashboardController;
use App\Http\Controllers\RepresentanteDashboardController;
use App\Http\Controllers\EstudianteController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Ruta principal
Route::get('/', function () {
    return view('welcome');
});

// Ruta del dashboard general
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Redirección después del login
Route::get('/redirect-after-login', [AuthController::class, 'redirectAfterLogin'])
    ->middleware('auth')
    ->name('redirect.after.login');

// Rutas protegidas por roles
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
});

Route::middleware(['auth', 'docente'])->prefix('docente')->name('docente.')->group(function () {
    Route::get('/dashboard', [DocenteDashboardController::class, 'index'])->name('dashboard');
});

Route::middleware(['auth', 'secretaria'])->prefix('secretaria')->name('secretaria.')->group(function () {
    Route::get('/dashboard', [SecretariaDashboardController::class, 'index'])->name('dashboard');
});

Route::middleware(['auth', 'representante'])->prefix('representante')->name('representante.')->group(function () {
    Route::get('/dashboard', [RepresentanteDashboardController::class, 'index'])->name('dashboard');
});

// Rutas de Estudiantes (protegidas por roles admin y secretaria)
Route::middleware(['auth'])->group(function () {
    Route::resource('estudiantes', EstudianteController::class);
});

// Rutas de perfil
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Rutas de autenticación
require __DIR__.'/auth.php';

