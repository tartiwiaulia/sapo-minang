@extends('layouts.app', ['judul' => 'Kamus sapaan'])

@section('isi')
<div x-data="kamus" class="mx-auto w-full max-w-7xl px-4 py-8 md:py-12">
    <section class="grid items-end gap-6 md:grid-cols-[1fr_auto]" data-ungkap-grup>
        <div>
            <p class="ungkap text-xs font-bold uppercase tracking-[0.2em] text-marun">Kamus sapaan</p>
            <h1 class="ungkap mt-2 font-display text-4xl font-semibold tracking-tight md:text-5xl">Satu kata sapaan, siapa saja yang dipanggil begitu</h1>
            <p class="ungkap mt-3 max-w-2xl text-arang/70">Banyak sapaan Minang dipakai untuk lebih dari satu orang. <b>Uda</b> misalnya bisa untuk kakak laki-laki, suami kakak perempuan, atau sepupu yang lebih tua. Ketuk kartu untuk melihat semuanya.</p>
        </div>
        <x-kerbau class="ungkap hidden w-28 md:block" />
    </section>

    <div class="sticky top-16 z-20 -mx-4 mt-6 bg-krem/85 px-4 py-3 backdrop-blur-xl">
        <div class="flex flex-wrap items-center gap-2">
            <div class="flex rounded-full bg-white p-1 ring-1 ring-arang/10" role="tablist" aria-label="Cara baca kamus">
                <button type="button" role="tab" :aria-selected="mode === 'sapaan'" x-on:click="gantiMode('sapaan')" class="min-h-10 rounded-full px-4 text-sm font-semibold transition duration-300" :class="mode === 'sapaan' ? 'bg-arang text-krem' : 'text-arang/60 hover:text-arang'">Per sapaan <span class="opacity-60" x-text="jumlahSapaan"></span></button>
                <button type="button" role="tab" :aria-selected="mode === 'hubungan'" x-on:click="gantiMode('hubungan')" class="min-h-10 rounded-full px-4 text-sm font-semibold transition duration-300" :class="mode === 'hubungan' ? 'bg-arang text-krem' : 'text-arang/60 hover:text-arang'">Per hubungan <span class="opacity-60">22</span></button>
            </div>
            <label class="relative min-w-[14rem] flex-1">
                <span class="sr-only">Cari</span>
                <svg viewBox="0 0 24 24" class="pointer-events-none absolute left-4 top-1/2 size-5 -translate-y-1/2 text-arang/40" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="6"/><path d="m20 20-4.5-4.5"/></svg>
                <input type="search" x-model.debounce.150ms="cari" placeholder="Cari: uda, etek, kakak ibu, sumando…" class="isian !rounded-full !pl-11">
            </label>
            <template x-for="p in ['semua', 'sasuku', 'bako', 'suku_lain']" :key="p">
                <button type="button" x-on:click="saring = p" class="min-h-11 rounded-full px-4 text-sm font-semibold transition duration-300"
                        :class="saring === p ? 'bg-marun text-krem shadow-md' : 'bg-white text-arang/70 ring-1 ring-arang/10 hover:text-arang'">
                    <span x-text="p === 'semua' ? 'Semua' : POSISI[p].nama"></span> <span class="opacity-60" x-text="jumlah(p)"></span>
                </button>
            </template>
        </div>
    </div>

    {{-- PER SAPAAN --}}
    <div x-show="mode === 'sapaan'" class="mt-4 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        <template x-for="(e, i) in mode === 'sapaan' ? daftar : []" :key="e.id">
            <div class="kartu-3d h-64 cursor-pointer" role="button" tabindex="0" :aria-label="`${e.sapaan}: dipakai untuk ${e.pakai.length} orang. Tekan untuk membalik.`"
                 x-on:click="balik(e.id, $el)" x-on:keydown.enter.prevent="balik(e.id, $el)" x-on:keydown.space.prevent="balik(e.id, $el)"
                 x-init="$el.animate([{ opacity: 0, transform: 'translateY(12px)' }, { opacity: 1, transform: 'none' }], { duration: 380, delay: Math.min(i, 10) * 25, easing: 'cubic-bezier(.22,1,.36,1)', fill: 'backwards' })">
                <div class="kartu-putar h-full">
                    <div class="sisi relative flex h-full flex-col overflow-hidden rounded-3xl bg-white p-5 shadow-[0_16px_34px_-24px_rgba(90,40,10,.7)] ring-1 ring-black/5">
                        <div class="flex h-1.5 gap-1 overflow-hidden rounded-full">
                            <template x-for="(p, j) in e.pakai" :key="j"><span class="flex-1" :class="garisPosisi(p.posisi)"></span></template>
                        </div>
                        <p class="mt-5 font-display text-[2.5rem] font-semibold leading-none text-marun" x-text="e.sapaan"></p>
                        <p class="mt-2 text-sm text-arang/60" x-text="e.pakai.length === 1 ? 'Untuk satu orang:' : `Dipakai untuk ${e.pakai.length} orang:`"></p>
                        <ul class="mt-1.5 space-y-1">
                            <template x-for="(p, j) in e.pakai.slice(0, 3)" :key="j">
                                <li class="flex items-start gap-2 text-sm">
                                    <span class="mt-1.5 size-2 shrink-0 rounded-full" :class="garisPosisi(p.posisi)"></span>
                                    <span class="min-w-0"><span class="block truncate font-medium" x-text="p.nama"></span><span x-show="p.ket" class="block truncate text-xs text-arang/50" x-text="p.ket"></span></span>
                                </li>
                            </template>
                            <li x-show="e.pakai.length > 3" class="text-xs text-arang/50" x-text="`+${e.pakai.length - 3} lagi`"></li>
                        </ul>
                        <p class="mt-auto flex items-center gap-1.5 pt-3 text-xs font-semibold text-emas-tua">
                            <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12a8 8 0 0 1 14-5.3M20 12a8 8 0 0 1-14 5.3M18 3v4h-4M6 21v-4h4"/></svg>
                            Ketuk untuk rinciannya
                        </p>
                        <span class="sudut-lipat" aria-hidden="true"></span>
                    </div>
                    <div class="sisi sisi-belakang flex h-full flex-col overflow-y-auto rounded-3xl bg-arang p-5 text-krem shadow-lg">
                        <p class="font-display text-2xl font-semibold text-emas" x-text="e.sapaan"></p>
                        <ul class="mt-3 space-y-2.5">
                            <template x-for="(p, j) in e.pakai" :key="j">
                                <li class="flex gap-2.5">
                                    <span class="mt-1.5 size-2.5 shrink-0 rounded-full" :class="garisPosisi(p.posisi)"></span>
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold leading-tight" x-text="p.nama"></p>
                                        <p class="text-xs text-krem/60" x-text="[POSISI[p.posisi].nama, p.ket].filter(Boolean).join(' · ')"></p>
                                    </div>
                                </li>
                            </template>
                        </ul>
                        <div class="mt-auto flex flex-wrap items-center gap-1 pt-3 text-[11px]">
                            <span class="text-krem/50">Sumber:</span>
                            <template x-for="s in e.sumber" :key="s"><a :href="`/sumber#${s}`" x-on:click.stop class="rounded bg-krem/10 px-1.5 py-0.5 font-mono hover:bg-emas hover:text-arang" x-text="s"></a></template>
                            <span x-show="e.revisi" class="rounded bg-oranye/30 px-1.5 py-0.5 font-semibold text-[#ffd8b0]">Perlu revisi</span>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </div>

    {{-- PER HUBUNGAN --}}
    <div x-show="mode === 'hubungan'" x-cloak class="mt-4 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        <template x-for="(h, i) in mode === 'hubungan' ? daftar : []" :key="h.id">
            <div class="kartu-3d h-64 cursor-pointer" role="button" tabindex="0" :aria-label="`${h.nama}, dipanggil ${h.sapaan[0]}. Tekan untuk membalik.`"
                 x-on:click="balik(h.id, $el)" x-on:keydown.enter.prevent="balik(h.id, $el)" x-on:keydown.space.prevent="balik(h.id, $el)"
                 x-init="$el.animate([{ opacity: 0, transform: 'translateY(12px)' }, { opacity: 1, transform: 'none' }], { duration: 380, delay: Math.min(i, 10) * 25, easing: 'cubic-bezier(.22,1,.36,1)', fill: 'backwards' })">
                <div class="kartu-putar h-full">
                    <div class="sisi relative flex h-full flex-col overflow-hidden rounded-3xl bg-white p-5 shadow-[0_16px_34px_-24px_rgba(90,40,10,.7)] ring-1 ring-black/5">
                        <div class="flex items-center justify-between">
                            <span class="rounded-full px-2.5 py-1 text-[11px] font-bold" :class="warnaPosisi(h.posisi)" x-text="POSISI[h.posisi].nama"></span>
                            <span class="font-mono text-[11px] text-arang/35" x-text="h.aid"></span>
                        </div>
                        <p class="mt-4 font-display text-2xl font-semibold leading-tight" x-text="h.nama"></p>
                        <p class="mt-3 text-xs font-semibold uppercase tracking-wider text-arang/45">Dipanggil</p>
                        <div class="mt-1.5 flex flex-wrap gap-1.5">
                            <template x-for="(s, j) in h.sapaan" :key="j">
                                <span class="rounded-full px-2.5 py-1 text-sm font-semibold" :class="j === 0 ? 'bg-marun text-krem' : 'bg-krem-tua text-arang/75'" x-text="s"></span>
                            </template>
                        </div>
                        <p class="mt-auto flex items-center gap-1.5 pt-3 text-xs font-semibold text-emas-tua">
                            <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12a8 8 0 0 1 14-5.3M20 12a8 8 0 0 1-14 5.3M18 3v4h-4M6 21v-4h4"/></svg>
                            Ketuk untuk peran adatnya
                        </p>
                        <span class="sudut-lipat" aria-hidden="true"></span>
                    </div>
                    <div class="sisi sisi-belakang h-full overflow-y-auto rounded-3xl bg-arang p-5 text-krem shadow-lg">
                        <p class="font-display text-xl font-semibold text-emas" x-text="h.nama"></p>
                        <p class="mt-2 text-sm leading-relaxed text-krem/85" x-text="h.peran"></p>
                        <p x-show="h.catatan" class="mt-2 text-xs leading-relaxed text-krem/60" x-text="h.catatan"></p>
                        <div class="mt-3 flex flex-wrap items-center gap-1 text-[11px]">
                            <span class="text-krem/50">Sumber:</span>
                            <template x-for="s in h.sumber" :key="s"><a :href="`/sumber#${s}`" x-on:click.stop class="rounded bg-krem/10 px-1.5 py-0.5 font-mono hover:bg-emas hover:text-arang" x-text="s"></a></template>
                            <span x-show="h.revisi" class="rounded bg-oranye/30 px-1.5 py-0.5 font-semibold text-[#ffd8b0]">Perlu revisi</span>
                        </div>
                        <a :href="`/tanya?q=${encodeURIComponent(h.nama.toLowerCase() + ' aku panggil apa?')}`" x-on:click.stop class="mt-3 inline-block text-xs font-semibold text-emas hover:underline">Tanyakan di Tanya →</a>
                    </div>
                </div>
            </div>
        </template>
    </div>

    <p x-show="!daftar.length" x-cloak class="mt-10 text-center text-arang/55">Tidak ada yang cocok dengan “<span x-text="cari"></span>”.</p>
    <p class="mt-10 text-center text-xs text-arang/45">Data dari tab AI 2 (Tabel A) lembar data tim. Semua belum dicek penutur asli.</p>
</div>
@endsection
