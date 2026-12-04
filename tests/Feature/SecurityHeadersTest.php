<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityHeadersTest extends TestCase
{
    use RefreshDatabase;

    public function test_resposta_inclui_cabecalhos_de_seguranca(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertHeader('x-frame-options', 'DENY');
        $response->assertHeader('x-content-type-options', 'nosniff');
        $response->assertHeader('referrer-policy', 'strict-origin-when-cross-origin');

        $csp = (string) $response->headers->get('content-security-policy');
        $this->assertStringContainsString("default-src 'self'", $csp);
        $this->assertStringContainsString("frame-ancestors 'none'", $csp);
        $this->assertStringContainsString('nonce-', $csp);
    }
}
