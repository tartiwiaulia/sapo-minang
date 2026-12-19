<?php

namespace Tests\Feature;

use App\Models\Percakapan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RiwayatTest extends TestCase
{
    use RefreshDatabase;

    private function pesanContoh(string $tanya = 'ayah aku panggil apa'): array
    {
        return [
            ['peran' => 'user', 'teks' => $tanya],
            ['peran' => 'ai', 'jenis_kartu' => 'jalur', 'kode_hubungan' => 'ayah', 'tersimpan' => false, 'kartu' => ['depan' => ['sapaan' => 'Apak']]],
        ];
    }

    public function test_tamu_tidak_bisa_memakai_riwayat_server(): void
    {
        $this->getJson('/api/riwayat')->assertUnauthorized();
    }

    public function test_obrolan_baru_dibuat_lalu_bisa_dibuka(): void
    {
        $u = User::factory()->create();

        $id = $this->actingAs($u)->putJson('/api/riwayat', ['pesan' => $this->pesanContoh()])->assertOk()->json('id');

        $this->actingAs($u)->getJson("/api/riwayat/{$id}")
            ->assertOk()
            ->assertJsonCount(2, 'pesan')
            ->assertJsonPath('pesan.0.teks', 'ayah aku panggil apa')
            ->assertJsonPath('pesan.1.kartu.depan.sapaan', 'Apak');

        $this->actingAs($u)->getJson('/api/riwayat')
            ->assertJsonCount(1)
            ->assertJsonPath('0.judul', 'ayah aku panggil apa');
    }

    public function test_simpan_dengan_id_menimpa_obrolan_yang_sama(): void
    {
        $u = User::factory()->create();
        $id = $this->actingAs($u)->putJson('/api/riwayat', ['pesan' => $this->pesanContoh()])->json('id');
        $this->actingAs($u)->putJson('/api/riwayat', ['id' => $id, 'pesan' => [...$this->pesanContoh(), ['peran' => 'user', 'teks' => 'makasih']]])
            ->assertJsonPath('id', $id);

        $this->actingAs($u)->getJson("/api/riwayat/{$id}")->assertJsonCount(3, 'pesan');
        $this->assertSame(1, Percakapan::where('user_id', $u->id)->count());
    }

    public function test_daftar_berisi_beberapa_obrolan_terbaru_dulu(): void
    {
        $u = User::factory()->create();
        $this->actingAs($u)->putJson('/api/riwayat', ['pesan' => $this->pesanContoh('pertama')]);
        $this->travel(1)->minutes();
        $this->actingAs($u)->putJson('/api/riwayat', ['pesan' => $this->pesanContoh('kedua')]);

        $this->actingAs($u)->getJson('/api/riwayat')
            ->assertJsonCount(2)
            ->assertJsonPath('0.judul', 'kedua')
            ->assertJsonPath('1.judul', 'pertama');
    }

    public function test_hapus_obrolan(): void
    {
        $u = User::factory()->create();
        $id = $this->actingAs($u)->putJson('/api/riwayat', ['pesan' => $this->pesanContoh()])->json('id');

        $this->actingAs($u)->deleteJson("/api/riwayat/{$id}")->assertOk();

        $this->actingAs($u)->getJson('/api/riwayat')->assertJsonCount(0);
        $this->actingAs($u)->getJson("/api/riwayat/{$id}")->assertNotFound();
    }

    public function test_obrolan_user_lain_tidak_bisa_dibuka_diubah_atau_dihapus(): void
    {
        $a = User::factory()->create();
        $b = User::factory()->create();
        $id = $this->actingAs($a)->putJson('/api/riwayat', ['pesan' => $this->pesanContoh()])->json('id');

        $this->actingAs($b)->getJson('/api/riwayat')->assertJsonCount(0);
        $this->actingAs($b)->getJson("/api/riwayat/{$id}")->assertNotFound();
        $this->actingAs($b)->putJson('/api/riwayat', ['id' => $id, 'pesan' => []])->assertNotFound();
        $this->actingAs($b)->deleteJson("/api/riwayat/{$id}")->assertNotFound();
        $this->actingAs($a)->getJson("/api/riwayat/{$id}")->assertJsonCount(2, 'pesan');
    }

    public function test_menolak_pesan_tidak_sah(): void
    {
        $u = User::factory()->create();
        $this->actingAs($u)->putJson('/api/riwayat', ['pesan' => [['peran' => 'admin', 'teks' => 'x']]])->assertUnprocessable();
    }
}
