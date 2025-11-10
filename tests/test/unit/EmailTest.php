<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class EmailTest extends TestCase
{
    public function test_email_valido_contem_arroba()
    {
        $email = "fabiana@example.com";
        $this->assertStringContainsString('@', $email);
    }
}
