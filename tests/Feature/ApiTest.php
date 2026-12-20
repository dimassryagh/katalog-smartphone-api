<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_authentication_endpoints_return_expected_statuses(): void
    {
        $user = [
            'name' => 'API Test User',
            'email' => 'api-test@example.test',
            'password' => 'Safe-Test-Password-123',
            'password_confirmation' => 'Safe-Test-Password-123',
        ];

        $this->postJson('/api/register', $user)
            ->assertCreated()
            ->assertJsonMissingPath('user.password');

        $this->postJson('/api/register', $user)->assertUnprocessable();
        $this->postJson('/api/login', [
            'email' => $user['email'],
            'password' => 'incorrect-test-password',
        ])->assertUnauthorized();

        $login = $this->postJson('/api/login', [
            'email' => $user['email'],
            'password' => $user['password'],
        ])->assertOk();

        $token = $login->json('access_token');

        $this->withToken($token)->getJson('/api/profile')->assertOk();
        $this->withToken($token)->postJson('/api/logout')->assertOk();
        Auth::forgetGuards();
        $this->withToken($token)->getJson('/api/profile')->assertUnauthorized();
    }

    public function test_smartphone_endpoints_enforce_access_validation_and_statuses(): void
    {
        $this->getJson('/api/smartphones')->assertOk()->assertJsonStructure(['data']);
        $this->getJson('/api/smartphones/999')->assertNotFound();

        $user = [
            'name' => 'Smartphone Test User',
            'email' => 'smartphone-test@example.test',
            'password' => 'Safe-Test-Password-456',
            'password_confirmation' => 'Safe-Test-Password-456',
        ];

        $token = $this->postJson('/api/register', $user)
            ->assertCreated()
            ->json('access_token');

        $smartphone = [
            'brand' => 'Example Brand',
            'model' => 'Example Model',
            'storage' => 256,
        ];

        $this->postJson('/api/smartphones', $smartphone)->assertUnauthorized();
        $this->withToken($token)->postJson('/api/smartphones', [
            'brand' => '',
            'storage' => 'not-an-integer',
        ])->assertUnprocessable();

        $created = $this->withToken($token)
            ->postJson('/api/smartphones', $smartphone)
            ->assertCreated();

        $id = $created->json('data.id');

        $this->getJson("/api/smartphones/{$id}")->assertOk();
        $this->withToken($token)->putJson("/api/smartphones/{$id}", [
            'brand' => 'Updated Brand',
            'model' => 'Updated Model',
            'storage' => 512,
        ])->assertOk();
        $this->withToken($token)->patchJson("/api/smartphones/{$id}", [
            'storage' => 1024,
        ])->assertOk();
        $this->withToken($token)->deleteJson("/api/smartphones/{$id}")->assertNoContent();
        $this->getJson("/api/smartphones/{$id}")->assertNotFound();
    }
}
