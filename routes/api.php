<?php

use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

Route::get('/students', function () {
    return response()->json([
        'status' => 'success',
        'message' => 'Endpoint JSON berhasil dibuat',
    ]);
});

Route::get('/services', [ServiceController::class, 'index']);
