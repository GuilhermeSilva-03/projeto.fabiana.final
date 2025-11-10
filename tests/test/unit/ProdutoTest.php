<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class ProdutoTest extends TestCase
{
    public function test_calcula_total_do_produto()
    {
        $preco = 50;
        $quantidade = 3;
        $total = $preco * $quantidade;

        $this->assertEquals(150, $total);
    }
}
