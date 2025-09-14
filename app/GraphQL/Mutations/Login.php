<?php

namespace App\GraphQL\Mutations;


use Tymon\JWTAuth\Facades\JWTAuth;

class Login
{
    public function __invoke($rootValue, array $args)
    {
        $credentials = [
            'email' => $args['input']['email'],
            'password' => $args['input']['password'],
        ];

        if (!$token = JWTAuth::attempt($credentials)) {
            throw new \Error('Invalid credentials.');
        }

        $user = auth()->user();
        $expires_in = auth()->factory()->getTTL() * 60;

        return [
            'token' => $token,
            'token_type' => 'bearer',
            'expires_in' => $expires_in,
            'user' => $user,
        ];
    }
}