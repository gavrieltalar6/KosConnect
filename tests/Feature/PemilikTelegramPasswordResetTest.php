<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PemilikTelegramPasswordResetTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'services.telegram.bot_token' => 'test-token',
            'services.telegram.bot_username' => 'kosconnect_test_bot',
            'services.telegram.webhook_secret' => 'rahasia',
        ]);
        Http::fake(['api.telegram.org/*' => Http::response(['ok' => true])]);
    }

    private function makePemilik(array $overrides = []): User
    {
        return User::create(array_merge([
            'name' => 'Pak Pemilik',
            'email' => 'pemilik@example.com',
            'password' => Hash::make('oldpassword'),
            'role' => Role::PEMILIK->value,
            'is_active' => true,
        ], $overrides));
    }

    public function test_pemilik_can_link_telegram_via_start_token_and_unlink(): void
    {
        $pemilik = $this->makePemilik();

        $this->actingAs($pemilik)
            ->get(route('pemilik.profile.edit'))
            ->assertOk();

        $token = $pemilik->fresh()->telegram_link_token;
        $this->assertNotNull($token);
        $this->assertStringStartsWith('usr_', $token);

        $this->postJson('/telegram/webhook', [
            'message' => ['chat' => ['id' => 987654, 'type' => 'private'], 'text' => '/start ' . $token],
        ], ['X-Telegram-Bot-Api-Secret-Token' => 'rahasia'])->assertOk();

        $fresh = $pemilik->fresh();
        $this->assertSame(987654, $fresh->telegram_chat_id);
        $this->assertNull($fresh->telegram_link_token);

        $this->actingAs($fresh)
            ->delete(route('pemilik.profile.telegram.disconnect'))
            ->assertRedirect(route('pemilik.profile.edit'));

        $unlinked = $pemilik->fresh();
        $this->assertNull($unlinked->telegram_chat_id);
        $this->assertNotNull($unlinked->telegram_link_token);
    }

    public function test_resetpass_command_generates_8_char_password_and_allows_login_and_update(): void
    {
        $pemilik = $this->makePemilik(['telegram_chat_id' => 123456]);
        $generatedPassword = null;

        Http::fake(function ($request) use (&$generatedPassword) {
            $text = (string) ($request['text'] ?? '');
            if (preg_match('/`([A-Za-z0-9]{8})`/', $text, $matches)) {
                $generatedPassword = $matches[1];
            }

            return Http::response(['ok' => true]);
        });

        $this->postJson('/telegram/webhook', [
            'message' => ['chat' => ['id' => 123456, 'type' => 'private'], 'text' => '/resetpass'],
        ], ['X-Telegram-Bot-Api-Secret-Token' => 'rahasia'])->assertOk();

        $this->assertNotNull($generatedPassword);
        $this->assertSame(8, strlen($generatedPassword));
        $this->assertTrue(Hash::check($generatedPassword, $pemilik->fresh()->password));

        // Login memakai password sementara 8 karakter tersebut
        $this->post('/login', [
            'email' => 'pemilik@example.com',
            'password' => $generatedPassword,
        ])->assertRedirect('/pemilik/dashboard');

        // Pemilik menyesuaikan passwordnya lagi di Profil Pemilik -> otomatis logout ke halaman login
        $this->actingAs($pemilik->fresh())
            ->put(route('pemilik.profile.update'), [
                'name' => 'Pak Pemilik',
                'email' => 'pemilik@example.com',
                'password' => 'passwordbaru123',
                'password_confirmation' => 'passwordbaru123',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHas('status');

        $this->assertGuest();
        $this->assertTrue(Hash::check('passwordbaru123', $pemilik->fresh()->password));

        // Login ulang dengan password baru yang diubah manual berhasil
        $this->post('/login', [
            'email' => 'pemilik@example.com',
            'password' => 'passwordbaru123',
        ])->assertRedirect('/pemilik/dashboard');
    }

    public function test_pemilik_profile_update_without_password_keeps_session_logged_in(): void
    {
        $pemilik = $this->makePemilik();

        $this->post('/login', [
            'email' => 'pemilik@example.com',
            'password' => 'oldpassword',
        ])->assertRedirect('/pemilik/dashboard');

        $this->put(route('pemilik.profile.update'), [
            'name' => 'Pak Pemilik Baru',
            'email' => 'pemilik@example.com',
        ])->assertRedirect(route('pemilik.profile.edit'));

        $this->assertAuthenticatedAs($pemilik);
        $this->assertSame('Pak Pemilik Baru', $pemilik->fresh()->name);
    }

    public function test_resetpass_from_unlinked_or_inactive_account_is_ignored(): void
    {
        $pemilik = $this->makePemilik(['telegram_chat_id' => 777888, 'is_active' => false]);
        $replyText = null;

        Http::fake(function ($request) use (&$replyText) {
            $replyText = (string) ($request['text'] ?? '');

            return Http::response(['ok' => true]);
        });

        // Chat yang tidak terhubung ke pemilik aktif
        $this->postJson('/telegram/webhook', [
            'message' => ['chat' => ['id' => 999000, 'type' => 'private'], 'text' => '/resetpass'],
        ], ['X-Telegram-Bot-Api-Secret-Token' => 'rahasia'])->assertOk();

        $this->assertStringContainsString('belum terhubung', (string) $replyText);

        // Chat milik akun pemilik yang nonaktif
        $this->postJson('/telegram/webhook', [
            'message' => ['chat' => ['id' => 777888, 'type' => 'private'], 'text' => '/resetpass'],
        ], ['X-Telegram-Bot-Api-Secret-Token' => 'rahasia'])->assertOk();

        $this->assertTrue(Hash::check('oldpassword', $pemilik->fresh()->password));
    }

    public function test_resetpass_kicks_active_pemilik_session_back_to_login_and_requires_new_password(): void
    {
        $pemilik = $this->makePemilik(['telegram_chat_id' => 123456]);
        $pemilik->forceFill(['remember_token' => 'old-remember-token'])->save();
        $generatedPassword = null;

        Http::fake(function ($request) use (&$generatedPassword) {
            $text = (string) ($request['text'] ?? '');
            if (preg_match('/`([A-Za-z0-9]{8})`/', $text, $matches)) {
                $generatedPassword = $matches[1];
            }

            return Http::response(['ok' => true]);
        });

        // Pemilik sedang login aktif sebelum reset password
        $this->post('/login', [
            'email' => 'pemilik@example.com',
            'password' => 'oldpassword',
        ])->assertRedirect('/pemilik/dashboard');

        $this->assertAuthenticatedAs($pemilik);
        $this->get('/pemilik/dashboard')->assertOk();
        $this->getJson(route('session.status'))
            ->assertOk()
            ->assertJson(['authenticated' => true]);

        // Pemilik melakukan /resetpass lewat Telegram
        $this->postJson('/telegram/webhook', [
            'message' => ['chat' => ['id' => 123456, 'type' => 'private'], 'text' => '/resetpass'],
        ], ['X-Telegram-Bot-Api-Secret-Token' => 'rahasia'])->assertOk();

        $this->assertNotNull($generatedPassword);
        $this->assertNotSame('old-remember-token', $pemilik->fresh()->remember_token);

        // Sesi login aktif langsung di-kick kembali ke halaman login
        $this->get('/pemilik/dashboard')
            ->assertRedirect(route('login'))
            ->assertSessionHas('status');
        $this->assertGuest();

        // Password lama tidak bisa dipakai login lagi
        $this->post('/login', [
            'email' => 'pemilik@example.com',
            'password' => 'oldpassword',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        // Login ulang menggunakan password baru berhasil
        $this->post('/login', [
            'email' => 'pemilik@example.com',
            'password' => $generatedPassword,
        ])->assertRedirect('/pemilik/dashboard');
        $this->assertAuthenticated();
    }

    public function test_session_status_endpoint_kicks_idle_pemilik_session_after_resetpass(): void
    {
        $pemilik = $this->makePemilik(['telegram_chat_id' => 123456]);

        $this->post('/login', [
            'email' => 'pemilik@example.com',
            'password' => 'oldpassword',
        ])->assertRedirect('/pemilik/dashboard');

        $this->postJson('/telegram/webhook', [
            'message' => ['chat' => ['id' => 123456, 'type' => 'private'], 'text' => '/resetpass'],
        ], ['X-Telegram-Bot-Api-Secret-Token' => 'rahasia'])->assertOk();

        $this->getJson(route('session.status'))
            ->assertStatus(401)
            ->assertJson([
                'authenticated' => false,
                'reason' => 'password_reset',
                'redirect' => route('login'),
            ])
            ->assertSessionHas('status');

        $this->assertGuest();
    }
}
