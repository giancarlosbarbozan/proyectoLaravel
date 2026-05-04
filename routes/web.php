<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function () {
    return response()->json([
        'mensaje' => '¡API de Matrícula funcionando en Render!',
        'estado' => 'OK'
    ]);
});
