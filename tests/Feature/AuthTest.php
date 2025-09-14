<?php
// tests/Feature/AuthTest.php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;

class AuthTest extends TestCase
{
    public function test_user_registration()
    {
        $response = $this->graphQL('
            mutation {
                register(input: {
                    name: "Test User",
                    email: "test@example.com",
                    password: "password123",
                    role: "teacher"
                }) {
                    token
                    user {
                        id
                        name
                        email
                    }
                }
            }
        ');

        $response->assertJsonStructure([
            'data' => [
                'register' => [
                    'token',
                    'user' => ['id', 'name', 'email']
                ]
            ]
        ]);
    }

    public function test_user_login()
    {
        $user = User::factory()->create([
            'email' => 'testlogin@example.com',
            'password' => bcrypt('password123')
        ]);

        $response = $this->graphQL('
            mutation {
                login(input: {
                    email: "testlogin@example.com",
                    password: "password123"
                }) {
                    token
                    user {
                        id
                        email
                    }
                }
            }
        ');

        $response->assertJsonStructure([
            'data' => [
                'login' => [
                    'token',
                    'user' => ['id', 'email']
                ]
            ]
        ]);
    }
}