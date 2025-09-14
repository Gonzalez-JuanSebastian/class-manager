<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        // Usar JWTAuth directamente en lugar de auth()
        if (!$token = JWTAuth::attempt($credentials)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // Obtener el usuario autenticado
        $user = JWTAuth::user();
        
        // Obtener el tiempo de expiración del token directamente de la configuración
        $expires_in = config('jwt.ttl') * 60;

        return response()->json([
            'token' => $token,
            'token_type' => 'bearer',
            'expires_in' => $expires_in,
            'user' => $user
        ]);
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'sometimes|in:admin,teacher,student'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => $request->role ?? 'student',
        ]);

        // Generar token JWT para el nuevo usuario
        $token = JWTAuth::fromUser($user);
        
        // Obtener el tiempo de expiración del token directamente de la configuración
        $expires_in = config('jwt.ttl') * 60;

        return response()->json([
            'token' => $token,
            'token_type' => 'bearer',
            'expires_in' => $expires_in,
            'user' => $user
        ], 201);
    }
}