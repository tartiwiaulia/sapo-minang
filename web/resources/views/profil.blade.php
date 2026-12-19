@extends('layouts.app', ['judul' => 'Profil'])

@section('isi')
<div class="mx-auto w-full max-w-5xl px-4 py-8 md:py-12" x-data>
    <section class="grid items-center gap-6 rounded-3xl bg-white p-6 shadow-sm ring-1 ring-emas/20 md:grid-cols-[auto_1fr]" data-ungkap-grup>
        {{-- cincin level berbentuk atap gonjong: garisnya tergambar sesuai progres --}}
        <div class="ungkap relative mx-auto w-48">
            <svg viewBox="0 0 200 150" class="w-full" aria-hidden="true">
                <path d="M10 92C20 72 24 44 18 8c18 30 42 46 72 46 8-12 14-30 20-48 6 18 12 36 20 48 30 0 54-16 72-46-6 36-2 64 8 84M30 90v52h140V90"
                      fill="none" stroke="#efe3c8" stroke-width="9" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M10 92C20 72 24 44 18 8c18 30 42 46 72 46 8-12 14-30 20-48 6 18 12 36 20 48 30 0 54-16 72-46-6 36-2 64 8 84M30 90v52h140V90"
                      pathLength="100" fill="none" stroke="#e5a823" stroke-width="9" stroke-linecap="round" stroke-linejoin="round"
                      stroke-dasharray="100" :stroke-dashoffset="100 - $store.akun.persenLevel" style="transition: stroke-dashoffset 1.2s cubic-bezier(.22,1,.36,1)"/>
            </svg>
            <div class="absolute inset-x-0 bottom-3 text-center">
                <p class="text-xs text-arang/55">Level</p>
                <p class="font-display text-5xl font-semibold leading-none text-marun" x-text="$store.akun.level"></p>
            </div>
        </div>
        <div class="ungkap">
            <h1 class="font-display text-3xl font-semibold">Akun demo</h1>
            <p class="mt-1 text-arang/65"><span x-text="$store.akun.xp"></span> / <span x-text="$store.akun.xpLevelIni"></span> XP ke level berikutnya · beruntun <span x-text="$store.akun.streak"></span> hari · <span x-text="$store.akun.pohon.length + 1"></span> orang di pohon</p>
            <p class="mt-3 rounded-xl bg-krem-tua px-3 py-2 text-xs text-arang/60">Data akun disimpan di peramban ini dulu (belum ada server). Nanti diganti akun Laravel.</p>
            <button type="button" x-on:click="$store.akun.aturUlang()" class="mt-3 text-sm font-semibold text-merah hover:underline">Atur ulang akun demo</button>
        </div>
    </section>

    <section class="mt-8">
        <h2 class="font-display text-2xl font-semibold">Lencana</h2>
        <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4" data-ungkap-grup>
            <template x-for="l in $store.akun.LENCANA" :key="l.kode">
                <div class="ungkap relative overflow-hidden rounded-2xl p-4 text-center ring-1 transition"
                     :class="$store.akun.lencana.includes(l.kode) ? 'kilat-petunjuk bg-white ring-emas/50 shadow-sm' : 'bg-arang/[.03] ring-arang/10'">
                    <div class="relative z-[3] mx-auto grid size-14 place-items-center rounded-full"
                         :class="$store.akun.lencana.includes(l.kode) ? 'bg-gradient-to-br from-emas to-oranye text-white shadow-md' : 'bg-arang/10 text-arang/30'">
                        <x-ikon-gonjong class="h-6 w-8" />
                    </div>
                    <p class="relative z-[3] mt-2 text-sm font-bold" :class="!$store.akun.lencana.includes(l.kode) && 'text-arang/45'" x-text="l.nama"></p>
                    <p class="relative z-[3] mt-0.5 text-[11px] text-arang/55" x-text="$store.akun.lencana.includes(l.kode) ? 'Didapat' : l.syarat"></p>
                </div>
            </template>
        </div>
    </section>

    <section class="mt-8 grid gap-6 md:grid-cols-2">
        <div class="rounded-3xl bg-arang p-5 text-krem">
            <h2 class="font-display text-xl font-semibold">Misi hari ini</h2>
            <p class="mt-2" x-text="$store.akun.misiHariIni.judul"></p>
            <div class="mt-3 h-2.5 overflow-hidden rounded-full bg-krem/15">
                <div class="h-full rounded-full bg-emas transition-[width] duration-700" :style="`width:${$store.akun.misi.progres / $store.akun.misiHariIni.target * 100}%`"></div>
            </div>
            <p class="mt-2 text-xs text-krem/70"><span x-text="$store.akun.misi.progres"></span>/<span x-text="$store.akun.misiHariIni.target"></span></p>
        </div>
        <div class="rounded-3xl bg-white p-5 ring-1 ring-emas/20">
            <h2 class="font-display text-xl font-semibold">Riwayat main</h2>
            <p x-show="!$store.akun.riwayat.length" class="mt-2 text-sm text-arang/55">Belum ada. <a href="{{ route('main') }}" class="font-semibold text-marun hover:underline">Main dulu yuk</a>.</p>
            <ul class="mt-2 divide-y divide-arang/5">
                <template x-for="r in $store.akun.riwayat" :key="r.waktu">
                    <li class="flex items-center justify-between py-2 text-sm">
                        <span><b x-text="r.jenis"></b> <span class="text-arang/50" x-text="new Date(r.waktu).toLocaleDateString('id-ID', { day: 'numeric', month: 'short' })"></span></span>
                        <span class="tabular-nums"><span x-text="r.benar"></span>/<span x-text="r.dari"></span> benar</span>
                    </li>
                </template>
            </ul>
        </div>
    </section>
</div>
@endsection
