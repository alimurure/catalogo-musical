<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GeneroController;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\PerfilController;

/*
|--------------------------------------------------------------------------
| Rutas Públicas (Autenticación Manual)
|--------------------------------------------------------------------------
*/
// La raíz redirige directamente al formulario de Login manual
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| Rutas Protegidas Generales (Cualquier usuario logueado)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    // Gestión del Perfil Propio (RF-31 al RF-37)
    Route::get('/perfil', [PerfilController::class, 'edit'])->name('perfil.edit');
    Route::put('/perfil', [PerfilController::class, 'update'])->name('perfil.update');
});


/*
|--------------------------------------------------------------------------
| Rutas Exclusivas del ADMINISTRADOR (Middleware Personalizado)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // CRUD Completo de la Tabla Principal: Géneros (RF-07 al RF-14)
    Route::resource('generos', GeneroController::class);
    
    // CRUD Completo de la Tabla Secundaria: Álbumes (RF-15 al RF-24)
    Route::resource('albumes', AlbumController::class);
});


/*
|--------------------------------------------------------------------------
| Rutas Exclusivas del USUARIO REGISTRADO (Middleware Personalizado)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {
    
    // Visualización del catálogo y detalles (Con filtros integrados)
    Route::get('/catalogo', [AlbumController::class, 'userIndex'])->name('catalogo');
    Route::get('/album/{id}', [AlbumController::class, 'userShow'])->name('album.show');
    
    // Operaciones del Carrito de Compras en Sesión (RF-38 al RF-43)
    Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito.index');
    Route::post('/carrito/add/{id}', [CarritoController::class, 'add'])->name('carrito.add');
    Route::delete('/carrito/remove/{id}', [CarritoController::class, 'remove'])->name('carrito.remove');
    Route::post('/carrito/clear', [CarritoController::class, 'clear'])->name('carrito.clear');
    
    // NUEVO: Control de incremento y decremento unitario en el carrito
    Route::post('/carrito/increment/{id}', [CarritoController::class, 'increment'])->name('carrito.increment');
    Route::post('/carrito/decrement/{id}', [CarritoController::class, 'decrement'])->name('carrito.decrement');
    
    // Verificación de compra para vaciar sesión y emitir el recibo final
    Route::post('/carrito/checkout', [CarritoController::class, 'checkout'])->name('carrito.checkout');
});