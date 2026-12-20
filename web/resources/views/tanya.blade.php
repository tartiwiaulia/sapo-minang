@extends('layouts.app', ['judul' => 'Batanyo', 'polos' => true])

@section('isi')
{{-- tinggi dikunci ke layar: hanya riwayat chat yang bergulir, kolom ketik selalu terlihat --}}
<div x-data="tanya" x-ref="wadah"
     :style="`--lebar-tanya: ${lebarTanya}%`"
     class="mx-auto grid h-[calc(100dvh-8.5rem)] w-full max-w-[1600px] min-h-0 md:h-[calc(100dvh-4.5rem)] lg:grid-cols-[minmax(320px,var(--lebar-tanya,45%))_10px_minmax(320px,1fr)]">

    {{-- ================= CHAT ================= --}}
    <section class="relative flex min-h-0 flex-col" aria-label="Percakapan">

        {{-- bar atas chat: riwayat obrolan + obrolan baru --}}
        <div class="flex shrink-0 items-center gap-2 border-b border-arang/[.07] px-3 py-2 sm:px-4">
            <button type="button" x-on:click="panelRiwayat = true" class="inline-flex min-h-10 items-center gap-2 rounded-full px-3 text-sm font-semibold text-arang/75 transition hover:bg-arang/5 hover:text-marun" aria-label="Buka riwayat obrolan" :aria-expanded="panelRiwayat">
                <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h10"/></svg>
                <span x-show="daftarObrolan.length" x-cloak class="rounded-full bg-marun/10 px-1.5 text-[11px] tabular-nums text-marun" x-text="daftarObrolan.length"></span>
            </button>
            <p class="min-w-0 flex-1 truncate text-center text-xs text-arang/45" x-text="idObrolan ? (daftarObrolan.find((o) => o.id === idObrolan)?.judul ?? '') : (pesan.length ? 'Obrolan baru' : '')"></p>
            <button type="button" x-on:click="obrolanBaru()" :disabled="memuat || !pesan.length" class="inline-flex min-h-10 items-center gap-1.5 rounded-full border border-marun/25 px-3.5 text-sm font-semibold text-marun transition hover:bg-marun/10 disabled:opacity-40" aria-label="Mulai obrolan baru">
                <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                Obrolan baru
            </button>
        </div>

        {{-- panel riwayat obrolan (meluncur dari kiri) --}}
        <div x-show="panelRiwayat" x-cloak class="absolute inset-0 z-40" x-on:keydown.escape.window="panelRiwayat = false">
            <div x-show="panelRiwayat" x-transition.opacity.duration.200ms class="absolute inset-0 bg-arang/30 backdrop-blur-[2px]" x-on:click="panelRiwayat = false"></div>
            <aside x-show="panelRiwayat"
                   x-transition:enter="transition duration-300 ease-[cubic-bezier(.22,1,.36,1)]" x-transition:enter-start="-translate-x-full" x-transition:leave="transition duration-200 ease-in" x-transition:leave-end="-translate-x-full"
                   class="absolute inset-y-0 left-0 flex w-[min(20rem,88%)] flex-col bg-krem shadow-2xl ring-1 ring-emas/30" aria-label="Riwayat obrolan">
                <div class="flex items-center justify-between px-4 pb-2 pt-4">
                    <h2 class="font-display text-xl font-semibold">Riwayat obrolan</h2>
                    <button type="button" x-on:click="panelRiwayat = false" class="grid size-9 place-items-center rounded-full text-arang/60 hover:bg-arang/5" aria-label="Tutup riwayat">
                        <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
                    </button>
                </div>
                <ul class="tanpa-gulir min-h-0 flex-1 space-y-1 overflow-y-auto px-2 pb-4">
                    <template x-for="o in daftarObrolan" :key="o.id">
                        <li class="group relative">
                            <button type="button" x-on:click="bukaObrolan(o.id)"
                                    class="block w-full rounded-xl py-2.5 pl-3 pr-11 text-left transition"
                                    :class="o.id === idObrolan ? 'bg-marun/10 ring-1 ring-marun/20' : 'hover:bg-arang/5'">
                                <span class="block truncate text-sm font-medium" :class="o.id === idObrolan ? 'text-marun' : 'text-arang/85'" x-text="o.judul"></span>
                                <span class="block text-[11px] text-arang/45" x-text="waktuObrolan(o.diubah)"></span>
                            </button>
                            <button type="button" x-on:click="hapusObrolan(o.id)"
                                    class="absolute right-1.5 top-1/2 grid h-8 -translate-y-1/2 place-items-center rounded-full px-2 text-[11px] font-semibold transition"
                                    :class="mauHapus === o.id ? 'bg-merah text-white' : 'text-arang/40 opacity-100 hover:bg-merah/10 hover:text-merah lg:opacity-0 lg:group-hover:opacity-100 lg:focus:opacity-100'"
                                    :aria-label="mauHapus === o.id ? 'Ketuk lagi untuk menghapus' : 'Hapus obrolan ini'">
                                <span x-show="mauHapus === o.id">Hapus?</span>
                                <svg x-show="mauHapus !== o.id" viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg>
                            </button>
                        </li>
                    </template>
                    <li x-show="!daftarObrolan.length" class="px-3 py-6 text-center text-sm text-arang/50">Belum ada obrolan. Pertanyaanmu akan tersimpan di sini.</li>
                </ul>
                <p class="border-t border-arang/10 px-4 py-3 text-[11px] leading-relaxed text-arang/50"
                   x-text="akun.masuk ? 'Tersimpan di akunmu, bisa dibuka dari perangkat lain.' : 'Tersimpan di browser ini saja. Daftar supaya riwayatmu ikut ke perangkat lain.'"></p>
            </aside>
        </div>

        <div x-ref="riwayat" class="tanpa-gulir min-h-0 flex-1 space-y-8 overflow-y-auto overscroll-contain scroll-smooth px-4 py-6 sm:px-6" aria-live="polite">

            {{-- sambutan: hilang setelah pesan pertama dikirim --}}
            <div x-show="tampilSambutan"
                 x-transition:enter="transition duration-500 ease-[cubic-bezier(.22,1,.36,1)]" x-transition:enter-start="translate-y-3 opacity-0"
                 x-transition:leave="transition duration-300 ease-in" x-transition:leave-end="-translate-y-3 opacity-0"
                 class="mx-auto max-w-lg pt-2">
                <div class="panel-komik flex items-end gap-2 !pb-0 pl-2 pt-4">
                    <div class="h-40 w-28 shrink-0 overflow-hidden sm:w-32"><img src="/img/etek-lambai.webp" alt="Etek melambai" class="tokoh-masuk w-full" width="128" height="200"></div>
                    <div class="balon-komik mb-6 flex-1">
                        <span class="bunyi-komik -top-4 right-3">Assalamualaikum!</span>
                        <p class="font-display text-2xl font-semibold leading-tight">Ambo Etek. <span class="text-marun">Mau manggil siapa?</span></p>
                        <p class="mt-1.5 text-sm leading-relaxed text-arang/70">Tulis bebas, boleh campur Indonesia dan Minang. Jawabannya muncul sebagai kartu, dan orangnya tumbuh di pohonmu.</p>
                    </div>
                </div>
                <p class="mb-2 mt-6 text-xs font-bold uppercase tracking-[0.16em] text-arang/45">Coba salah satu</p>
                <div class="grid gap-2.5 sm:grid-cols-2">
                    <template x-for="(s, i) in SARAN" :key="s.teks">
                        <button type="button" x-on:click="pilihChip(s.teks, $el)"
                                class="group flex items-center gap-3 rounded-2xl border border-marun/12 bg-[#fffaf0] p-3 text-left shadow-[0_2px_0_rgba(26,21,18,0.06)] transition duration-300 ease-[cubic-bezier(.22,1,.36,1)] hover:-translate-y-0.5 hover:border-emas/70 hover:bg-white hover:shadow-[0_6px_14px_-6px_rgba(122,74,42,0.22)]"
                                x-init="$el.animate([{ opacity: 0, transform: 'translateY(12px)' }, { opacity: 1, transform: 'none' }], { duration: 600, delay: 200 + i * 90, easing: 'cubic-bezier(.22,1,.36,1)', fill: 'backwards' })">
                            <span class="grid size-10 shrink-0 place-items-center rounded-xl border transition duration-300 group-hover:scale-105"
                                  :class="{ jalur: 'border-suku/25 bg-suku-muda/70 text-suku', adat: 'border-kayu/25 bg-[#f4e5cf] text-kayu', tanya: 'border-emas-tua/30 bg-emas/15 text-marun', nada: 'border-merah/25 bg-merah/10 text-merah' }[s.ikon]">
                                {{-- cabang silsilah (jalur) --}}
                                <svg x-show="s.ikon === 'jalur'" viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="6" cy="18" r="2.2" fill="currentColor" fill-opacity=".2"/>
                                    <circle cx="18" cy="7" r="2.2" fill="currentColor" fill-opacity=".2"/>
                                    <circle cx="17" cy="17" r="1.8"/>
                                    <path d="M8 16.8C11.5 15 11.5 9 15.8 7.5M10.5 14.5c1.5 1.5 2.5 2.2 4.7 2.4"/>
                                </svg>
                                {{-- atap gonjong tambo (adat) --}}
                                <svg x-show="s.ikon === 'adat'" viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M3 13c1.6-1.4 2.4-4 2-7.5C7.4 8.2 9.5 9.5 12 9.5s4.6-1.3 7-4c-.4 3.5.4 6.1 2 7.5z" fill="currentColor" fill-opacity=".18"/>
                                    <path d="M5.5 13v6h13v-6M10 19v-3.5h4V19"/>
                                </svg>
                                {{-- dua pilihan ambigu (tanya balik) --}}
                                <svg x-show="s.ikon === 'tanya'" viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 19v-5.5m0 0c0-3-2.8-4.5-6-5m6 5c0-3 2.8-4.5 6-5"/>
                                    <path d="M8.5 6.5 6 8.5l2 2.2M15.5 6.5 18 8.5l-2 2.2"/>
                                    <circle cx="12" cy="19.5" r="1.4" fill="currentColor"/>
                                </svg>
                                {{-- talempong / getar tutur (nada) --}}
                                <svg x-show="s.ikon === 'nada'" viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="11" cy="13" r="6" fill="currentColor" fill-opacity=".14"/>
                                    <circle cx="11" cy="13" r="2.2" fill="currentColor"/>
                                    <path d="M18.2 7.8a8.5 8.5 0 0 1 1.8 5.2M20.5 5.5a11.5 11.5 0 0 1 2 7.5"/>
                                </svg>
                            </span>
                            <span class="min-w-0">
                                <span class="block text-sm font-semibold leading-snug text-arang" x-text="s.teks"></span>
                                <span class="mt-0.5 block text-xs text-arang/55" x-text="s.ket"></span>
                            </span>
                        </button>
                    </template>
                </div>
            </div>

            <template x-for="p in pesan" :key="p.id">
                <div>
                    <template x-if="p.peran === 'user'">
                        <div class="flex flex-col items-end" x-init="$el.animate([{ opacity: 0, transform: 'translateY(10px) scale(.98)' }, { opacity: 1, transform: 'none' }], { duration: 450, easing: 'cubic-bezier(.22,1,.36,1)' })">
                            <span x-show="p.untuk" class="mb-1 text-xs text-arang/50" x-text="'Pesan untuk ' + p.untuk"></span>
                            <div class="flex max-w-[88%] items-end gap-2">
                                <p class="balon-komik balon-aku text-[15px]" x-text="p.teks"></p>
                                <span class="mb-1 grid size-9 shrink-0 place-items-center rounded-full border-2 border-arang bg-marun font-display text-xs font-bold text-krem">Aku</span>
                            </div>
                        </div>
                    </template>
                    <template x-if="p.peran === 'ai'">
                        <div class="panel-komik" x-data="{ a: adegan(p) }">
                            {{-- adegan komik di atas kartu: satu tokoh (balon di samping) atau dua tokoh saling berhadapan --}}
                            <div class="relative pt-1">
                                <span class="bunyi-komik" :class="a.tamu ? 'left-24 top-[6.25rem]' : 'left-24 top-1'" x-text="a.bunyi"></span>
                                <template x-if="!a.tamu">
                                    <div class="flex items-end gap-1.5">
                                        <div class="sosok-komik -ml-1 w-24 shrink-0 self-end sm:w-28">
                                            <img :src="a.mimik" :alt="a.penerima ? 'Reaksi ' + p.penerima_sapaan : ''" class="tokoh-masuk relative z-[1] w-full" width="112" height="150">
                                        </div>
                                        <p class="balon-komik balon-etek mb-4 flex-1 text-[15px] font-medium">
                                            <span x-text="a.ucapan"></span>
                                            <button type="button" x-show="bisaSuara" x-on:click="bacakan('ucapan-' + p.id, a.ucapan, a.penerima ? p.penerima_kode : null)"
                                                    class="ml-1.5 inline-flex size-7 items-center justify-center rounded-full align-middle transition hover:bg-marun/10"
                                                    :class="suaraAktifId === 'ucapan-' + p.id ? 'bg-marun text-krem' : 'text-marun/70'"
                                                    :aria-label="suaraAktifId === 'ucapan-' + p.id ? 'Hentikan suara' : 'Dengarkan ucapan'"
                                                    title="Dengarkan (suara AI Etek)">
                                                <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M11 5 6 9H2v6h4l5 4zM15.5 8.5a5 5 0 0 1 0 7M18.5 6a8.5 8.5 0 0 1 0 12"/>
                                                </svg>
                                            </button>
                                        </p>
                                    </div>
                                </template>
                                <template x-if="a.tamu">
                                    <div class="adegan-dua">
                                        <p class="balon-komik balon-etek-atas text-[15px] font-medium">
                                            <span x-text="a.ucapan"></span>
                                            <button type="button" x-show="bisaSuara" x-on:click="bacakan('ucapan-' + p.id, a.ucapan)"
                                                    class="ml-1.5 inline-flex size-7 items-center justify-center rounded-full align-middle transition hover:bg-marun/10"
                                                    :class="suaraAktifId === 'ucapan-' + p.id ? 'bg-marun text-krem' : 'text-marun/70'"
                                                    :aria-label="suaraAktifId === 'ucapan-' + p.id ? 'Hentikan suara' : 'Dengarkan ucapan Etek'"
                                                    title="Dengarkan (suara AI Etek)">
                                                <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M11 5 6 9H2v6h4l5 4zM15.5 8.5a5 5 0 0 1 0 7M18.5 6a8.5 8.5 0 0 1 0 12"/>
                                                </svg>
                                            </button>
                                        </p>
                                        <p class="balon-komik balon-tamu !px-2.5 !py-1.5 text-center text-xs font-semibold leading-snug">
                                            <span x-text="a.tamu.ucapan"></span>
                                            <button type="button" x-show="bisaSuara" x-on:click="bacakan('tamu-' + p.id, a.tamu.ucapan, p.kode_hubungan, a.tamu.tokoh)"
                                                    class="ml-0.5 inline-flex size-5 items-center justify-center rounded-full align-middle transition hover:bg-marun/10"
                                                    :class="suaraAktifId === 'tamu-' + p.id ? 'bg-marun text-krem' : 'text-marun/70'"
                                                    :aria-label="suaraAktifId === 'tamu-' + p.id ? 'Hentikan suara' : 'Dengarkan ucapan tokoh'"
                                                    title="Dengarkan (suara AI)">
                                                <svg viewBox="0 0 24 24" class="size-3" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M11 5 6 9H2v6h4l5 4zM15.5 8.5a5 5 0 0 1 0 7M18.5 6a8.5 8.5 0 0 1 0 12"/>
                                                </svg>
                                            </button>
                                        </p>
                                        <div class="sosok-komik sosok-depan">
                                            <img :src="a.mimik" alt="" class="tokoh-masuk relative z-[1] w-full" width="112" height="150">
                                        </div>
                                        <div class="sosok-komik sosok-belakang">
                                            <img :src="a.tamu.img" alt="" class="tokoh-tamu relative z-[1] w-full" width="96" height="120">
                                        </div>
                                    </div>
                                </template>
                            </div>
                            <div class="relative flex max-w-full pt-5">
                                <template x-if="p.jenis_kartu === 'jalur'">@include('kartu.jalur')</template>
                                <template x-if="p.jenis_kartu === 'tanya_balik'">@include('kartu.tanya-balik')</template>
                                <template x-if="p.jenis_kartu === 'adat'">@include('kartu.adat')</template>
                                <template x-if="p.jenis_kartu === 'nada'">@include('kartu.nada')</template>
                                <template x-if="p.jenis_kartu === 'tolak'">@include('kartu.tolak')</template>
                            </div>
                        </div>
                    </template>
                </div>
            </template>
            <div x-show="memuat" x-cloak x-transition.opacity.duration.300ms class="panel-komik flex items-end gap-1">
                <img src="/img/komik/etek-pikir.webp" alt="Etek sedang berpikir" class="-mb-1 -ml-1 w-24 shrink-0 sm:w-28" width="112" height="150">
                <div class="balon-komik balon-pikir mb-4 flex-1"><x-pemuat-tenun /></div>
            </div>
        </div>

        {{-- kolom ketik (selalu terlihat) --}}
        <form class="shrink-0 bg-krem/95 px-4 pb-4 pt-3 shadow-[0_-10px_24px_-20px_rgba(90,40,10,.5)]" x-on:submit.prevent="modeSapa ? kirimSapa() : kirim()">
            {{-- pilih mode: tanya ke Etek atau coba sapa kerabat; saat menyapa, pilihan penerima muncul di sebelahnya --}}
            <div class="mb-2 flex min-h-10 flex-wrap items-center gap-2">
                <div class="inline-flex shrink-0 rounded-full bg-marun/[.07] p-1" role="tablist" aria-label="Mode">
                    <button type="button" role="tab" :aria-selected="!modeSapa" x-on:click="modeSapa = false; $nextTick(() => $refs.kolom.focus())"
                            class="inline-flex min-h-8 items-center gap-1.5 rounded-full px-3.5 text-xs font-semibold transition duration-300"
                            :class="!modeSapa ? 'bg-white text-marun shadow-sm' : 'text-arang/60 hover:text-marun'">
                        <svg viewBox="0 0 24 24" class="size-3.5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/></svg>
                        Tanya Etek
                    </button>
                    <button type="button" role="tab" :aria-selected="modeSapa" x-on:click="modeSapa = true; $nextTick(() => $refs.kolom.focus())"
                            class="inline-flex min-h-8 items-center gap-1.5 rounded-full px-3.5 text-xs font-semibold transition duration-300"
                            :class="modeSapa ? 'bg-white text-marun shadow-sm' : 'text-arang/60 hover:text-marun'">
                        <svg viewBox="0 0 24 24" class="size-3.5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h16v12H4zM4 7l8 6 8-6"/></svg>
                        Coba sapa dia
                    </button>
                </div>
                <div x-show="modeSapa" x-cloak x-transition.opacity class="flex min-w-[12rem] flex-1 items-center gap-2">
                    <label for="penerima" class="shrink-0 text-xs font-semibold text-arang/60">ke</label>
                    <select id="penerima" x-model="penerima" class="min-h-9 min-w-0 flex-1 rounded-full border border-marun/20 bg-white px-3 text-sm focus:border-emas focus:outline-none">
                        <template x-for="g in kelompokPenerima" :key="g.judul">
                            <optgroup :label="g.judul">
                                <template x-for="r in g.isi" :key="r.kode">
                                    <option :value="r.kode" x-text="r.label" :selected="r.kode === penerima"></option>
                                </template>
                            </optgroup>
                        </template>
                    </select>
                </div>
            </div>
            <div class="flex items-end gap-2">
                <div class="relative flex-1">
                    <label for="kolom" class="sr-only" x-text="modeSapa ? 'Tulis pesan untuk kerabatmu' : 'Tanya soal keluarga Minang'"></label>
                    <textarea id="kolom" rows="1" x-ref="kolom"
                              class="block max-h-32 min-h-[3.25rem] w-full resize-none rounded-[1.4rem] border-2 border-marun/12 bg-white px-4 py-3.5 pr-4 text-[15px] [scrollbar-width:none] sm:pr-14 shadow-sm transition duration-300 placeholder:text-arang/40 focus:border-emas focus:outline-none focus:ring-4 focus:ring-emas/20"
                              :placeholder="modeSapa ? 'Tulis pesanmu, misal: Mak, ambo pulang minggu muko yo' : 'Tanya soal keluarga Minang…'"
                              :value="modeSapa ? teksSapa : teks"
                              x-on:input="modeSapa ? (teksSapa = $event.target.value) : (teks = $event.target.value)"
                              x-on:keydown.enter="if (!$event.shiftKey) { $event.preventDefault(); modeSapa ? kirimSapa() : kirim() }"></textarea>
                    <span x-show="panjang > 150" x-cloak class="absolute bottom-3.5 right-4 text-xs tabular-nums"
                          :class="panjang > BATAS ? 'font-bold text-merah' : 'text-arang/45'" x-text="BATAS - panjang"></span>
                </div>
                <button type="button" x-on:click="toggleRekam()" :disabled="memuat"
                        class="grid size-[3.25rem] shrink-0 place-items-center rounded-full border-2 transition duration-300 disabled:opacity-40"
                        :class="merekam ? 'animate-pulse border-merah bg-merah text-krem shadow-[0_0_0_4px_rgba(200,40,30,0.22)]' : 'border-marun/20 bg-white text-marun hover:border-marun/40 hover:bg-marun/5'"
                        :aria-label="merekam ? 'Hentikan rekam suara' : 'Ucapkan lewat mikrofon'"
                        :title="merekam ? 'Sedang mendengarkan… klik untuk berhenti' : 'Bicara lewat mikrofon (Speech-to-Text)'">
                    <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="9" y="3" width="6" height="11" rx="3"/><path d="M5 11a7 7 0 0 0 14 0M12 18v3M8 21h8"/>
                    </svg>
                </button>
                <button type="submit" :disabled="memuat" class="tombol tombol-utama size-[3.25rem] shrink-0 !p-0 disabled:opacity-40" aria-label="Kirim">
                    <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </button>
            </div>
        </form>
    </section>

    {{-- tombol pohon mengambang (ponsel) --}}
    <button type="button" x-on:click="bukaPohon()" class="fixed bottom-52 right-4 z-30 grid size-14 place-items-center rounded-full bg-suku text-krem shadow-lg transition duration-500 lg:hidden"
            :class="adaHantu && 'tombol-nyala scale-110 ring-4 ring-emas/60'" aria-label="Lihat pohon keluarga">
        <svg viewBox="0 0 24 24" class="size-7" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21v-7M12 14c-4 0-7-2.5-7-6a7 7 0 0 1 14 0c0 3.5-3 6-7 6zM9 21h6"/></svg>
        <span x-show="adaHantu" class="absolute -right-0.5 -top-0.5 size-4 rounded-full border-2 border-krem bg-emas"></span>
    </button>

    {{-- pembagi yang bisa digeser antara chat dan pohon (desktop) --}}
    <div class="group hidden cursor-col-resize select-none items-center justify-center border-x border-marun/10 bg-krem-tua/50 transition-colors hover:bg-emas/25 lg:flex"
         x-on:pointerdown="mulaiGeserPembagi($event)"
         x-on:dblclick="resetPembagi()"
         role="separator" aria-orientation="vertical" aria-label="Ubah lebar panel tanya dan pohon"
         title="Seret untuk mengatur lebar · klik dua kali untuk reset">
        <span class="h-12 w-1 rounded-full bg-marun/25 transition-colors group-hover:bg-marun/70"></span>
    </div>

    {{-- ================= POHON ================= --}}
    <section class="fixed inset-0 z-50 min-h-0 flex-col bg-krem lg:static lg:z-auto lg:flex"
             :class="panelPohon ? 'flex' : 'hidden lg:flex'"
             x-on:keydown.escape.window="panelPohon = false"
             aria-label="Pohon keluarga">
        <div class="flex shrink-0 items-center gap-3 px-4 py-3 shadow-[0_8px_20px_-18px_rgba(90,40,10,.5)]">
            <div>
                <h2 class="font-display text-xl font-semibold" x-text="pohonTeman ? 'Pohon kiriman teman' : 'Pohon keluargaku'"></h2>
                <p class="text-xs text-arang/60"><span x-text="isiPohon.length"></span> dari <span x-text="MAKS_ANGGOTA"></span> orang · berubah hanya setelah kamu tekan <b>Simpan</b></p>
            </div>
            <div class="ml-auto flex items-center gap-1">
                <button type="button" x-on:click="bagikanPohon()" class="flex min-h-10 items-center gap-1.5 rounded-full bg-[#25d366]/12 px-3 text-xs font-semibold text-[#128c4a] transition hover:bg-[#25d366]/20" title="Bagikan pohon lewat WhatsApp">
                    <svg viewBox="0 0 24 24" class="size-4" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2c-1.5 0-3-.4-4.3-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.2-.4.3-.4.8-1.3.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.4.1-.6.3-.2.2-.8.8-.8 2s.8 2.3 1 2.5c.1.2 1.7 2.6 4.1 3.6 1.5.7 2.1.7 2.9.6.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.2-1.2-.1-.1-.3-.2-.5-.3z"/></svg>
                    <span class="hidden sm:inline">Bagikan</span>
                </button>
                <button type="button" x-show="!pohonTeman" x-on:click="aturUlangPohon()" class="whitespace-nowrap min-h-10 rounded-full px-3 text-xs text-arang/60 transition hover:bg-marun/10 hover:text-arang">Atur ulang</button>
                <button type="button" x-on:click="panelPohon = false" class="tombol tombol-utama !min-h-10 text-xs lg:!hidden">Tutup</button>
            </div>
        </div>
        <div x-show="pohonTeman" x-cloak x-transition class="flex flex-wrap items-center gap-2 bg-emas/15 px-4 py-2 text-xs text-arang/80">
            <span>Ini pohon yang dibagikan temanmu. Pohonmu sendiri tidak berubah.</span>
            <span class="ml-auto flex gap-1.5">
                <button type="button" x-on:click="pakaiPohonTeman()" class="rounded-full bg-marun px-3 py-1.5 font-semibold text-krem hover:bg-merah">Salin ke pohonku</button>
                <button type="button" x-on:click="lihatPohonku()" class="rounded-full px-3 py-1.5 font-semibold text-marun ring-1 ring-marun/30 hover:bg-marun/5">Lihat pohonku</button>
            </span>
        </div>

        <div x-ref="panggung" class="pohon-panggung relative min-h-0 flex-1" role="img" aria-label="Pohon keluarga. Kiri pihak ibu, kanan pihak ayah, atas generasi lebih tua.">
            {{-- langit, bukit, awan --}}
            <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-[#fdf3dc] via-[#fbf3e1] to-[#f1e0b9]" aria-hidden="true"></div>
            <div class="pointer-events-none absolute right-[12%] top-[8%] size-24 rounded-full bg-[radial-gradient(closest-side,rgba(255,228,150,.9),rgba(255,228,150,0))]" aria-hidden="true"></div>
            <svg class="pointer-events-none absolute inset-x-0 bottom-[7%] h-[38%] w-full" viewBox="0 0 800 200" preserveAspectRatio="none" aria-hidden="true">
                <path d="M0 120 C120 60 200 90 300 70 S 480 20 560 60 S 720 50 800 80 V200 H0z" fill="#d9c9a0" opacity=".45"/>
                <path d="M0 150 C140 110 260 140 380 120 S 600 100 800 130 V200 H0z" fill="#cdb98a" opacity=".5"/>
            </svg>
            <div class="awan pointer-events-none absolute left-[8%] top-[9%] h-8 w-32 rounded-full bg-white/70 blur-[3px]" aria-hidden="true"></div>
            <div class="awan pointer-events-none absolute right-[10%] top-[20%] h-6 w-24 rounded-full bg-white/60 blur-[3px]" style="animation-delay:-20s" aria-hidden="true"></div>
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-[9%] bg-gradient-to-b from-[#d6bc88] to-[#c4a56f]" aria-hidden="true"></div>

            <div x-ref="kamera" class="pohon-kamera">
                <div x-ref="bingkai" class="pohon-bingkai">
                    <div x-ref="bayangJatuh" class="pohon-bayang-jatuh" aria-hidden="true"><img src="/img/pohon.webp" alt=""></div>
                    <div x-ref="bayangDasar" class="pohon-bayang-dasar" aria-hidden="true"></div>
                    <div x-ref="goyang" class="pohon-goyang">
                        <div class="aura-zona rumah" aria-hidden="true"></div>
                        <div class="aura-zona bako" aria-hidden="true"></div>
                        <img src="/img/pohon.webp" alt="" class="pohon-img">
                        <img x-ref="mahkota" src="/img/pohon.webp" alt="" class="pohon-mahkota" aria-hidden="true">
                        <div class="cahaya-daun" aria-hidden="true">
                            <span style="left:22%;top:14%;width:22%;height:16%"></span>
                            <span style="left:55%;top:8%;width:18%;height:14%;animation-delay:-3s"></span>
                            <span style="left:38%;top:34%;width:16%;height:12%;animation-delay:-6s"></span>
                        </div>
                        <svg x-ref="svgPohon" class="pohon-garis" viewBox="0 0 789 977" preserveAspectRatio="none" aria-hidden="true">
                            <g data-garis></g>
                        </svg>
                        <x-atap-gonjong x-show="isiPohon.length || adaHantu" x-transition.opacity id="rumah" warna="#2f6b3f" label="Rumah gadang · garis ibu" style="left: 25%" />
                        <x-atap-gonjong x-show="isiPohon.length || adaHantu" x-transition.opacity id="bako" warna="#b45309" label="Rumah bako · pihak ayah" style="left: 75%" />
                        <div x-ref="lapisSimpul" class="absolute inset-0 z-[3]"></div>
                    </div>
                    <div x-ref="lapisDaun" class="pointer-events-none absolute inset-0 overflow-visible" aria-hidden="true"></div>
                </div>
            </div>

            {{-- pohon masih kosong (pengguna baru) --}}
            <div x-show="!isiPohon.length && !pesan.length && !memuat" x-cloak x-transition.opacity.duration.400ms
                 class="pointer-events-none absolute inset-x-0 top-[18%] z-[5] mx-auto w-[min(20rem,85%)] rounded-3xl bg-white/90 p-4 text-center shadow-lg ring-1 ring-emas/30 backdrop-blur">
                <p class="font-display text-lg font-semibold">Pohonmu masih kosong</p>
                <p class="mt-1 text-sm text-arang/65">Tanyakan satu orang keluargamu. Jalurnya akan menyala di sini, lalu tekan <b>Simpan ke pohon</b>.</p>
            </div>

            {{-- kontrol zoom --}}
            <div class="kontrol-pohon absolute right-3 top-1/2 -translate-y-1/2" data-kontrol>
                <button type="button" x-on:click="zoomPohon(1.45)" aria-label="Perbesar"><svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 6v12M6 12h12"/></svg></button>
                <button type="button" x-on:click="zoomPohon(1 / 1.45)" aria-label="Perkecil" class="border-y border-arang/10"><svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M6 12h12"/></svg></button>
                <button type="button" x-on:click="resetKamera()" aria-label="Lihat seluruh pohon"><svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/></svg></button>
            </div>

            {{-- legenda --}}
            <div class="pointer-events-none absolute bottom-3 left-3 space-y-1 rounded-2xl bg-white/85 p-3 text-[11px] font-medium shadow-sm backdrop-blur">
                <p class="flex items-center gap-1.5 text-suku"><x-ikon-gonjong class="h-3.5 w-4" /> <span class="text-arang">Satu suku (garis ibu)</span></p>
                <p class="flex items-center gap-1.5 text-bako"><svg viewBox="0 0 16 16" class="size-3.5" aria-hidden="true"><path d="M3 13C3 7 7 3 13 3c0 6-4 10-10 10zM3 13l6-6" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg> <span class="text-arang">Bako (keluarga ayah)</span></p>
                <p class="flex items-center gap-1.5 text-lain"><svg viewBox="0 0 16 16" class="size-3.5" aria-hidden="true"><circle cx="8" cy="9.5" r="4.5" fill="none" stroke="currentColor" stroke-width="1.6"/></svg> <span class="text-arang">Suku lain (lewat nikah)</span></p>
                <p class="flex items-center gap-1.5"><span class="size-3.5 rounded border-2 border-dashed border-emas"></span> Baru, belum disimpan</p>
            </div>
            <p class="pointer-events-none absolute bottom-3 right-3 hidden rounded-full bg-white/70 px-3 py-1 text-[11px] text-arang/55 backdrop-blur sm:block">Gulir untuk zoom · seret untuk geser · klik dua kali untuk melihat semua</p>

            {{-- detail simpul --}}
            <div x-show="infoDipilih" x-cloak
                 x-transition:enter="transition duration-500 ease-[cubic-bezier(.22,1,.36,1)]" x-transition:enter-start="translate-y-4 opacity-0"
                 x-transition:leave="transition duration-200" x-transition:leave-end="opacity-0"
                 class="absolute inset-x-3 top-3 z-10 rounded-3xl bg-white p-4 shadow-xl ring-1 ring-emas/30 sm:left-auto sm:right-16 sm:w-80" data-kontrol>
                <template x-if="infoDipilih">
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="font-display text-2xl font-semibold text-marun" x-text="infoDipilih.sapaan[0]"></p>
                                <p class="text-sm text-arang/60" x-text="infoDipilih.nama"></p>
                            </div>
                            <span class="shrink-0 rounded-full px-2.5 py-1 text-xs font-bold"
                                  :class="{ sasuku: 'bg-suku-muda text-suku', bako: 'bg-bako-muda text-bako', suku_lain: 'bg-lain-muda text-lain' }[infoDipilih.posisi]"
                                  x-text="POSISI[infoDipilih.posisi].nama"></span>
                        </div>
                        <p class="mt-2 text-sm leading-relaxed" x-text="infoDipilih.peran"></p>
                        <p x-show="infoDipilih.sapaan.length > 1" class="mt-2 text-xs text-arang/60">Juga: <span x-text="infoDipilih.sapaan.slice(1).join(', ')"></span></p>
                        <div class="mt-3 flex items-center justify-between">
                            <button type="button" class="min-h-10 text-sm font-semibold text-merah hover:underline" x-on:click="hapusAnggota(dipilih)">Hapus dari pohon</button>
                            <button type="button" class="min-h-10 rounded-full px-3 text-sm text-arang/60 hover:bg-arang/5" x-on:click="dipilih = null">Tutup</button>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </section>

    <div x-show="notifikasi" x-cloak x-transition.opacity.duration.300ms class="fixed bottom-28 left-1/2 z-[60] -translate-x-1/2 rounded-full bg-arang px-5 py-2.5 text-sm text-krem shadow-lg md:bottom-8" role="status" x-text="notifikasi"></div>
</div>
@endsection
