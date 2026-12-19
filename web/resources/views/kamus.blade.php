@extends('layouts.app', ['judul' => 'Kamus sapaan'])

@section('isi')
<div x-data="kamus" class="mx-auto w-full max-w-7xl px-4 py-8 md:py-12">
    <section class="grid items-end gap-6 md:grid-cols-[1fr_auto]" data-ungkap-grup>
        <div>
            <p class="ungkap text-xs font-bold uppercase tracking-[0.2em] text-marun">Kamus sapaan</p>
            <h1 class="ungkap mt-2 font-display text-4xl font-semibold tracking-tight md:text-5xl">22 hubungan keluarga, satu kartu untuk masing-masing</h1>
            <p class="ungkap mt-3 max-w-2xl text-arang/70">Ketuk kartu untuk membaliknya: di belakang ada peran adat, variasi sapaan per daerah, dan sumbernya.</p>
        </div>
        <x-kerbau class="ungkap hidden w-28 md:block" />
    </section>

    <div class="sticky top-16 z-20 -mx-4 mt-6 bg-krem/85 px-4 py-3 backdrop-blur-xl">
        <div class="flex flex-wrap items-center gap-2">
            <label class="relative min-w-[14rem] flex-1">
                <span class="sr-only">Cari sapaan</span>
                <svg viewBox="0 0 24 24" class="pointer-events-none absolute left-4 top-1/2 size-5 -translate-y-1/2 text-arang/40" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="6"/><path d="m20 20-4.5-4.5"/></svg>
                <input type="search" x-model.debounce.150ms="cari" placeholder="Cari: mamak, etek, bako, sumando…" class="isian !rounded-full !pl-11">
            </label>
            <template x-for="p in ['semua', 'sasuku', 'bako', 'suku_lain']" :key="p">
                <button type="button" x-on:click="saring = p" class="min-h-11 rounded-full px-4 text-sm font-semibold transition duration-300"
                        :class="saring === p ? 'bg-marun text-krem shadow-md' : 'bg-white text-arang/70 ring-1 ring-arang/10 hover:bg-white hover:text-arang'">
                    <span x-text="p === 'semua' ? 'Semua' : POSISI[p].nama"></span> <span class="opacity-60" x-text="jumlah(p)"></span>
                </button>
            </template>
        </div>
    </div>

    <div class="mt-4 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        <template x-for="(h, i) in daftar" :key="h.kode">
            <div class="kartu-3d h-64 cursor-pointer" role="button" tabindex="0" :aria-label="`${h.sapaan[0]}, ${h.nama}. Tekan untuk membalik.`"
                 x-on:click="balik(h.kode, $el)" x-on:keydown.enter.prevent="balik(h.kode, $el)" x-on:keydown.space.prevent="balik(h.kode, $el)"
                 x-init="$el.animate([{ opacity: 0, transform: 'translateY(18px)' }, { opacity: 1, transform: 'none' }], { duration: 600, delay: Math.min(i, 12) * 45, easing: 'cubic-bezier(.22,1,.36,1)', fill: 'backwards' })">
                <div class="kartu-putar h-full">
                    {{-- depan --}}
                    <div class="sisi relative h-full overflow-hidden rounded-3xl bg-white shadow-[0_16px_34px_-24px_rgba(90,40,10,.7)] ring-1 ring-black/5">
                        <div class="h-2" :class="{ sasuku: 'bg-suku', bako: 'bg-bako', suku_lain: 'bg-lain' }[h.posisi]"></div>
                        <div class="flex h-[calc(100%-.5rem)] flex-col p-5">
                            <div class="flex items-center justify-between">
                                <span class="rounded-full px-2.5 py-1 text-[11px] font-bold" :class="{ sasuku: 'bg-suku-muda text-suku', bako: 'bg-bako-muda text-bako', suku_lain: 'bg-lain-muda text-lain' }[h.posisi]" x-text="POSISI[h.posisi].nama"></span>
                                <span class="font-mono text-[11px] text-arang/35" x-text="h.id"></span>
                            </div>
                            <p class="mt-4 text-xs font-semibold uppercase tracking-wider text-arang/45">Panggil</p>
                            <p class="font-display text-4xl font-semibold leading-tight text-marun" x-text="h.sapaan[0]"></p>
                            <p class="mt-1 text-sm text-arang/70" x-text="h.nama"></p>
                            <p class="mt-auto flex items-center gap-1.5 text-xs font-semibold text-emas-tua">
                                <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12a8 8 0 0 1 14-5.3M20 12a8 8 0 0 1-14 5.3M18 3v4h-4M6 21v-4h4"/></svg>
                                Ketuk untuk membalik
                            </p>
                        </div>
                        <span class="sudut-lipat" aria-hidden="true"></span>
                    </div>
                    {{-- belakang --}}
                    <div class="sisi sisi-belakang h-full overflow-y-auto rounded-3xl bg-arang p-5 text-krem shadow-lg">
                        <p class="font-display text-xl font-semibold text-emas" x-text="h.sapaan[0] + ' · ' + h.nama"></p>
                        <p class="mt-2 text-sm leading-relaxed text-krem/85" x-text="h.peran"></p>
                        <p x-show="h.sapaan.length > 1" class="mt-2 text-xs text-krem/65">Variasi: <span class="text-krem" x-text="h.sapaan.join(', ')"></span></p>
                        <p x-show="h.catatan" class="mt-2 text-xs text-krem/60" x-text="h.catatan"></p>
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
