<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_funciona_com_credenciais_corretas()
    {
        $user = User::factory()->create([
            'email' => 'fabiana@example.com',
            'password' => bcrypt('12345678'),
        ]);

        $response = $this->post('/login', [
            'email' => 'fabiana@example.com',
            'password' => '12345678',
        ]);

        $response->assertStatus(302);
        $this->assertAuthenticatedAs($user);
    }
}
