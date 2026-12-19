<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SuaraTest extends TestCase
{
    use RefreshDatabase;

    public function test_suara_meneruskan_wav_dari_ai_service_dan_menyimpannya(): void
    {
        Storage::fake('local');
        Http::fake(['*/suara' => Http::response('RIFFpalsu', 200, ['Content-Type' => 'audio/wav'])]);

        $this->post('/api/suara', ['teks' => 'Mak, sadang manga?', 'tokoh' => 'amak'])
            ->assertOk()
            ->assertHeader('Content-Type', 'audio/wav');

        // permintaan kedua diambil dari simpanan, tidak memanggil ai-service lagi
        $this->post('/api/suara', ['teks' => 'Mak, sadang manga?', 'tokoh' => 'amak'])->assertOk();
        Http::assertSentCount(1);
        $this->assertDatabaseHas('log_ai', ['layanan' => 'suara']);
    }

    public function test_suara_503_kalau_ai_service_mati(): void
    {
        Storage::fake('local');
        Http::fake(['*/suara' => Http::response('mati', 503)]);

        $this->postJson('/api/suara', ['kode' => 'A27'])->assertStatus(503);
    }

    public function test_suara_menolak_masukan_kosong_dan_tokoh_aneh(): void
    {
        $this->postJson('/api/suara', [])->assertStatus(422);
        $this->postJson('/api/suara', ['teks' => 'halo', 'tokoh' => '../etc'])->assertStatus(422);
    }
}
