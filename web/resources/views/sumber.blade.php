@extends('layouts.app', ['judul' => 'Sumber & Lisensi'])

@php
    // cadangan: 10 sumber pertama dari tab Sumber Google Sheet tim.
    $sumber = [
        ['S01', 'Peran Mamak dan Sumando dalam Mendidik Anak di Lingkungan Keluarga Matrilineal Minangkabau', 'Ismi Nilman', '2016', 'Tesis · cek syarat di repositori', 'https://repository.unp.ac.id/id/eprint/34795/1/final_04_ISMI_NILMAN_1304294_2602_2018.pdf'],
        ['S02', 'Sistem Kekerabatan dalam Kebudayaan Minangkabau: Perspektif Strukturalisme Levi-Strauss', 'Misnal Munir', '2016', 'Jurnal · cek syarat', 'https://jurnal.ugm.ac.id/wisdom/article/view/12612'],
        ['S03', 'Peran Ninik Mamak, Mamak dan Kamanakan di Minangkabau', 'M. Chairul Umar, Yulfira Riza', '–', 'Jurnal · cek syarat', 'https://scholar.uinib.ac.id/1266/'],
        ['S04', 'The Paternal Side of the Family within a Matrilineal Society: The Minangkabau', 'Alexander Stark, Fatan Hamamah Yahaya', '2021', 'Jurnal · cek syarat', 'https://journals.iium.edu.my/irkh/index.php/ijohs/article/download/208/109/1108'],
        ['S05', 'Etika Kato Nan Ampek dalam Budaya Minangkabau', '–', '2022', 'Jurnal · cek syarat', 'https://journal.uinjkt.ac.id/index.php/paradigma/article/download/30406/11693'],
        ['S06', 'Kajian langgam kato malereang dalam bahasa Minangkabau (judul perlu dicek)', 'Widya Akmalia', '2013', 'Skripsi · cek syarat di repositori', 'https://repository.unp.ac.id/id/eprint/32110/'],
        ['S07', 'Studi Etnografi Komunikasi pada Masyarakat Kenagarian Talawi (Kato Nan Ampek)', 'Mutia Rahayu, Tessa Shasrini', '2022', 'Jurnal · cek syarat', 'https://doi.org/10.25077/rk.6.1.56-63.2022'],
        ['S10', 'Matrilineal adalah Sistem Kekerabatan yang Dianut Beberapa Suku Dunia', 'Umam (Gramedia Literasi)', '–', 'Web · hak cipta penerbit, ditulis ulang', 'https://www.gramedia.com/literasi/?p=42404'],
        ['S12', 'Batalam Ampek: Simbol Hubungan Induak Bako dan Anak Pisang dalam Upacara Perkawinan', 'Restu Amelia, Emizal Amri', '2025', 'Jurnal · cek syarat', 'https://culture.ppj.unp.ac.id/index.php/csjar/article/download/167/107/1458'],
        ['S14', 'Perubahan Sosial Kedudukan dan Peran Mamak terhadap Anak dan Kemenakan di Ranah Minang', 'Sri Natin', '2008', 'Jurnal · cek syarat', 'https://journal.ugm.ac.id/jmh/article/download/16306/10852'],
    ];
    // daftar lengkap dari database (tabel sumber, diimpor dari tab Sumber Sheet tim); 10 sumber di atas hanya cadangan
    try {
        $dariDb = \App\Models\Sumber::query()->orderBy('id')->get()
            ->map(fn ($r) => [$r->id, $r->judul, $r->penulis ?: '–', $r->tahun ?: '–', trim(($r->jenis ? $r->jenis . ' · ' : '') . ($r->lisensi ?: 'cek syarat')), $r->tautan])
            ->all();
        if (count($dariDb)) $sumber = $dariDb;
    } catch (\Throwable $e) {
        // database belum siap: pakai daftar cadangan
    }
@endphp

@section('isi')
<div class="mx-auto w-full max-w-6xl px-4 py-8 sm:px-6 md:py-12" x-data x-init="$store.akun.beriLencana('pencari_sumber')">
    <h1 class="font-display text-4xl font-semibold">Sumber &amp; Lisensi</h1>
    <p class="mt-2 max-w-2xl text-arang/70">Semua isi ditulis ulang dengan kata sendiri. Ketuk kode sumber di kartu jawaban untuk langsung ke baris sumbernya di sini. Isi yang belum dicek penutur asli diberi tanda di kartunya.</p>

    <div class="mt-6 overflow-hidden rounded-2xl bg-white ring-1 ring-emas/20" data-ungkap-grup>
        <table class="w-full text-left text-sm">
            <thead class="bg-krem-tua text-xs uppercase tracking-wider text-arang/60">
                <tr><th class="px-4 py-3">ID</th><th class="px-4 py-3">Judul</th><th class="hidden px-4 py-3 md:table-cell">Penulis</th><th class="px-4 py-3">Tahun</th><th class="hidden px-4 py-3 sm:table-cell">Lisensi / syarat</th></tr>
            </thead>
            <tbody class="divide-y divide-arang/5">
                @foreach ($sumber as [$id, $judul, $penulis, $tahun, $lisensi, $url])
                    <tr id="{{ $id }}" class="scroll-mt-28 target:bg-emas/15">
                        <td class="px-4 py-3 font-mono font-semibold text-marun">{{ $id }}</td>
                        <td class="px-4 py-3"><a href="{{ $url }}" target="_blank" rel="noopener" class="hover:text-marun hover:underline">{{ $judul }}</a></td>
                        <td class="hidden px-4 py-3 text-arang/70 md:table-cell">{{ $penulis }}</td>
                        <td class="px-4 py-3 tabular-nums">{{ $tahun }}</td>
                        <td class="hidden px-4 py-3 text-arang/70 sm:table-cell">{{ $lisensi }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <h2 class="mt-10 font-display text-2xl font-semibold">Alat dan aset</h2>
    <ul class="mt-3 space-y-1.5 text-sm text-arang/75">
        <li>Laravel (MIT), Tailwind CSS (MIT), Alpine.js (MIT), Motion (MIT).</li>
        <li>Font Fraunces dan Plus Jakarta Sans (SIL Open Font License), lewat Bunny Fonts.</li>
        <li>Ilustrasi Etek, rumah gadang, Jam Gadang, pohon, dan maskot kerbau dibuat dengan bantuan AI (Google Gemini) untuk proyek ini.</li>
    </ul>
</div>
@endsection
