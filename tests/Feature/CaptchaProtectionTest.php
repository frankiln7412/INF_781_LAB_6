<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CaptchaProtectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_falla_sin_recaptcha_token(): void
    {
        $response = $this->post('/register', [
            'name'                  => 'Test User',
            'email'                 => 'test@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
            // sin g-recaptcha-response
        ]);

        $response->assertSessionHasErrors('g-recaptcha-response');
        $this->assertDatabaseMissing('users', ['email' => 'test@example.com']);
    }

    public function test_login_falla_sin_captcha(): void
    {
        $response = $this->post('/login', [
            'email'    => 'usuario@example.com',
            'password' => 'cualquier',
            // sin captcha
        ]);

        $response->assertSessionHasErrors('captcha');
    }

    public function test_contacto_honeypot_descarta_envio_silenciosamente(): void
    {
        $response = $this->post('/contact', [
            'name'    => 'Bot',
            'email'   => 'bot@spam.com',
            'message' => 'mensaje masivo',
            'website' => 'http://spam.com', // honeypot lleno
        ]);

        $response->assertSessionHas('status');
        $this->assertDatabaseCount('contacts', 0);
    }
}
