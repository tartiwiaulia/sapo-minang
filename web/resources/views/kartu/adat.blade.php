{{-- Kartu Adat: bingkai ukiran kayu, terbuka seperti buku (halaman mengipas) --}}
<div x-data="kartu" data-jenis="adat" class="kartu-3d w-full max-w-md" x-on:keydown="tekan($event)"
     x-on:touchstart.passive="mulaiGeser($event)" x-on:touchend="p.ditemukan && akhirGeser($event)">
    <template x-if="!p.ditemukan">
        <div class="flex items-end gap-3">
            <x-kerbau gaya="bingung" class="w-16 shrink-0" />
            <div class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-arang/10">
                <p class="font-display text-lg font-semibold" x-text="p.kartu.depan.judul"></p>
                <p class="mt-1 text-sm text-arang/70" x-text="p.kartu.depan.ringkas"></p>
            </div>
        </div>
    </template>
    <template x-if="p.ditemukan">
        <div class="kartu-putar" x-ref="putar">
            <div class="sisi halaman-kipas isolate" :inert="terbalik">
                <div class="bingkai-kayu h-full">
                    <article x-ref="depan" tabindex="0" x-on:click="ketuk($event)" class="kilat-petunjuk relative h-full cursor-pointer rounded-xl bg-[#fbf3e2] p-5 outline-none">
                        <div class="relative z-[3]">
                            <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-kayu/70">Kartu adat</p>
                            <p class="mt-1 font-display text-2xl font-semibold text-kayu" x-text="p.kartu.depan.judul"></p>
                            <p class="mt-2 line-clamp-[8] text-[15px] leading-relaxed text-arang/80" x-text="p.kartu.depan.ringkas"></p>
                            <div class="mt-4 flex items-center justify-between gap-2">
                                <button type="button" x-on:click="balik()" class="tombol-balik">
                                    <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12a8 8 0 0 1 14-5.3M20 12a8 8 0 0 1-14 5.3M18 3v4h-4M6 21v-4h4"/></svg>
                                    Balik · baca selengkapnya
                                </button>
                                <span class="text-[11px] text-arang/50" x-text="p.kartu.belakang?.perlu_revisi ? 'Sumber masih terbatas' : 'Belum dicek penutur asli'"></span>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
            <div class="sisi sisi-belakang" :inert="!terbalik">
                <div class="bingkai-kayu h-full">
                    <article x-ref="belakang" tabindex="-1" x-on:click="ketuk($event)" class="relative h-full max-h-[26rem] cursor-pointer overflow-y-auto overscroll-contain rounded-xl bg-[#fbf3e2] p-5 outline-none">
                        <div class="flex items-center justify-between">
                            <p class="font-display text-lg font-semibold text-kayu" x-text="p.kartu.depan.judul"></p>
                            <button type="button" x-on:click="balik()" class="min-h-11 rounded-full px-3 text-sm font-semibold text-marun hover:bg-marun/10">Tutup</button>
                        </div>
                        <template x-for="(para, i) in p.kartu.belakang.paragraf" :key="i"><p class="mt-2 text-sm leading-relaxed text-arang/85" x-text="para"></p></template>
                        <div class="mt-3 flex flex-wrap items-center gap-1.5 text-xs">
                            <span class="text-arang/55">Sumber:</span>
                            <template x-for="s in p.kartu.belakang.sumber" :key="s">
                                <a :href="`/sumber#${s}`" class="rounded bg-kayu/10 px-1.5 py-0.5 font-mono text-kayu hover:bg-emas" x-text="s"></a>
                            </template>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </template>
</div>
