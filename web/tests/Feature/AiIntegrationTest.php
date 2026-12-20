<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\KamusSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AiIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(KamusSeeder::class);
    }

    public function test_kesehatan_meneruskan_status_ai_service(): void
    {
        Http::fake([
            '*/kesehatan' => Http::response([
                'ok' => false,
                'model' => ['ai1' => false, 'ai3' => false, 'ai4' => true],
                'galat' => 'ai1: model tidak ada',
            ], 200),
        ]);

        $this->getJson('/api/kesehatan')
            ->assertOk()
            ->assertJson([
                'ok' => false,
                'model' => ['ai1' => false, 'ai3' => false, 'ai4' => true],
            ]);
    }

    public function test_tanya_ai1_menghasilkan_kartu_jalur_dan_log_ai(): void
    {
        Http::fake([
            '*/ai4/cari' => Http::response(['kartu' => null, 'skor' => 0.1, 'niat_adat' => false], 200),
            '*/ai1/tanya' => Http::response(['hasil' => 'ok', 'label' => 'suami_saudara_pr_ibu', 'yakin' => 0.96], 200),
        ]);

        $this->postJson('/api/tanya', ['teks' => 'suami etek aku panggil apa?', 'pohon' => ['ibu']])
            ->assertOk()
            ->assertJson([
                'jenis_kartu' => 'jalur',
                'kode_hubungan' => 'suami_saudara_pr_ibu',
                'boleh_simpan' => true,
                'kartu' => [
                    'depan' => ['sapaan' => 'Pak Etek'],
                    'belakang' => [
                        'posisi_suku' => 'suku_lain',
                        'langkah' => ['Ibumu', 'saudara perempuannya', 'suaminya'],
                    ],
                ],
                'meta' => ['mode' => 'ai'],
            ]);

        $this->assertDatabaseHas('log_ai', ['layanan' => 'ai1', 'galat' => null]);
    }

    public function test_tanya_hubungan_baru_28_tidak_crash_dan_tidak_bisa_disimpan_ke_pohon_22(): void
    {
        Http::fake([
            '*/ai4/cari' => Http::response(['kartu' => null, 'skor' => 0.0, 'niat_adat' => false], 200),
            '*/ai1/tanya' => Http::response(['hasil' => 'ok', 'label' => 'mertua_lk', 'yakin' => 0.92], 200),
        ]);

        $this->postJson('/api/tanya', ['teks' => 'ayah mertua aku panggil apa?', 'pohon' => []])
            ->assertOk()
            ->assertJson([
                'jenis_kartu' => 'jalur',
                'kode_hubungan' => 'mertua_lk',
                'boleh_simpan' => false,
                'alasan_tidak_simpan' => 'belum_di_pohon',
                'kartu' => [
                    'depan' => ['sapaan' => 'Apak', 'ringkas' => 'Ayah mertua'],
                    'belakang' => ['langkah' => ['Pasanganmu', 'ayahnya']],
                ],
            ]);
    }

    public function test_tanya_balik_mengubah_kode_menjadi_nama_hubungan(): void
    {
        Http::fake([
            '*/ai4/cari' => Http::response(['kartu' => null, 'skor' => 0.0, 'niat_adat' => false], 200),
            '*/ai1/tanya' => Http::response([
                'hasil' => 'tanya_balik',
                'pilihan' => ['saudara_pr_ibu', 'saudara_pr_ayah'],
                'yakin' => 0.88,
            ], 200),
        ]);

        $this->postJson('/api/tanya', ['teks' => 'etek aku panggil apa?'])
            ->assertOk()
            ->assertJson([
                'jenis_kartu' => 'tanya_balik',
                'chip' => ['Saudara perempuan ibu', 'Saudara perempuan ayah'],
                'boleh_simpan' => false,
            ]);
    }

    public function test_tanya_ai4_kartu_adat_ditemukan_dan_kosong(): void
    {
        Http::fake([
            '*/ai4/cari' => Http::sequence()
                ->push(['kartu' => ['id' => 'A05', 'judul' => 'Bako'], 'skor' => 2.5, 'niat_adat' => true], 200)
                ->push(['kartu' => null, 'skor' => 0.2, 'niat_adat' => true], 200),
        ]);

        $this->postJson('/api/tanya', ['teks' => 'apa itu bako?'])
            ->assertOk()
            ->assertJson([
                'jenis_kartu' => 'adat',
                'ditemukan' => true,
                'kartu' => ['depan' => ['judul' => 'Bako']],
                'meta' => ['mode' => 'ai4'],
            ]);

        $this->postJson('/api/tanya', ['teks' => 'apa itu topik fiktif xyz?'])
            ->assertOk()
            ->assertJson([
                'jenis_kartu' => 'adat',
                'ditemukan' => false,
            ]);
    }

    public function test_tanya_fallback_saat_ai_service_mati_dan_tercatat_di_log(): void
    {
        Http::fake([
            '*' => Http::response(['detail' => 'Model belum siap'], 503),
        ]);

        $this->postJson('/api/tanya', ['teks' => 'suami etek aku panggil apa?'])
            ->assertOk()
            ->assertJson([
                'jenis_kartu' => 'tolak',
                'galat' => true,
                'boleh_simpan' => false,
            ]);

        $this->assertDatabaseHas('log_ai', ['layanan' => 'router']);
    }

    public function test_nada_ai3_merakit_kartu_nada_kesopanan_dan_log_ai(): void
    {
        Http::fake([
            '*/ai3/nilai' => Http::response([
                'gaya' => 'mandata',
                'peluang' => ['mandaki' => 0.08, 'manurun' => 0.12, 'mandata' => 0.75, 'malereang' => 0.05],
                'gaya_pas' => 'mandaki',
                'cocok' => false,
                'komentar' => ['Ganti "ang" dengan "Amak".'],
                'temuan' => [
                    ['jenis' => 'diri', 'kata' => 'den', 'alasan' => 'kata ganti diri untuk teman sebaya'],
                    ['jenis' => 'kamu', 'kata' => 'ang', 'alasan' => "kata 'kamu' yang kasar untuk orang tua"],
                ],
                'saran' => 'Amak, ambo indak pulang malam ko.',
            ], 200),
        ]);

        $this->postJson('/api/nada', ['teks' => 'den indak pulang malam ko, ang jan tunggu den', 'penerima' => 'ibu'])
            ->assertOk()
            ->assertJson([
                'jenis_kartu' => 'nada',
                'penerima_kode' => 'ibu',
                'penerima_sapaan' => 'Amak',
                'label' => 'mandata',
                'label_seharusnya' => 'mandaki',
                'cocok' => false,
                'kata_diganti' => [
                    ['dari' => 'den', 'ke' => 'ambo'],
                    ['dari' => 'ang', 'ke' => 'Amak'],
                ],
                'kesopanan' => [
                    'skor' => 76,
                    'tingkat' => 'kurang',
                    'perbaikan' => 'Amak, ambo indak pulang malam ko.',
                ],
                'meta' => ['mode' => 'ai', 'posisi' => 'lebih tua'],
            ]);

        $this->assertDatabaseHas('log_ai', ['layanan' => 'ai3', 'galat' => null]);
    }

    public function test_pohon_crud_untuk_user_login(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson('/api/pohon', ['kode' => 'ibu'])
            ->assertOk()
            ->assertJson(['ok' => true, 'baru' => true]);

        $this->actingAs($user)
            ->getJson('/api/pohon')
            ->assertOk()
            ->assertExactJson(['ibu']);

        $this->actingAs($user)
            ->deleteJson('/api/pohon/ibu')
            ->assertOk()
            ->assertJson(['ok' => true]);
    }
}
