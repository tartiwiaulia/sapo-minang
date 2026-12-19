{{-- Kartu Nada: meter kato nan ampek. Jarum berayun dengan pegas, segmen terdeteksi terisi
     gelombang emas, bendera jatuh di segmen yang diharapkan, kata yang perlu diganti berubah saat saran diterapkan. --}}
<div x-data="kartu" data-jenis="nada" class="w-full max-w-md">
    <div x-data="meterNada(p)" class="bingkai-songket">
        <article class="relative rounded-[19px] bg-[#fffaf0] p-5">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-arang/45">Nada pesanmu untuk <span x-text="p.penerima_sapaan"></span></p>
                    <p class="mt-1 font-display text-2xl font-semibold" :class="p.cocok ? 'text-suku' : 'text-merah'"
                       x-text="p.cocok ? 'Sudah pas!' : (p.label === 'mandata' ? 'Terlalu santai untuk ' + p.penerima_sapaan : 'Kurang pas untuk ' + p.penerima_sapaan)"></p>
                </div>
                <span x-show="!p.yakin" class="shrink-0 rounded-full bg-arang/5 px-2.5 py-1 text-[11px] text-arang/60">Kurang yakin</span>
            </div>

            {{-- meter (segmen dibuat Blade; x-for/x-if Alpine tidak jalan di dalam SVG) --}}
            @php
                $urut = ['mandaki', 'manurun', 'mandata', 'malereang'];
                $nama = ['Mandaki', 'Manurun', 'Mandata', 'Malereang'];
                $titik = fn ($r, $a) => sprintf('%.2f %.2f', 100 + $r * cos($a), 100 + $r * sin($a));
                $busur = function ($i) use ($titik) {
                    $a0 = M_PI + $i * M_PI / 4 + 0.025;
                    $a1 = M_PI + ($i + 1) * M_PI / 4 - 0.025;
                    return 'M' . $titik(92, $a0) . ' A92 92 0 0 1 ' . $titik(92, $a1) . ' L' . $titik(62, $a1) . ' A62 62 0 0 0 ' . $titik(62, $a0) . ' Z';
                };
            @endphp
            <svg viewBox="-42 -16 284 130" class="mx-auto mt-2 w-full max-w-[19rem]" role="img"
                 :aria-label="`Meter nada: terdeteksi ${LABEL_NADA[p.label].nama}, seharusnya ${LABEL_NADA[p.label_seharusnya].nama}`">
                <defs>
                    <clipPath :id="`seg-${p.id}`"><path :d="busur(URUT.indexOf(p.label))"/></clipPath>
                </defs>
                @foreach ($urut as $i => $lab)
                    <path d="{{ $busur($i) }}" :fill="p.label === '{{ $lab }}' ? '#f6e3b4' : '#efe7d8'" stroke="#fffaf0" stroke-width="1"/>
                    @php $a = M_PI + ($i + 0.5) * M_PI / 4; @endphp
                    <text x="{{ round(100 + 112 * cos($a), 2) }}" y="{{ round(100 + 112 * sin($a) + 3, 2) }}" text-anchor="middle" font-size="9.5" font-weight="700"
                          :fill="p.label === '{{ $lab }}' ? '#9b1c1c' : '#7d6c55'">{{ $nama[$i] }}</text>
                @endforeach
                {{-- gelombang emas mengisi segmen terdeteksi --}}
                <g :clip-path="`url(#seg-${p.id})`">
                    <g x-ref="air">
                        <path class="gelombang-emas" d="M-60 6 q 15 -8 30 0 t 30 0 t 30 0 t 30 0 t 30 0 t 30 0 t 30 0 t 30 0 t 30 0 t 30 0 V 120 H -60 Z" fill="#e5a823" opacity=".9"/>
                    </g>
                </g>
                {{-- bendera di segmen yang diharapkan --}}
                <g x-show="!p.cocok" :transform="`translate(${titikBendera(p.label_seharusnya).x} ${titikBendera(p.label_seharusnya).y - 6})`">
                    <g x-ref="bendera">
                        <line x1="0" y1="0" x2="0" y2="-16" stroke="#1a1512" stroke-width="1.4"/>
                        <path d="M0 -16 l11 4 -11 4z" fill="#2f6b3f"/>
                    </g>
                </g>
                {{-- jarum --}}
                <g transform="translate(100 100)">
                    <g x-ref="jarum" style="transform: rotate(-90deg)">
                        <path d="M-3 0 L0 -84 L3 0 Z" fill="#1a1512"/>
                    </g>
                    <circle r="7" fill="#9b1c1c" stroke="#e5a823" stroke-width="2"/>
                </g>
            </svg>
            <div class="-mt-1 flex justify-center gap-4 text-xs text-arang/65">
                <span>Terdeteksi: <b class="text-marun" x-text="LABEL_NADA[p.label].nama"></b></span>
                <span x-show="!p.cocok">Seharusnya: <b class="text-suku" x-text="LABEL_NADA[p.label_seharusnya].nama"></b></span>
            </div>

            {{-- kalimat dengan kata yang perlu diganti --}}
            <p class="mt-4 rounded-xl bg-white px-3 py-2.5 text-[15px] leading-relaxed ring-1 ring-arang/10">
                <template x-for="(t, i) in tokens()" :key="i">
                    <span>
                        <template x-if="!t.baru"><span x-text="t.teks"></span></template>
                        <template x-if="t.baru">
                            <span class="relative inline-grid align-baseline">
                                <span class="col-start-1 row-start-1 underline decoration-merah decoration-wavy decoration-2 underline-offset-4 transition duration-500"
                                      :class="diterapkan ? '-translate-y-3 opacity-0' : 'animate-pulse'" x-text="t.teks"></span>
                                <span class="col-start-1 row-start-1 font-semibold text-suku transition duration-500"
                                      :class="diterapkan ? 'translate-y-0 opacity-100' : 'translate-y-3 opacity-0'" x-text="t.baru"></span>
                            </span>
                        </template>
                    </span>
                </template>
            </p>
            <p class="mt-3 text-sm leading-relaxed text-arang/80" x-text="p.saran"></p>
            <div class="mt-4 flex flex-wrap gap-2">
                <button type="button" x-show="p.kata_diganti.length && !diterapkan" x-on:click="terapkan()" class="tombol tombol-utama text-sm">Terapkan saran</button>
                <button type="button" x-show="diterapkan" x-on:click="pakaiKalimat(kalimatBaru(), p.penerima_kode)" class="tombol tombol-utama text-sm">Pakai kalimat ini</button>
                <button type="button" x-on:click="pakaiKalimat(p.teks, p.penerima_kode)" class="tombol tombol-garis text-sm">Tulis ulang</button>
            </div>
            <p class="mt-3 text-[11px] text-arang/45">Meter contoh, belum dari model AI 3. Aturan penerima ke gaya masih usulan.</p>
        </article>
    </div>
</div>
