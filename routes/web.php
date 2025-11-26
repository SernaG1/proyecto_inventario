<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\MovementController;
use Illuminate\Support\Facades\Route;

// Página principal
Route::get('/', function () {
    return redirect()->route('login');
})->name('home');

// Dashboard (solo autenticados)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// RUTAS PROTEGIDAS
Route::middleware('auth')->group(function () {

    // PERFIL (Laravel Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    Route::get('products-export/pdf', [ProductController::class, 'exportPdf'])
    ->name('products.export.pdf');


    // Productos
    Route::resource('products', ProductController::class);

    // Movimientos
    Route::resource('movements', MovementController::class);
});

// Rutas de autenticación Breeze
require __DIR__.'/auth.php';

