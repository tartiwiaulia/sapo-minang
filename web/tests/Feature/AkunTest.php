<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AkunTest extends TestCase
{
    use RefreshDatabase;

    /** Captcha di-set langsung ke sesi, sama seperti yang dilakukan CaptchaController::gambar(). */
    private function sesiCaptcha(string $kode = 'AB3CD'): array
    {
        return ['captcha' => ['hash' => hash('sha256', $kode.config('app.key')), 'kadaluarsa' => now()->addMinutes(5)->timestamp]];
    }

    public function test_gambar_captcha_berupa_png(): void
    {
        $this->get('/captcha')->assertOk()->assertHeader('Content-Type', 'image/png');
    }

    public function test_daftar_berhasil_dengan_captcha_benar(): void
    {
        $this->withSession($this->sesiCaptcha())->post('/daftar', [
            'name' => 'Rina', 'email' => 'rina@contoh.test',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
            'captcha' => 'ab3cd', 'setuju' => '1',
        ])->assertRedirect('/tanya');

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'rina@contoh.test']);
    }

    public function test_daftar_ditolak_kalau_captcha_salah(): void
    {
        $this->withSession($this->sesiCaptcha())->post('/daftar', [
            'name' => 'Rina', 'email' => 'rina@contoh.test',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
            'captcha' => 'SALAH', 'setuju' => '1',
        ])->assertSessionHasErrors('captcha');

        $this->assertGuest();
    }

    public function test_bot_yang_mengisi_jebakan_ditolak(): void
    {
        $this->withSession($this->sesiCaptcha())->post('/daftar', [
            'name' => 'Bot', 'email' => 'bot@contoh.test',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
            'captcha' => 'AB3CD', 'setuju' => '1', 'situs_web' => 'http://spam.test',
        ]);

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'bot@contoh.test']);
    }

    public function test_masuk_dan_keluar(): void
    {
        $u = User::factory()->create(['password' => bcrypt('rahasia123')]);

        $this->withSession($this->sesiCaptcha())->post('/masuk', [
            'email' => $u->email, 'password' => 'rahasia123', 'captcha' => 'AB3CD',
        ])->assertRedirect('/tanya');
        $this->assertAuthenticatedAs($u);

        $this->get('/profil')->assertOk()->assertSee($u->name);

        $this->post('/keluar')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_masuk_ditolak_kalau_sandi_salah(): void
    {
        $u = User::factory()->create(['password' => bcrypt('rahasia123')]);

        $this->withSession($this->sesiCaptcha())->post('/masuk', [
            'email' => $u->email, 'password' => 'salah999', 'captcha' => 'AB3CD',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_profil_wajib_masuk(): void
    {
        $this->get('/profil')->assertRedirect('/masuk');
    }
}
