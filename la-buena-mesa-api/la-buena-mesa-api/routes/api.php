<?php

use App\Http\Controllers\Api\MenuItemController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - Gestión del Menú "La Buena Mesa"
|--------------------------------------------------------------------------
|
| Todas las rutas quedan expuestas bajo el prefijo /api gracias a la
| configuración por defecto de bootstrap/app.php (api: routes/api.php).
|
*/

Route::prefix('menu-items')->group(function () {
    // Ruta específica ANTES de la ruta con parámetro {id} para evitar colisiones.
    Route::get('/category/{category}', [MenuItemController::class, 'byCategory'])
        ->name('menu-items.by-category');

    Route::get('/', [MenuItemController::class, 'index'])->name('menu-items.index');
    Route::post('/', [MenuItemController::class, 'store'])->name('menu-items.store');
    Route::get('/{menuItem}', [MenuItemController::class, 'show'])->name('menu-items.show');
    Route::put('/{menuItem}', [MenuItemController::class, 'update'])->name('menu-items.update');
    Route::patch('/{menuItem}', [MenuItemController::class, 'update'])->name('menu-items.patch');
    Route::delete('/{menuItem}', [MenuItemController::class, 'destroy'])->name('menu-items.destroy');
});
