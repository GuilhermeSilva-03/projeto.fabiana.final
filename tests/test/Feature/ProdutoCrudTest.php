<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Produto;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProdutoCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_usuario_autenticado_pode_criar_produto()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post('/produtos', [
            'nome' => 'Mouse Gamer',
            'preco' => 120.00,
            'quantidade' => 5,
        ]);

        $response->assertStatus(302);
        $this->assertDatabaseHas('produtos', ['nome' => 'Mouse Gamer']);
    }
}
