<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_success()
    {
        $response = $this->postJson('api/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => '123456'
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'user' => [
                    'id',
                    'name',
                    'email',
                    'created_at',
                    'updated_at'
                ]
            ]);
    }

    public function test_register_duplicate_email()
    {
        $this->postJson('api/register', [
            'name' => 'Test User ',
            'email' => 'duplicate@example.com',
            'password' => '123456'
        ]);

        $response = $this->postJson('api/register', [
            'name' => 'Another User ',
            'email' => 'duplicate@example.com',
            'password' => '123456'
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    public function test_login_success()
    {
        $this->postJson('/api/register', [
            'name' => 'Login User',
            'email' => 'login@example.com',
            'password' => '123456'
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'login@example.com',
            'password' => '123456'
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'user' => [
                    'id',
                    'name',
                    'email'
                ], 'token'
            ]);
    }

    public function test_login_wrong_password()
    {
        $this->postJson('/api/register', [
            'name' => 'Login User',
            'email' => 'wrongpassword@example.com',
            'password' => '123456'
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'wrongpassword@example.com',
            'password' => 'wrongpassword'
        ]);

        $response->assertStatus(401);
    }

    public function test_me_with_valid_token()
    {
        $this->postJson('/api/register', [
            'name' => 'Me User',
            'email' => 'me@example.com',
            'password' => '123456'
        ]);

        $loginResponse = $this->postJson('/api/login', [
            'email' => 'me@example.com',
            'password' => '123456'
        ]);

        $token = $loginResponse->json('token');

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->getJson('/api/me');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'id',
                'name',
                'email'
            ]);
    }

    public function test_me_without_token()
    {
        $response = $this->getJson('/api/me');

        $response->assertStatus(401);
    }
}
