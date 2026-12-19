<?php

namespace Database\Seeders;

use App\Models\Hubungan;
use App\Models\KartuAdat;
use App\Models\Sumber;
use Illuminate\Database\Seeder;

/**
 * Mengisi data kamus/aturan adat dari Google Sheet tim (sudah dikonversi ke JSON).
 * File: database/seeders/data/{sumber,hubungan,kartu_adat}.json
 */
class KamusSeeder extends Seeder
{
    public function run(): void
    {
        $dir = database_path('seeders/data');

        // sumber (S01–S76)
        $sumber = json_decode(file_get_contents("$dir/sumber.json"), true, flags: JSON_THROW_ON_ERROR);
        foreach ($sumber as $s) {
            Sumber::updateOrCreate(['id' => $s['id']], $s);
        }

        // hubungan (22)
        $hubungan = json_decode(file_get_contents("$dir/hubungan.json"), true, flags: JSON_THROW_ON_ERROR);
        foreach ($hubungan as $h) {
            Hubungan::updateOrCreate(['kode' => $h['kode']], $h);
        }

        // kartu_adat (50)
        $kartu = json_decode(file_get_contents("$dir/kartu_adat.json"), true, flags: JSON_THROW_ON_ERROR);
        foreach ($kartu as $k) {
            KartuAdat::updateOrCreate(['id' => $k['id']], $k);
        }

        $this->command?->info(sprintf(
            'Kamus: %d sumber, %d hubungan, %d kartu adat',
            Sumber::count(), Hubungan::count(), KartuAdat::count(),
        ));
    }
}
