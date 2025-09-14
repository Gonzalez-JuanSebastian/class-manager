<?php

namespace App\GraphQL\Mutations;

use App\Models\User;
use Tymon\JWTAuth\Facades\JWTAuth;

class Register
{
    public function __invoke($rootValue, array $args)
    {
        $input = $args['input'];
        
        $user = User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'password' => bcrypt($input['password']),
            'role' => $input['role'] ?? 'student',
        ]);

        $token = JWTAuth::fromUser($user);
        $expires_in = auth('api')->factory()->getTTL() * 60;

        return [
            'token' => $token,
            'token_type' => 'bearer',
            'expires_in' => $expires_in,
            'user' => $user,
        ];
    }
}