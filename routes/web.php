<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

// Rutas del perfil
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Rutas de productos
Route::middleware(['auth'])->group(function () {
    Route::get('productos/papelera', [ProductoController::class, 'trash'])->name('productos.trash');
    Route::get('productos/create', [ProductoController::class, 'create'])->name('productos.create');
    Route::resource('productos', ProductoController::class)->except(['create']);    
    Route::post('productos/{producto}/restaurar', [ProductoController::class, 'restore'])->name('productos.restore');
    Route::get('/admin/productos/{producto}/json', [ProductoController::class, 'getJson'])->name('productos.json');
});

// Rutas de categorías 
Route::middleware(['auth'])->group(function () {
    Route::get('categorias/papelera', [CategoriaController::class, 'trash'])->name('categorias.trash');
    Route::get('categorias/create', [CategoriaController::class, 'create'])->name('categorias.create');
    Route::resource('categorias', CategoriaController::class)->except(['create']);
    Route::post('categorias/{categoria}/restaurar', [CategoriaController::class, 'restore'])->name('categorias.restore');
    Route::get('/admin/categorias/{categoria}/json', [CategoriaController::class, 'showJson'])->name('categorias.json');
});

// Rutas de marcas 
Route::middleware(['auth'])->group(function () {
    Route::get('marcas/papelera', [MarcaController::class, 'trash'])->name('marcas.trash');
    Route::get('marcas/create', [MarcaController::class, 'create'])->name('marcas.create');
    Route::resource('marcas', MarcaController::class)->except(['create']);
    Route::post('marcas/{marca}/restaurar', [MarcaController::class, 'restore'])->name('marcas.restore');
    Route::get('marcas/{marca}/json', [MarcaController::class, 'showJson'])->name('marcas.json');
});

require __DIR__.'/auth.php';