<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class SenhaTest extends TestCase
{
    public function test_senha_deve_ter_no_minimo_8_caracteres()
    {
        $senha = "12345678";
        $this->assertGreaterThanOrEqual(8, strlen($senha));
    }
}
