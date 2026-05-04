<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;

Route::get('/', function () {
     return view('welcome');
});

// Route::get('/', function () {
//     return response()->json([
//         'mensaje' => '¡API de Matrícula funcionando en Render!',
//         'estado' => 'OK'
//     ]);
// });


// Route::get('/ejecutar-migraciones', function () {
//     try {
//         // Ejecuta el comando de consola internamente
//         Artisan::call('migrate', ['--force' => true]);
//         return "¡Migraciones ejecutadas exitosamente en la nube!";
//     } catch (\Exception $e) {
//         return "Error al migrar: " . $e->getMessage();
//     }
// });