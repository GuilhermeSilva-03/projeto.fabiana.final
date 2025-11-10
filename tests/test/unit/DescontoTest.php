<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class DescontoTest extends TestCase
{
    public function test_aplica_desconto_corretamente()
    {
        $preco = 100;
        $desconto = 0.1; // 10%
        $resultado = $preco - ($preco * $desconto);

        $this->assertEquals(90, $resultado);
    }
}
