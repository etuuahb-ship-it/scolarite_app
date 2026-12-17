<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClasseController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'show'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

Route::middleware('auth')->group(function () {
    Route::view('/', 'maquette.dashboard')->name('dashboard');
    foreach (['modules', 'importation', 'validation', 'exportation', 'profil'] as $page) {
        Route::view("/$page", "maquette.$page")->name($page);
    }

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/data', [GradeController::class, 'index']);
    Route::patch('/data/students/{student:matricule}', [GradeController::class, 'update']);
    Route::post('/data/imports', [GradeController::class, 'import']);
    Route::get('/avatar/{user}', [AuthController::class, 'showAvatar']);
    Route::post('/data/avatar', [AuthController::class, 'avatar']);

    Route::middleware('role:admin,scolarite')->group(function () {
        // Écriture sur classes et étudiants — déclarée AVANT la lecture : /classes/create ne doit pas être pris pour {classe}
        Route::resource('classes', ClasseController::class)->parameters(['classes' => 'classe'])->except(['index', 'show']);
        Route::resource('etudiants', EtudiantController::class)->except(['index', 'show']);

        Route::post('/data/modules', [ModuleController::class, 'store']);
        Route::put('/data/modules/{module:code}', [ModuleController::class, 'update']);
        Route::delete('/data/modules/{module:code}', [ModuleController::class, 'destroy']);
        Route::post('/data/students', [GradeController::class, 'store']);
    });

    // Lecture (tous les rôles connectés)
    Route::resource('classes', ClasseController::class)->parameters(['classes' => 'classe'])->only(['index', 'show']);
    Route::resource('etudiants', EtudiantController::class)->only(['index', 'show']);

    Route::middleware('role:admin')->group(function () {
        Route::get('/utilisateurs', [UserController::class, 'index']);
        Route::post('/utilisateurs', [UserController::class, 'store']);
        Route::post('/utilisateurs/{user}/role', [UserController::class, 'role']);
        Route::delete('/utilisateurs/{user}', [UserController::class, 'destroy']);
    });

    Route::put('/data/profile', [AuthController::class, 'profile']);
    Route::put('/data/password', [AuthController::class, 'password']);
});
