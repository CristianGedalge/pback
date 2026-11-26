<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'application' => config('app.name'),
        'message' => 'API de categorías y productos disponible.',
        'frontend' => 'http://127.0.0.1:5173',
        'resources' => ['/api/categories', '/api/products'],
    ]);
});
