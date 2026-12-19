@extends('layouts.app', ['judul' => 'Main'])

@section('isi')
<div class="mx-auto w-full max-w-6xl px-4 py-8 md:py-12" x-data>

    {{-- ===== STRIP: XP, level, pelita streak, misi ===== --}}
    <section class="grid gap-4 md:grid-cols-[1.3fr_1fr]" data-ungkap-grup>
        <div class="ungkap flex items-center gap-5 rounded-3xl bg-white p-5 shadow-sm ring-1 ring-emas/20">
            {{-- pelita: apinya membesar sesuai streak --}}
            <div class="flex flex-col items-center" :aria-label="`Beruntun ${$store.akun.streak} hari`">
                <svg viewBox="0 0 60 70" class="h-16 w-14" aria-hidden="true">
                    <g class="api-pelita" :style="`--besar:${Math.min(1.6, .7 + $store.akun.streak * .12)}`" style="transform-box: fill-box">
                        <path d="M30 8c6 9 10 14 10 21a10 10 0 0 1-20 0c0-7 4-12 10-21z" fill="#e8731a"/>
                        <path d="M30 18c3 5 5 8 5 12a5 5 0 0 1-10 0c0-4 2-7 5-12z" fill="#ffd56a"/>
                    </g>
                    <path d="M8 46h44c-2 10-10 16-22 16S10 56 8 46z" fill="#b7841a"/>
                    <path d="M8 46h44" stroke="#7a4a2a" stroke-width="2"/>
                    <path d="M22 62h16l3 6H19z" fill="#7a4a2a"/>
                </svg>
                <p class="text-xs font-bold text-bako"><span x-text="$store.akun.streak"></span> hari</p>
            </div>
            <div class="flex-1">
                <div class="flex items-baseline justify-between">
                    <p class="font-display text-2xl font-semibold">Level <span x-text="$store.akun.level"></span></p>
                    <p class="text-sm tabular-nums text-arang/60"><span x-text="$store.akun.xp"></span> / <span x-text="$store.akun.xpLevelIni"></span> XP</p>
                </div>
                {{-- bilah XP berisi cairan emas --}}
                <div class="relative mt-2 h-4 overflow-hidden rounded-full bg-krem-tua ring-1 ring-emas/30" role="progressbar" :aria-valuenow="$store.akun.persenLevel" aria-valuemin="0" aria-valuemax="100">
                    <div class="bilah-cair absolute inset-y-0 left-0 rounded-full transition-[width] duration-700 ease-out" :style="`width:${$store.akun.persenLevel}%`"></div>
                </div>
                <p class="mt-2 text-xs text-arang/55">Main dan tanya untuk mengumpulkan XP.</p>
            </div>
        </div>

        <div class="ungkap rounded-3xl bg-arang p-5 text-krem shadow-sm">
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-emas">Misi hari ini</p>
            <p class="mt-1 font-display text-xl font-semibold" x-text="$store.akun.misiHariIni.judul"></p>
            <div class="mt-3 h-2.5 overflow-hidden rounded-full bg-krem/15">
                <div class="h-full rounded-full bg-emas transition-[width] duration-700" :style="`width:${$store.akun.misi.progres / $store.akun.misiHariIni.target * 100}%`"></div>
            </div>
            <p class="mt-2 text-xs text-krem/70">
                <span x-text="$store.akun.misi.progres"></span>/<span x-text="$store.akun.misiHariIni.target"></span>
                · <span x-text="$store.akun.misi.selesai ? 'Selesai! +' + $store.akun.misiHariIni.xp + ' XP' : 'Hadiah ' + $store.akun.misiHariIni.xp + ' XP'"></span>
            </p>
        </div>
    </section>

    {{-- ===== GAME ===== --}}
    <section class="mt-8 grid gap-6 md:grid-cols-2">

        {{-- ---------- TEBAK SAPAAN ---------- --}}
        <div x-data="tebakSapaan" class="relative">
            <article x-show="!aktif && !selesai" class="ungkap group overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-emas/20 transition hover:-translate-y-1 hover:shadow-lg">
                <div class="relative h-48 overflow-hidden bg-gradient-to-br from-suku-muda to-krem" aria-hidden="true">
                    <div class="absolute left-6 top-6 space-y-2">
                        <span class="block w-40 rounded-xl bg-white px-3 py-2 text-sm font-semibold shadow">Saudara laki-laki ibu?</span>
                        <span class="pratinjau-pilihan block w-28 rounded-xl bg-suku px-3 py-2 text-sm font-bold text-white shadow">Mamak</span>
                        <span class="block w-28 rounded-xl bg-white/80 px-3 py-2 text-sm shadow">Sumando</span>
                    </div>
                    <x-kerbau class="absolute -bottom-2 right-4 w-32" />
                    <div class="absolute inset-x-0 bottom-0 h-2 pita-pucuak"></div>
                </div>
                <div class="p-6">
                    <h2 class="font-display text-3xl font-semibold">Tebak Sapaan</h2>
                    <p class="mt-2 text-arang/70">8 soal, 10 detik tiap soal. Jawab cepat dapat bonus XP.</p>
                    <button type="button" x-on:click="mulai()" class="tombol tombol-utama tombol-nyala mt-5">Main sekarang</button>
                </div>
            </article>

            {{-- permainan --}}
            <article x-show="aktif" x-cloak class="rounded-3xl bg-white p-5 shadow-lg ring-1 ring-emas/30 md:p-6">
                <div class="flex items-center justify-between text-sm">
                    <p class="font-semibold">Soal <span x-text="i + 1"></span>/<span x-text="soal.length"></span></p>
                    <button type="button" x-on:click="keluar()" class="min-h-10 rounded-full px-3 text-arang/60 hover:bg-arang/5">Keluar</button>
                </div>
                {{-- pewaktu: kain songket yang terurai --}}
                <div class="relative mt-2 h-3 overflow-hidden rounded-full bg-krem-tua" :class="sisa <= 0 && 'kerbau-geleng'">
                    <div class="absolute inset-y-0 left-0 rounded-full transition-[width,background-color] duration-100 ease-linear"
                         :style="`width:${sisa * 10}%; background: ${warnaWaktu} var(--motif-pucuak) repeat-x 0 0 / 14px 9px`"></div>
                </div>
                <template x-if="s">
                    <div>
                        <p class="mt-5 min-h-[3.5rem] font-display text-xl font-semibold leading-snug" x-text="s.soal"></p>
                        <div class="mt-4 grid grid-cols-2 gap-2.5">
                            <template x-for="pil in pilihan" :key="pil">
                                <button type="button" x-on:click="jawab(pil, $el)" :disabled="dijawab !== null"
                                        class="min-h-14 rounded-2xl border-2 px-3 text-[15px] font-semibold transition duration-300"
                                        :class="dijawab === null ? 'border-emas/40 bg-[#fffaf0] hover:-translate-y-0.5 hover:border-emas'
                                              : pil === s.benar ? 'border-suku bg-suku text-white [transform:rotateX(360deg)]'
                                              : pil === dijawab ? 'border-merah bg-merah/10 text-merah' : 'border-arang/10 opacity-50'"
                                        x-text="pil"></button>
                            </template>
                        </div>
                        <div class="mt-4 flex items-end gap-3" x-show="dijawab !== null" x-transition>
                            <x-kerbau class="w-16 shrink-0" ::data-gaya="kerbau" />
                            <div class="flex-1 rounded-2xl bg-krem-tua p-3 text-sm">
                                <p class="font-semibold" :class="dijawab === s.benar ? 'text-suku' : 'text-merah'" x-text="dijawab === s.benar ? 'Betul!' : (dijawab === '' ? 'Waktu habis.' : 'Belum tepat.')"></p>
                                <p class="mt-0.5 text-arang/75" x-text="s.jelas"></p>
                                <a x-show="dijawab !== s.benar" :href="`/tanya?q=${encodeURIComponent(s.soal)}`" class="mt-1 inline-block font-semibold text-marun hover:underline">Lihat kartunya</a>
                            </div>
                        </div>
                        <button type="button" x-show="dijawab !== null" x-on:click="lanjut()" class="tombol tombol-utama mt-4 w-full" x-text="i < soal.length - 1 ? 'Lanjut' : 'Lihat hasil'"></button>
                    </div>
                </template>
            </article>

            {{-- hasil --}}
            <article x-show="selesai" x-cloak class="rounded-3xl bg-white p-6 text-center shadow-lg ring-1 ring-emas/30">
                <x-kerbau gaya="senang" class="mx-auto w-28" />
                <p class="mt-2 text-sm text-arang/60">Skor kamu</p>
                <p x-ref="skorAkhir" class="font-display text-6xl font-semibold tabular-nums text-marun" x-text="skorTampil"></p>
                <p class="mt-1 text-arang/70"><span x-text="benarJumlah"></span> dari <span x-text="soal.length"></span> benar · +<span x-text="xpSesi + 10"></span> XP</p>
                <div class="mx-auto mt-4 h-3 max-w-xs overflow-hidden rounded-full bg-krem-tua">
                    <div class="bilah-cair h-full rounded-full transition-[width] duration-1000" :style="`width:${$store.akun.persenLevel}%`"></div>
                </div>
                <div class="mt-6 flex justify-center gap-2">
                    <button type="button" x-on:click="mulai()" class="tombol tombol-utama">Main lagi</button>
                    <button type="button" x-on:click="keluar()" class="tombol tombol-garis">Selesai</button>
                </div>
            </article>
        </div>

        {{-- ---------- SOPAN ATAU TIDAK? ---------- --}}
        <div x-data="sopanTidak" class="relative">
            <article x-show="!aktif && !selesai" class="ungkap group overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-emas/20 transition hover:-translate-y-1 hover:shadow-lg">
                <div class="relative grid h-48 place-items-center overflow-hidden bg-gradient-to-br from-bako-muda to-krem" aria-hidden="true">
                    <div class="pratinjau-geser w-56 rounded-2xl bg-white p-4 shadow-lg ring-2 ring-emas/40">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-arang/40">Untuk: Mamak</p>
                        <p class="mt-1 text-sm font-medium">Den indak bisa datang, ado urusan.</p>
                    </div>
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 rounded-full bg-merah/90 px-2.5 py-1 text-xs font-bold text-white">Tidak</span>
                    <span class="absolute right-4 top-1/2 -translate-y-1/2 rounded-full bg-suku px-2.5 py-1 text-xs font-bold text-white">Sopan</span>
                    <div class="absolute inset-x-0 bottom-0 h-2 pita-pucuak"></div>
                </div>
                <div class="p-6">
                    <h2 class="font-display text-3xl font-semibold">Sopan atau Tidak?</h2>
                    <p class="mt-2 text-arang/70">Geser kanan kalau sopan, kiri kalau tidak. 20 kalimat dari data tim.</p>
                    <button type="button" x-on:click="mulai()" class="tombol tombol-utama tombol-nyala mt-5">Main sekarang</button>
                </div>
            </article>

            <article x-show="aktif" x-cloak class="rounded-3xl bg-white p-5 shadow-lg ring-1 ring-emas/30 md:p-6">
                <div class="flex items-center justify-between text-sm">
                    <p class="font-semibold">Kalimat <span x-text="i + 1"></span>/<span x-text="dek.length"></span></p>
                    <button type="button" x-on:click="keluar()" class="min-h-10 rounded-full px-3 text-arang/60 hover:bg-arang/5">Keluar</button>
                </div>
                <div class="relative mt-4 grid min-h-56 place-items-center overflow-hidden rounded-2xl bg-krem-tua p-4">
                    <template x-if="k">
                        <div x-ref="kartuGeser" class="w-full max-w-sm cursor-grab touch-none select-none rounded-2xl bg-white p-5 shadow-lg transition-shadow active:cursor-grabbing"
                             :style="!hasil && `transform: translateX(${dx}px) rotate(${dx / 14}deg); box-shadow: 0 10px 30px -12px rgba(0,0,0,.3), 0 0 0 3px ${dx > 30 ? 'rgba(47,107,63,.7)' : dx < -30 ? 'rgba(200,40,30,.7)' : 'rgba(229,168,35,.3)'}`"
                             x-on:pointerdown="tekan($event)" x-on:pointermove="seret($event)" x-on:pointerup="lepas()" x-on:pointercancel="lepas()">
                            <p class="text-[11px] font-bold uppercase tracking-widest text-arang/45">Untuk: <span x-text="k.untuk"></span></p>
                            <p class="mt-2 text-lg font-medium leading-snug" x-text="k.teks"></p>
                        </div>
                    </template>
                    <div x-show="hasil" x-transition class="absolute inset-0 grid place-items-center p-5" x-ref="umpan">
                        <div class="w-full max-w-sm rounded-2xl bg-white p-5 shadow-lg">
                            <p class="font-display text-2xl font-semibold" :class="hasil?.benar ? 'text-suku' : 'text-merah'" x-text="hasil?.benar ? 'Tepat!' : 'Kurang tepat'"></p>
                            <p class="mt-1 text-sm text-arang/75">
                                Gaya kalimatnya <b x-text="k && LABEL_NADA[k.label].nama"></b><span x-text="k && ' (' + LABEL_NADA[k.label].ket + ')'"></span>.
                                Untuk <span x-text="k?.untuk"></span>, yang pas adalah <b x-text="k && LABEL_NADA[k.seharusnya].nama"></b>,
                                jadi kalimat ini <b x-text="k?.sopan ? 'sopan' : 'kurang sopan'"></b>.
                            </p>
                            <button type="button" x-on:click="lanjut()" class="tombol tombol-utama mt-4 w-full" x-text="i < dek.length - 1 ? 'Lanjut' : 'Lihat hasil'"></button>
                        </div>
                    </div>
                </div>
                <div class="mt-4 grid grid-cols-2 gap-2.5" x-show="!hasil">
                    <button type="button" x-on:click="pilih(false)" class="tombol min-h-14 border-2 border-merah/40 bg-merah/5 text-merah">← Tidak sopan</button>
                    <button type="button" x-on:click="pilih(true)" class="tombol min-h-14 border-2 border-suku/40 bg-suku/5 text-suku">Sopan →</button>
                </div>
            </article>

            <article x-show="selesai" x-cloak class="rounded-3xl bg-white p-6 text-center shadow-lg ring-1 ring-emas/30">
                <x-kerbau gaya="senang" class="mx-auto w-28" />
                <p class="mt-2 font-display text-5xl font-semibold text-marun"><span x-text="benarJumlah"></span>/<span x-text="dek.length"></span></p>
                <p class="mt-1 text-arang/70">kalimat kamu nilai dengan tepat</p>
                <div class="mt-6 flex justify-center gap-2">
                    <button type="button" x-on:click="mulai()" class="tombol tombol-utama">Main lagi</button>
                    <button type="button" x-on:click="keluar()" class="tombol tombol-garis">Selesai</button>
                </div>
            </article>
        </div>
    </section>
    <p class="mt-6 text-center text-xs text-arang/45">Soal Tebak Sapaan dari tab AI 2, kalimat dari tab AI 3. Datanya belum dicek penutur asli.</p>
</div>
@endsection
