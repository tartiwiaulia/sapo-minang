<?php

namespace Tests\Feature;

use App\Models\Percakapan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RiwayatTest extends TestCase
{
    use RefreshDatabase;

    private function pesanContoh(): array
    {
        return [
            ['peran' => 'user', 'teks' => 'ayah aku panggil apa'],
            ['peran' => 'ai', 'jenis_kartu' => 'jalur', 'kode_hubungan' => 'ayah', 'tersimpan' => false, 'kartu' => ['depan' => ['sapaan' => 'Apak']]],
        ];
    }

    public function test_tamu_tidak_bisa_memakai_riwayat_server(): void
    {
        $this->getJson('/api/riwayat')->assertUnauthorized();
    }

    public function test_simpan_lalu_muat_riwayat(): void
    {
        $u = User::factory()->create();

        $this->actingAs($u)->putJson('/api/riwayat', ['pesan' => $this->pesanContoh()])->assertOk();

        $this->actingAs($u)->getJson('/api/riwayat')
            ->assertOk()
            ->assertJsonCount(2)
            ->assertJsonPath('0.teks', 'ayah aku panggil apa')
            ->assertJsonPath('1.kartu.depan.sapaan', 'Apak');

        $this->assertSame('ayah aku panggil apa', Percakapan::where('user_id', $u->id)->first()->judul);
    }

    public function test_simpan_ulang_menimpa_isi_obrolan_yang_sama(): void
    {
        $u = User::factory()->create();
        $this->actingAs($u)->putJson('/api/riwayat', ['pesan' => $this->pesanContoh()]);
        $this->actingAs($u)->putJson('/api/riwayat', ['pesan' => [['peran' => 'user', 'teks' => 'halo tek']]]);

        $this->actingAs($u)->getJson('/api/riwayat')->assertJsonCount(1);
        $this->assertSame(1, Percakapan::where('user_id', $u->id)->count());
    }

    public function test_obrolan_baru_mengosongkan_tetapi_menyimpan_yang_lama(): void
    {
        $u = User::factory()->create();
        $this->actingAs($u)->putJson('/api/riwayat', ['pesan' => $this->pesanContoh()]);

        $this->actingAs($u)->deleteJson('/api/riwayat')->assertOk();

        $this->actingAs($u)->getJson('/api/riwayat')->assertOk()->assertJsonCount(0);
        $this->assertSame(2, Percakapan::where('user_id', $u->id)->count());
    }

    public function test_riwayat_user_lain_tidak_terlihat(): void
    {
        $a = User::factory()->create();
        $b = User::factory()->create();
        $this->actingAs($a)->putJson('/api/riwayat', ['pesan' => $this->pesanContoh()]);

        $this->actingAs($b)->getJson('/api/riwayat')->assertOk()->assertJsonCount(0);
    }

    public function test_menolak_pesan_tidak_sah(): void
    {
        $u = User::factory()->create();
        $this->actingAs($u)->putJson('/api/riwayat', ['pesan' => [['peran' => 'admin', 'teks' => 'x']]])->assertUnprocessable();
    }
}
