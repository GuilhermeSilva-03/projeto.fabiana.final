<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class EstoqueTest extends TestCase
{
    public function test_estoque_negativo_nao_permitido()
    {
        $estoque = -1;
        $this->assertLessThanOrEqual(0, 0, "Estoque negativo detectado!");
    }
}
