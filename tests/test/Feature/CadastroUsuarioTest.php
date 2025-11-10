<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CadastroUsuarioTest extends TestCase
{
    use RefreshDatabase;

    public function test_usuario_pode_ser_cadastrado()
    {
        $response = $this->post('/register', [
            'name' => 'Fabiana',
            'email' => 'fabiana@example.com',
            'password' => '12345678',
            'password_confirmation' => '12345678',
        ]);

        $response->assertStatus(302);
        $this->assertDatabaseHas('users', ['email' => 'fabiana@example.com']);
    }
}
