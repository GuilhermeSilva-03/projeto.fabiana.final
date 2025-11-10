<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Produto;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ApiProdutoTest extends TestCase
{
    use RefreshDatabase;

    public function test_endpoint_lista_produtos_retorna_json()
    {
        Produto::factory()->count(3)->create();

        $response = $this->getJson('/api/produtos');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     '*' => ['id', 'nome', 'preco', 'quantidade']
                 ]);
    }
}
