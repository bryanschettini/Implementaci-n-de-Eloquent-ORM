<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'project' => 'La Buena Mesa API',
        'message' => 'Bienvenido. Consulta la documentación en /README.md o usa los endpoints bajo /api/menu-items',
    ]);
});
