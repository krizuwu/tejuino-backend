<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// ruta videojuego
Route::middleware('auth:sanctum')->post('/bug-reports', function(Request $request) {
    return response()->json(['message' => 'Ruta protegida para Tejuino Whisper']);
});