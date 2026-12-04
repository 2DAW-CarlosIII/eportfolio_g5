<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PerfilController;
 
require __DIR__ . '/ciclos-formativos.php';
require __DIR__ . '/evidencias.php';
require __DIR__ . '/familias-profesionales.php';
require __DIR__ . '/modulos-formativos.php';
require __DIR__.'/auth.php';


Route::get('/', HomeController::class);

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('perfil/{id?}', PerfilController::class)->name('perfil')->whereNumber('id');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('acerca', function () {
    return [
        "aplicacion" => config('app.name'),
        "centro" => config('eportfolio.centro'),
    ];
<<<<<<< HEAD
})->name('acerca');
=======
})->name('acerca');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
>>>>>>> 65f7f89db2b928f2eb758e453bb945e97ab88bdb
