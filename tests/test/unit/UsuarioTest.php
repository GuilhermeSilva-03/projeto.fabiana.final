<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class UsuarioTest extends TestCase
{
    public function test_nome_do_usuario_nao_deve_ser_vazio()
    {
        $nome = "Fabiana";
        $this->assertNotEmpty($nome);
    }
}
