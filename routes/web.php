<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('login');
});

Route::get('/login', function () {
    return view('login');
});

Route::get('/register', function () {
    return view('register');
});

Route::get('/dashboard', function () {
    return view('dashboard');
});

Route::get('/classes', function () {
    return view('classes');
});

Route::get('/class-detail', function () {
    return view('class-detail');
});

// Rutas REST para autenticación
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/check-token', function () {
    try {
        if ($user = auth('api')->user()) {
            return response()->json([
                'valid' => true, 
                'user' => $user
            ]);
        }
        return response()->json(['valid' => false, 'error' => 'No user']);
    } catch (\Exception $e) {
        return response()->json(['valid' => false, 'error' => $e->getMessage()]);
    }
});

Route::get('/test-auth', function () {
    try {
        $user = auth()->user();
        return response()->json(['authenticated' => true, 'user' => $user]);
    } catch (\Exception $e) {
        return response()->json(['authenticated' => false, 'error' => $e->getMessage()]);
    }
})->middleware('auth:api');