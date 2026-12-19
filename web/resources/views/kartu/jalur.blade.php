{{-- Kartu Jalur: depan = sapaan besar; belakang = langkah, posisi suku, peran, sumber --}}
<div x-data="kartu" data-jenis="jalur" class="kartu-3d w-full max-w-md"
     x-on:keydown="tekan($event)" x-on:touchstart.passive="mulaiGeser($event)" x-on:touchend="akhirGeser($event)">
    <div class="kartu-putar" x-ref="putar">

        {{-- DEPAN --}}
        <div class="sisi bingkai-songket" :inert="terbalik">
            <article x-ref="depan" tabindex="0" x-on:click="ketuk($event)" class="kilat-petunjuk relative flex h-full cursor-pointer flex-col rounded-[19px] bg-[#fffaf0] p-5 pb-6 outline-none"
                     :aria-label="`Kartu jawaban: panggil dia ${p.kartu.depan.sapaan}. Tekan Enter untuk melihat alasannya.`">
                <div class="relative z-[3] flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-arang/45">Panggil dia</p>
                        <p class="font-display text-[2.6rem] font-semibold leading-none text-marun" x-text="p.kartu.depan.sapaan"></p>
                        <p class="mt-2 text-[15px] text-arang/75" x-text="p.kartu.depan.ringkas"></p>
                    </div>
                    <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-bold"
                          :class="{ sasuku: 'bg-suku-muda text-suku', bako: 'bg-bako-muda text-bako', suku_lain: 'bg-lain-muda text-lain' }[p.kartu.belakang.posisi_suku]">
                        <template x-if="p.kartu.belakang.posisi_suku === 'sasuku'"><x-ikon-gonjong class="h-3.5 w-4" /></template>
                        <span x-text="p.kartu.belakang.posisi_nama"></span>
                    </span>
                </div>
                <p x-show="p.kartu.depan.variasi.length" class="relative z-[3] mt-3 text-sm text-arang/70">
                    Juga dipanggil: <span class="font-semibold text-arang" x-text="p.kartu.depan.variasi.join(' · ')"></span>
                </p>
                <div class="relative z-[3] mt-4 flex flex-wrap items-center gap-2">
                    <button type="button" x-show="p.boleh_simpan && !p.tersimpan" x-on:click="simpan(p, $el)" class="tombol tombol-utama tombol-nyala text-sm">
                        <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                        Simpan ke pohon
                    </button>
                    <span x-show="p.tersimpan" class="inline-flex min-h-11 items-center gap-1.5 rounded-full bg-suku-muda px-4 text-sm font-semibold text-suku">✓ Sudah di pohonmu</span>
                    <span x-show="!p.tersimpan && p.alasan_tidak_simpan === 'sudah_ada'" class="text-sm text-arang/60">Sudah ada di pohonmu</span>
                    <span x-show="!p.tersimpan && p.alasan_tidak_simpan === 'pohon_penuh'" class="text-sm text-arang/60">Pohon penuh (maks 15 orang)</span>
                    <button type="button" x-on:click="balik()" class="tombol-balik" aria-label="Balik kartu untuk melihat alasan">
                        <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12a8 8 0 0 1 14-5.3M20 12a8 8 0 0 1-14 5.3M18 3v4h-4M6 21v-4h4"/></svg>
                        Balik kartu · Kenapa?
                    </button>
                </div>
                {{-- jalur singkat di sisi depan, supaya kartu tidak kosong --}}
                <div class="relative z-[3] mt-auto pt-4">
                    <p class="mb-1.5 text-[11px] font-bold uppercase tracking-[0.16em] text-arang/40">Jalurnya</p>
                    <div class="flex flex-wrap items-center gap-1 text-xs font-semibold">
                        <span class="rounded-full bg-marun px-2.5 py-1 text-krem">Kamu</span>
                        <template x-for="(l, i) in p.kartu.belakang.langkah" :key="i">
                            <span class="flex items-center gap-1">
                                <svg viewBox="0 0 24 24" class="size-3.5 text-emas" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                                <span class="rounded-full px-2.5 py-1" :class="i === p.kartu.belakang.langkah.length - 1 ? 'bg-emas/25 text-arang' : 'bg-arang/[.06] text-arang/70'" x-text="l"></span>
                            </span>
                        </template>
                    </div>
                </div>
                <div class="relative z-[3] mt-3 flex flex-wrap gap-1.5 text-[11px]">
                    <span class="rounded-full bg-arang/5 px-2 py-0.5 text-arang/60">Datanya belum dicek penutur asli</span>
                    <span x-show="p.kartu.belakang.perlu_revisi" class="rounded-full bg-oranye/15 px-2 py-0.5 font-semibold text-bako">Sumber terbatas</span>
                </div>
                <span class="tekstur-tenun pointer-events-none absolute inset-0 rounded-[19px] opacity-[.18]" aria-hidden="true"></span>
                <span class="sudut-lipat" aria-hidden="true"></span>
            </article>
        </div>

        {{-- BELAKANG --}}
        {{-- sisi belakang mengikuti tinggi sisi depan (isinya bisa digulir), supaya depan tidak menyisakan ruang kosong --}}
        <div class="sisi sisi-belakang belakang-ikut-depan bingkai-songket" :inert="!terbalik">
            <article x-ref="belakang" tabindex="-1" x-on:click="ketuk($event)" class="tanpa-gulir relative h-full cursor-pointer overflow-y-auto overscroll-contain rounded-[19px] bg-arang p-5 text-krem outline-none">
                <div class="tekstur-tenun pointer-events-none absolute inset-0 opacity-[.07]" aria-hidden="true"></div>
                <div class="relative flex items-center justify-between">
                    <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-krem/55">Kenapa <span x-text="p.kartu.depan.sapaan"></span>?</p>
                    <button type="button" x-on:click="balik()" class="inline-flex min-h-10 items-center gap-1.5 rounded-full px-3 text-sm font-semibold text-emas transition hover:bg-krem/10">
                        <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12a8 8 0 0 1 14-5.3M18 3v4h-4"/></svg>
                        Balik lagi
                    </button>
                </div>

                {{-- langkah muncul satu per satu, garis penghubung tergambar --}}
                <ol class="relative mt-2 space-y-2 pl-6">
                    <span class="absolute bottom-3 left-[9px] top-3 w-0.5 origin-top bg-emas/60 transition-transform duration-700 ease-out"
                          :class="terbalik ? 'scale-y-100' : 'scale-y-0'" aria-hidden="true"></span>
                    <li class="relative text-sm transition duration-500" :class="terbalik ? 'translate-x-0 opacity-100' : '-translate-x-2 opacity-0'">
                        <span class="absolute -left-6 top-0.5 size-[18px] rounded-full border-2 border-emas bg-marun"></span>Kamu
                    </li>
                    <template x-for="(l, i) in p.kartu.belakang.langkah" :key="i">
                        <li class="relative text-sm transition duration-500"
                            :style="`transition-delay:${terbalik ? (i + 1) * 140 : 0}ms`"
                            :class="terbalik ? 'translate-x-0 opacity-100' : '-translate-x-2 opacity-0'">
                            <span class="absolute -left-6 top-0.5 size-[18px] rounded-full border-2 border-emas"
                                  :class="i === p.kartu.belakang.langkah.length - 1 ? 'bg-emas' : 'bg-arang'"></span>
                            <span x-text="l"></span>
                        </li>
                    </template>
                </ol>

                {{-- jawaban "kenapa sapaannya begitu" dulu, baru posisi adat sebagai tambahan --}}
                <template x-if="kenapa(p).jawab">
                    <div class="relative mt-3">
                        <p class="text-sm leading-relaxed" x-text="kenapa(p).jawab"></p>
                        <p x-show="kenapa(p).variasi.length" class="mt-2 text-xs leading-relaxed text-krem/70">
                            Sapaan lain yang juga dipakai: <span class="font-semibold text-emas" x-text="kenapa(p).variasi.join(', ')"></span>
                        </p>
                    </div>
                </template>
                <template x-if="!kenapa(p).jawab && p.kartu.belakang.catatan">
                    <p class="relative mt-3 text-sm leading-relaxed" x-text="p.kartu.belakang.catatan"></p>
                </template>
                <div class="relative mt-3 rounded-xl bg-krem/[.06] px-3 py-2.5 text-xs leading-relaxed text-krem/75">
                    <p><span class="font-semibold text-krem/90">Posisinya dalam adat:</span> <span x-text="p.kartu.belakang.alasan"></span></p>
                    <p class="mt-1" x-text="p.kartu.belakang.peran"></p>
                </div>
                <div class="relative mt-3 flex flex-wrap items-center gap-1.5 text-xs">
                    <span class="text-krem/55">Sumber:</span>
                    <template x-for="s in p.kartu.belakang.sumber" :key="s">
                        <a :href="`/sumber#${s}`" class="rounded bg-krem/10 px-1.5 py-0.5 font-mono hover:bg-emas hover:text-arang" x-text="s"></a>
                    </template>
                </div>
            </article>
        </div>
    </div>
    <p class="mt-1.5 pl-2 text-[11px] text-arang/45">Ketuk kartu atau geser ke atas untuk membalik</p>
</div>
