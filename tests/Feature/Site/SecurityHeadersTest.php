<?php

namespace Tests\Feature\Site;

use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Vite;
use Tests\TestCase;

class SecurityHeadersTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SettingSeeder::class);

        // Le serveur Vite de développement peut tourner pendant les tests : on l'ignore (fichier « hot » absent).
        Vite::useHotFile(storage_path('framework/testing-without-vite.hot'));
    }

    public function test_public_pages_send_security_headers_and_a_content_security_policy(): void
    {
        $response = $this->get('/contact')
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeaderMissing('Strict-Transport-Security');

        $policy = (string) $response->headers->get('Content-Security-Policy');

        $this->assertStringContainsString("default-src 'self'", $policy);
        $this->assertStringContainsString('frame-src https://maps.google.com', $policy);
        $this->assertStringContainsString("frame-ancestors 'self'", $policy);
        $this->assertStringContainsString("object-src 'none'", $policy);
        $this->assertStringContainsString('https://static.cloudflareinsights.com', $policy);
        $this->assertStringContainsString("connect-src 'self' https://cloudflareinsights.com", $policy);
    }

    public function test_hsts_is_sent_over_https_outside_local(): void
    {
        $this->get('https://localhost/contact')
            ->assertOk()
            ->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
    }
}
