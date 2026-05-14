<?php

use Illuminate\Support\Facades\Route;

// Este proyecto de AlmaNatura opera puramente como una API (ver routes/api.php).
// El frontend en React se encarga de servir las vistas.
Route::get('/', function () {
    return response()->json(['message' => 'Backend AlmaNatura operativo. Por favor, consume /api']);
});
