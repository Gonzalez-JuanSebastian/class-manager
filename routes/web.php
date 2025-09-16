<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClassController;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;


Route::get('/', function () {
    return view('login');
});


Route::get('/login', function () {
    return view('login');
})->name('login'); 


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


// En routes/web.php
Route::get('/check-token', function () {
    try {
        // Intentar autenticar con el token JWT
        $token = request()->bearerToken();
        
        if (!$token) {
            return response()->json(['valid' => false, 'error' => 'No token provided']);
        }
        
        // Verificar el token usando JWTAuth
        $user = JWTAuth::setToken($token)->authenticate();
        
        if ($user) {
            return response()->json([
                'valid' => true, 
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role
                ]
            ]);
        }
        
        return response()->json(['valid' => false, 'error' => 'Invalid token']);
    } catch (\Tymon\JWTAuth\Exceptions\TokenExpiredException $e) {
        return response()->json(['valid' => false, 'error' => 'Token expired']);
    } catch (\Tymon\JWTAuth\Exceptions\TokenInvalidException $e) {
        return response()->json(['valid' => false, 'error' => 'Token invalid']);
    } catch (\Tymon\JWTAuth\Exceptions\JWTException $e) {
        return response()->json(['valid' => false, 'error' => 'Token absent']);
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


Route::get('/classes/create', [ClassController::class, 'create'])->name('classes.create');


Route::get('/classes/{id}/edit', [ClassController::class, 'edit'])->name('classes.edit');


Route::get('/api/teachers', function () {
    return response()->json(\App\Models\User::where('role', 'teacher')->get());
});


Route::get('/api/students', function () {
    return response()->json(\App\Models\User::where('role', 'student')->get());
});


Route::post('/api/debug/create-class', function (Request $request) {
    try {
        Log::info('Debug: Creating class', $request->all());
        
        // Autenticación con JWT
        if (!$user = auth()->user()) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $class = \App\Models\ClassModel::create([
            'title' => $request->title,
            'description' => $request->description,
            'date' => $request->date,
            'duration_minutes' => $request->duration_minutes,
            'teacher_id' => $request->teacher_id,
            'user_id' => $user->id,
        ]);

        return response()->json($class);
    } catch (\Exception $e) {
        Log::error('Debug Error: ' . $e->getMessage(), [
            'trace' => $e->getTraceAsString()
        ]);
        return response()->json(['error' => $e->getMessage()], 500);
    }
})->middleware('auth:api');

Route::get('/api/test-auth', function () {
    try {
        $user = auth()->user();
        return response()->json([
            'authenticated' => true,
            'user' => $user
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'authenticated' => false,
            'error' => $e->getMessage()
        ]);
    }
})->middleware('auth:api');

