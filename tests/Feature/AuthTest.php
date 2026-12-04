<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_usuario_pode_registrar_e_vai_para_onboarding(): void
    {
        $response = $this->post('/registro', [
            'name' => 'Maria Silva',
            'email' => 'maria@example.com',
            'password' => 'senha-segura-123',
            'password_confirmation' => 'senha-segura-123',
        ]);

        $response->assertRedirect(route('onboarding'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'maria@example.com']);
    }

    public function test_registro_exige_senha_minima_de_10_caracteres(): void
    {
        $response = $this->from('/registro')->post('/registro', [
            'name' => 'Maria Silva',
            'email' => 'maria@example.com',
            'password' => 'curta',
            'password_confirmation' => 'curta',
        ]);

        $response->assertRedirect('/registro');
        $response->assertSessionHasErrors('password');
        $this->assertGuest();
    }

    public function test_usuario_pode_entrar_e_sair(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('senha-segura-123'),
        ]);

        $response = $this->post('/entrar', [
            'email' => $user->email,
            'password' => 'senha-segura-123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);

        $logout = $this->post('/sair');
        $logout->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_login_invalido_mostra_erro(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('senha-segura-123'),
        ]);

        $response = $this->from('/entrar')->post('/entrar', [
            'email' => $user->email,
            'password' => 'errada',
        ]);

        $response->assertRedirect('/entrar');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_recuperacao_de_senha_real_envia_link_e_redefine(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'maria@example.com',
            'password' => Hash::make('senha-antiga-123'),
        ]);

        $response = $this->post('/esqueci-senha', ['email' => 'maria@example.com']);
        $response->assertSessionHas('status');

        $token = null;
        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use (&$token) {
            $token = $notification->token;

            return true;
        });

        $this->assertNotNull($token);

        $reset = $this->post('/redefinir-senha', [
            'token' => $token,
            'email' => 'maria@example.com',
            'password' => 'nova-senha-1234',
            'password_confirmation' => 'nova-senha-1234',
        ]);

        $reset->assertRedirect(route('login'));
        $this->assertTrue(Hash::check('nova-senha-1234', $user->fresh()->password));

        $login = $this->post('/entrar', [
            'email' => 'maria@example.com',
            'password' => 'nova-senha-1234',
        ]);
        $login->assertRedirect(route('dashboard'));
    }
}
