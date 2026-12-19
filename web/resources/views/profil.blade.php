@extends('layouts.app', ['judul' => 'Profil'])

@php
    $u = auth()->user();
    $bintang = '<svg viewBox="0 0 24 24" class="size-full" aria-hidden="true"><path d="M12 2.5l2.9 6 6.6.8-4.9 4.6 1.3 6.6L12 17.3l-5.9 3.2 1.3-6.6L2.5 9.3l6.6-.8z" fill="currentColor"/></svg>';
@endphp

@section('isi')
<div class="mx-auto w-full max-w-6xl px-4 py-8 sm:px-6 md:py-12" x-data="profil">

    {{-- ===== IDENTITAS ===== --}}
    <section class="panel relative overflow-hidden p-6 md:p-8" data-ungkap-grup>
        <div class="pointer-events-none absolute -right-16 -top-24 size-72 rounded-full bg-[radial-gradient(closest-side,rgba(229,168,35,.25),transparent)]" aria-hidden="true"></div>
        <div class="relative grid items-center gap-6 md:grid-cols-[auto_1fr_auto]">
            {{-- foto profil berupa koin dua sisi: ketuk untuk membalik (Etek <-> Kerbau) --}}
            <div class="ungkap relative mx-auto [perspective:700px]">
                <button type="button" x-on:click="gantiAvatar($store.akun.avatar === 'kerbau' ? 'etek' : 'kerbau')"
                        class="group relative block size-32 cursor-pointer rounded-full outline-none focus-visible:ring-4 focus-visible:ring-emas/50"
                        :aria-label="'Foto profil: ' + ($store.akun.avatar === 'kerbau' ? 'Kerbau' : 'Etek') + '. Ketuk untuk membalik.'" title="Ketuk untuk membalik foto">
                    <span class="relative block size-full transition-transform duration-700 ease-[cubic-bezier(.4,1.6,.5,1)] [transform-style:preserve-3d] group-hover:scale-[1.04]"
                          :style="$store.akun.avatar === 'kerbau' ? 'transform: rotateY(180deg)' : ''">
                        <span class="absolute inset-0 overflow-hidden rounded-full bg-gradient-to-br from-[#fff4d6] to-[#f3d79a] ring-4 ring-white shadow-[0_14px_30px_-16px_rgba(90,40,10,.6)] [backface-visibility:hidden]">
                            <img src="/img/etek.webp" alt="" class="absolute inset-x-0 top-1 mx-auto w-[92%] origin-top translate-y-1 scale-[1.55]">
                        </span>
                        <span class="absolute inset-0 overflow-hidden rounded-full bg-gradient-to-br from-[#fff4d6] to-[#f3d79a] ring-4 ring-white shadow-[0_14px_30px_-16px_rgba(90,40,10,.6)] [backface-visibility:hidden] [transform:rotateY(180deg)]">
                            <img src="/img/kerbau.webp" alt="" class="absolute inset-x-0 top-1 mx-auto w-[92%]">
                        </span>
                    </span>
                </button>
            </div>
            <div class="ungkap text-center md:text-left">
                <p class="text-sm font-semibold text-emas-tua" x-text="$store.akun.gelar"></p>
                <h1 class="font-display text-4xl font-semibold">{{ $u->name }}</h1>
                <p class="text-sm text-arang/55">{{ $u->email }} · bergabung {{ $u->created_at->locale('id')->translatedFormat('j F Y') }}</p>
                <div class="mx-auto mt-4 max-w-sm md:mx-0">
                    <div class="flex justify-between text-xs text-arang/60"><span>Level <span x-text="$store.akun.level"></span></span><span class="tabular-nums"><span x-text="$store.akun.xp"></span> / <span x-text="$store.akun.xpLevelIni"></span> XP</span></div>
                    <div class="relative mt-1.5 h-3 overflow-hidden rounded-full bg-krem-tua"><div class="bilah-cair absolute inset-y-0 left-0 rounded-full transition-[width] duration-1000" :style="`width:${$store.akun.persenLevel}%`"></div></div>
                </div>
            </div>
            {{-- cincin level berbentuk atap gonjong --}}
            <div class="ungkap relative mx-auto w-44">
                <svg viewBox="0 0 200 150" class="w-full" aria-hidden="true">
                    <path d="M10 92C20 72 24 44 18 8c18 30 42 46 72 46 8-12 14-30 20-48 6 18 12 36 20 48 30 0 54-16 72-46-6 36-2 64 8 84M30 90v52h140V90" fill="none" stroke="#efe3c8" stroke-width="9" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M10 92C20 72 24 44 18 8c18 30 42 46 72 46 8-12 14-30 20-48 6 18 12 36 20 48 30 0 54-16 72-46-6 36-2 64 8 84M30 90v52h140V90"
                          pathLength="100" fill="none" stroke="url(#emas-cincin)" stroke-width="9" stroke-linecap="round" stroke-linejoin="round"
                          stroke-dasharray="100" :stroke-dashoffset="100 - $store.akun.persenLevel" style="transition: stroke-dashoffset 1.4s cubic-bezier(.22,1,.36,1)"/>
                    <defs><linearGradient id="emas-cincin" x1="0" x2="1"><stop offset="0" stop-color="#b7841a"/><stop offset=".5" stop-color="#ffd56a"/><stop offset="1" stop-color="#e5a823"/></linearGradient></defs>
                </svg>
                <div class="absolute inset-x-0 bottom-3 text-center"><p class="text-xs text-arang/55">Level</p><p class="font-display text-5xl font-semibold leading-none text-marun" x-text="$store.akun.level"></p></div>
            </div>
        </div>
    </section>

    {{-- ===== STATISTIK ===== --}}
    <section class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6" data-ungkap-grup>
        <template x-for="s in statistik" :key="s.label">
            <div class="ungkap panel !rounded-3xl p-4">
                <span class="grid size-9 place-items-center rounded-xl" :class="s.warna">
                    <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path :d="s.ikon"/></svg>
                </span>
                <p class="mt-3 font-display text-3xl font-semibold tabular-nums" x-text="s.nilai"></p>
                <p class="text-xs text-arang/55" x-text="s.label"></p>
            </div>
        </template>
    </section>

    <section class="mt-6 grid gap-6 lg:grid-cols-[1.2fr_1fr]" data-ungkap-grup>
        {{-- kolom kiri: keluargaku + riwayat main, kolom kanan: aktivitas (tinggi kedua kolom sama) --}}
        <div class="ungkap flex min-w-0 flex-col gap-6">
            {{-- keluargaku --}}
        <div class="panel p-5 md:p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-display text-2xl font-semibold">Keluargaku</h2>
                    <p class="text-xs text-arang/55"><span x-text="$store.akun.pohon.length"></span> orang di pohonmu dan cara menyapanya</p>
                </div>
                <a href="{{ route('tanya') }}" class="tombol tombol-garis !min-h-10 text-sm">Tambah</a>
            </div>
            <ul class="mt-4 grid gap-2 sm:grid-cols-2">
                <template x-for="k in $store.akun.pohon" :key="k">
                    <li class="flex items-center gap-3 rounded-2xl bg-white p-3 ring-1 ring-arang/5 transition duration-500 hover:-translate-y-0.5 hover:shadow-md">
                        <span class="h-10 w-1.5 shrink-0 rounded-full" :class="{ sasuku: 'bg-suku', bako: 'bg-bako', suku_lain: 'bg-lain' }[HUBUNGAN[k].posisi]"></span>
                        <div class="min-w-0">
                            <p class="font-display text-lg font-semibold leading-tight text-marun" x-text="HUBUNGAN[k].sapaan[0]"></p>
                            <p class="truncate text-xs text-arang/60" x-text="HUBUNGAN[k].nama + ' · ' + POSISI[HUBUNGAN[k].posisi].nama"></p>
                        </div>
                    </li>
                </template>
            </ul>
            {{-- saran orang berikutnya, supaya pohon terus bertambah --}}
            <div x-show="$store.akun.pohon.length < 15" class="mt-5 border-t border-arang/10 pt-4">
                <p class="text-xs font-semibold text-arang/60" x-text="$store.akun.pohon.length ? 'Belum ada di pohonmu:' : 'Mulai dari sini:'"></p>
                <div class="mt-2 flex flex-wrap gap-2">
                    <template x-for="k in ['ibu', 'ayah', 'saudara_lk_ibu', 'saudara_pr_ibu', 'saudara_pr_ayah', 'nenek_ibu', 'kakek_ibu', 'saudara_lk_ayah'].filter((x) => !$store.akun.pohon.includes(x)).slice(0, 4)" :key="k">
                        <a :href="'/tanya?q=' + encodeURIComponent(HUBUNGAN[k].nama.toLowerCase() + ' aku panggil apa?')"
                           class="rounded-full border border-emas/50 bg-white px-3 py-1.5 text-sm text-arang/80 transition hover:-translate-y-0.5 hover:border-marun hover:text-marun"
                           x-text="HUBUNGAN[k].nama + ' →'"></a>
                    </template>
                </div>
            </div>
        </div>

            {{-- riwayat main --}}
        <div class="panel flex min-h-0 flex-1 flex-col p-5 md:p-6">
            <h2 class="font-display text-2xl font-semibold">Riwayat main</h2>
            <p x-show="!$store.akun.riwayat.length" class="mt-3 text-sm text-arang/55">Belum ada. <a href="{{ route('main') }}" class="font-semibold text-marun hover:underline">Main dulu yuk</a>.</p>
            <ul class="tanpa-gulir mt-3 max-h-72 divide-y divide-arang/5 overflow-y-auto">
                <template x-for="r in $store.akun.riwayat" :key="r.waktu">
                    <li class="flex items-center gap-3 py-2.5 text-sm">
                        <span class="grid size-9 shrink-0 place-items-center rounded-xl text-xs font-bold" :class="r.jenis === 'Tebak Sapaan' ? 'bg-suku-muda text-suku' : 'bg-bako-muda text-bako'" x-text="r.jenis === 'Tebak Sapaan' ? 'TS' : 'ST'"></span>
                        <div class="min-w-0 flex-1">
                            <p class="font-semibold" x-text="r.jenis + (r.tingkat ? ' · ' + TINGKAT_NAMA[r.tingkat] : '')"></p>
                            <p class="text-xs text-arang/50" x-text="new Date(r.waktu).toLocaleString('id-ID', { day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit' })"></p>
                        </div>
                        <span class="flex"><template x-for="b in 3"><span class="size-4" :class="b <= (r.bintang ?? 0) ? 'text-emas' : 'text-arang/15'">{!! $bintang !!}</span></template></span>
                        <span class="w-14 text-right tabular-nums"><span x-text="r.benar"></span>/<span x-text="r.dari"></span></span>
                    </li>
                </template>
            </ul>
                {{-- ajakan main di dasar kartu, supaya kartu tidak kosong saat riwayat masih sedikit --}}
                <div class="mt-auto grid gap-2 pt-4 sm:grid-cols-2">
                    <a href="{{ route('main') }}" class="flex items-center gap-3 rounded-2xl bg-suku-muda/60 p-3 text-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <span class="grid size-9 shrink-0 place-items-center rounded-xl bg-suku-muda text-xs font-bold text-suku">TS</span>
                        <span class="min-w-0 flex-1"><b class="block">Tebak Sapaan</b><span class="text-xs text-arang/55">Main lagi →</span></span>
                    </a>
                    <a href="{{ route('main') }}" class="flex items-center gap-3 rounded-2xl bg-bako-muda/60 p-3 text-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <span class="grid size-9 shrink-0 place-items-center rounded-xl bg-bako-muda text-xs font-bold text-bako">ST</span>
                        <span class="min-w-0 flex-1"><b class="block">Sopan atau Tidak?</b><span class="text-xs text-arang/55">Main lagi →</span></span>
                    </a>
                </div>
        </div>
        </div>

        {{-- aktivitas --}}
        <div class="ungkap panel h-full p-5 md:p-6">
            <h2 class="font-display text-2xl font-semibold">Aktivitas 5 minggu</h2>
            <p class="text-xs text-arang/55">Setiap kotak = satu hari. Makin pekat, makin aktif.</p>
            <div class="mt-4 grid grid-cols-7 gap-1.5">
                <template x-for="h in ['S','S','R','K','J','S','M']"><span class="text-center text-[10px] font-semibold text-arang/40" x-text="h"></span></template>
                <template x-for="h in hari" :key="h.tanggal">
                    <span class="sel-aktivitas" :title="`${h.label}: ${h.n} aktivitas`"
                          :class="h.kosong ? 'bg-transparent' : h.n === 0 ? 'bg-arang/[.06]' : h.n < 3 ? 'bg-emas/35' : h.n < 7 ? 'bg-emas/70' : 'bg-oranye'"></span>
                </template>
            </div>
            <div class="mt-4 flex items-center justify-between rounded-2xl bg-krem p-3 text-sm">
                <span>Beruntun sekarang <b x-text="$store.akun.streak + ' hari'"></b></span>
                <span class="text-arang/60">Terpanjang <b x-text="$store.akun.streakTerpanjang + ' hari'"></b></span>
            </div>
            <h3 class="mt-5 text-sm font-bold">Rekor bintang</h3>
            <div class="mt-2 space-y-2 text-sm">
                <template x-for="g in [['tebak', 'Tebak Sapaan'], ['sopan', 'Sopan atau Tidak?']]" :key="g[0]">
                    <div class="flex items-center gap-3 rounded-2xl bg-white p-3 ring-1 ring-arang/5">
                        <span class="flex-1 font-semibold" x-text="g[1]"></span>
                        <template x-for="t in $store.akun.TINGKAT" :key="t">
                            <span class="flex items-center gap-1 text-xs text-arang/55" :title="TINGKAT_NAMA[t]">
                                <span x-text="TINGKAT_NAMA[t][0]"></span>
                                <span class="flex"><template x-for="b in 3"><span class="size-3.5" :class="b <= ($store.akun.rekor[g[0]][t] ?? 0) ? 'text-emas' : 'text-arang/15'">{!! $bintang !!}</span></template></span>
                            </span>
                        </template>
                    </div>
                </template>
            </div>
        </div>
    </section>

    {{-- ===== LENCANA ===== --}}
    <section class="mt-8">
        <div class="flex items-end justify-between">
            <h2 class="font-display text-2xl font-semibold">Lencana</h2>
            <p class="text-sm text-arang/55"><span x-text="$store.akun.lencana.length"></span> dari <span x-text="$store.akun.LENCANA.length"></span> terkumpul</p>
        </div>
        <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3" data-ungkap-grup>
            <template x-for="l in $store.akun.LENCANA" :key="l.kode">
                <div class="ungkap relative flex items-center gap-4 overflow-hidden rounded-3xl p-4 ring-1 transition duration-500"
                     :class="punya(l) ? 'kilat-petunjuk bg-white shadow-sm ring-emas/50' : 'bg-white/50 ring-arang/10'">
                    <div class="relative z-[3] grid size-14 shrink-0 place-items-center rounded-full transition duration-500"
                         :class="punya(l) ? 'bg-gradient-to-br from-emas to-oranye text-white shadow-[0_8px_18px_-8px_rgba(232,115,26,.9)]' : 'bg-arang/[.07] text-arang/30'">
                        <svg viewBox="0 0 24 24" class="size-7" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path :d="IKON[l.ikon]"/></svg>
                    </div>
                    <div class="relative z-[3] min-w-0 flex-1">
                        <div class="flex items-baseline justify-between gap-2">
                            <p class="truncate text-sm font-bold" :class="!punya(l) && 'text-arang/55'" x-text="l.nama"></p>
                            <p class="shrink-0 text-[11px] font-semibold" :class="punya(l) ? 'text-suku' : 'text-arang/45'" x-text="punya(l) ? 'Didapat' : `${$store.akun.progresLencana(l)}/${l.target}`"></p>
                        </div>
                        <p class="mt-0.5 text-xs leading-snug text-arang/55" x-text="l.syarat"></p>
                        <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-arang/[.07]">
                            <div class="h-full rounded-full transition-[width] duration-1000" :class="punya(l) ? 'bg-suku' : 'bg-emas'" :style="`width:${punya(l) ? 100 : $store.akun.progresLencana(l) / l.target * 100}%`"></div>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </section>

    {{-- ===== PENGATURAN ===== --}}
    <section class="panel-gelap mt-8 flex flex-col gap-5 p-5 md:flex-row md:items-center md:p-6">
        <div class="min-w-0 flex-1">
            <h2 class="font-display text-2xl font-semibold">Pengaturan</h2>
            <p class="mt-1 text-sm text-krem/65">Pohon keluargamu tersimpan di akun <b class="text-krem">{{ $u->email }}</b>, jadi tetap ada walau kamu ganti perangkat. XP dan lencana masih tersimpan di perangkat ini.</p>
        </div>
        <div class="flex shrink-0 flex-col gap-2 sm:flex-row">
            <button type="button" x-on:click="if (yakinUlang) { $store.akun.aturUlang(); yakinUlang = false } else { yakinUlang = true; setTimeout(() => yakinUlang = false, 4000) }"
                    class="rounded-2xl bg-white/10 px-5 py-3 text-sm font-semibold transition hover:bg-white/15"
                    x-text="yakinUlang ? 'Yakin? Klik sekali lagi' : 'Atur ulang progres'"></button>
            <form method="POST" action="{{ route('keluar') }}">@csrf
                <button type="submit" class="w-full rounded-2xl bg-merah/90 px-5 py-3 text-sm font-semibold text-white transition hover:bg-merah">Keluar dari akun</button>
            </form>
        </div>
    </section>
</div>
@endsection
