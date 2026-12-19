@extends('layouts.app', ['judul' => 'Tanya'])

@section('isi')
<div x-data="tanya" class="mx-auto grid w-full max-w-[1500px] flex-1 md:h-[calc(100dvh-4rem)] lg:grid-cols-[2fr_3fr]">

    {{-- ================= CHAT (40%) ================= --}}
    <section class="flex h-[calc(100dvh-4rem-4rem)] min-h-0 flex-col md:h-auto lg:border-r lg:border-marun/10" aria-label="Percakapan">
        <div class="flex items-center gap-2 border-b border-marun/10 bg-emas/12 px-4 py-2 text-xs text-arang/75">
            <span class="size-2 shrink-0 rounded-full bg-emas" aria-hidden="true"></span>
            <span><b>Mode contoh:</b> jawaban dari data contoh, belum dari AI.</span>
            <a href="{{ route('kesehatan') }}" class="ml-auto shrink-0 font-semibold text-marun hover:underline">Mode demo</a>
        </div>

        <div x-ref="riwayat" class="flex-1 space-y-5 overflow-y-auto overscroll-contain px-4 py-6" aria-live="polite">
            <template x-for="p in pesan" :key="p.id">
                <div>
                    <template x-if="p.peran === 'user'">
                        <div class="flex flex-col items-end" x-init="$el.animate([{ opacity: 0, transform: 'translateX(24px)' }, { opacity: 1, transform: 'none' }], { duration: 380, easing: 'cubic-bezier(.34,1.56,.64,1)' })">
                            <span x-show="p.untuk" class="mb-1 text-xs text-arang/50" x-text="'Pesan untuk ' + p.untuk"></span>
                            <p class="max-w-[85%] rounded-2xl rounded-br-sm bg-marun px-4 py-2.5 text-[15px] text-krem shadow-sm" x-text="p.teks"></p>
                        </div>
                    </template>
                    <template x-if="p.peran === 'ai'">
                        <div class="flex max-w-full">
                            <template x-if="p.jenis_kartu === 'sambutan'">@include('kartu.sambutan')</template>
                            <template x-if="p.jenis_kartu === 'jalur'">@include('kartu.jalur')</template>
                            <template x-if="p.jenis_kartu === 'tanya_balik'">@include('kartu.tanya-balik')</template>
                            <template x-if="p.jenis_kartu === 'adat'">@include('kartu.adat')</template>
                            <template x-if="p.jenis_kartu === 'nada'">@include('kartu.nada')</template>
                            <template x-if="p.jenis_kartu === 'tolak'">@include('kartu.tolak')</template>
                        </div>
                    </template>
                </div>
            </template>
            <div x-show="memuat" x-cloak x-transition.opacity class="max-w-md">
                <x-pemuat-tenun />
            </div>
        </div>

        {{-- kolom ketik --}}
        <form class="border-t border-marun/10 bg-krem/95 px-4 pb-4 pt-3" x-on:submit.prevent="modeSapa ? kirimSapa() : kirim()">
            <div x-show="modeSapa" x-cloak x-transition class="mb-2 flex items-center gap-2">
                <label for="penerima" class="shrink-0 text-xs font-semibold text-arang/70">Coba sapa:</label>
                <select id="penerima" x-model="penerima" class="min-h-10 flex-1 rounded-full border border-marun/20 bg-white px-3 text-sm focus:border-marun focus:outline-none">
                    <template x-for="r in daftarPenerima" :key="r.kode">
                        <option :value="r.kode" x-text="r.label" :selected="r.kode === penerima"></option>
                    </template>
                </select>
                <button type="button" x-on:click="modeSapa = false" class="min-h-10 rounded-full px-3 text-xs text-arang/60 hover:bg-marun/10">Batal</button>
            </div>
            <div class="flex items-end gap-2">
                <div class="relative flex-1">
                    <label for="kolom" class="sr-only" x-text="modeSapa ? 'Tulis pesan untuk kerabatmu' : 'Tanya soal keluarga Minang'"></label>
                    <textarea id="kolom" rows="1" x-ref="kolom"
                              class="block max-h-32 min-h-[3.25rem] w-full resize-none rounded-[1.4rem] border-2 border-marun/15 bg-white px-4 py-3.5 pr-14 text-[15px] shadow-sm transition placeholder:text-arang/40 focus:border-emas focus:outline-none focus:ring-4 focus:ring-emas/20"
                              :placeholder="modeSapa ? 'Tulis pesanmu, misal: Mak, ambo pulang minggu muko yo' : 'Tanya apa saja soal keluarga Minang…'"
                              :value="modeSapa ? teksSapa : teks"
                              x-on:input="modeSapa ? (teksSapa = $event.target.value) : (teks = $event.target.value)"
                              x-on:keydown.enter="if (!$event.shiftKey) { $event.preventDefault(); modeSapa ? kirimSapa() : kirim() }"></textarea>
                    <span x-show="panjang > 150" x-cloak class="absolute bottom-3.5 right-4 text-xs tabular-nums"
                          :class="panjang > BATAS ? 'font-bold text-merah' : 'text-arang/45'" x-text="BATAS - panjang"></span>
                </div>
                <button type="submit" :disabled="memuat" class="tombol tombol-utama size-[3.25rem] shrink-0 !p-0 disabled:opacity-40" aria-label="Kirim">
                    <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </button>
            </div>
            <div class="mt-2 flex items-center gap-2">
                <button type="button" x-on:click="modeSapa = !modeSapa; $nextTick(() => $refs.kolom.focus())"
                        class="min-h-9 rounded-full border px-3.5 text-xs font-semibold transition"
                        :class="modeSapa ? 'border-marun bg-marun text-krem' : 'border-marun/25 text-marun hover:bg-marun/10'">Coba sapa dia</button>
                <span class="text-[11px] text-arang/45">Enter untuk kirim</span>
            </div>
        </form>
    </section>

    {{-- tombol pohon mengambang (ponsel), berdenyut kalau ada simpul baru --}}
    <button type="button" x-on:click="bukaPohon()" class="fixed bottom-24 right-4 z-30 grid size-14 place-items-center rounded-full bg-suku text-krem shadow-lg lg:hidden"
            :class="adaHantu && 'tombol-nyala ring-4 ring-emas/60'" aria-label="Lihat pohon keluarga">
        <svg viewBox="0 0 24 24" class="size-7" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21v-7M12 14c-4 0-7-2.5-7-6a7 7 0 0 1 14 0c0 3.5-3 6-7 6zM9 21h6"/></svg>
        <span x-show="adaHantu" class="absolute -right-0.5 -top-0.5 size-4 rounded-full border-2 border-krem bg-emas"></span>
    </button>

    {{-- ================= POHON (60%) ================= --}}
    <section class="fixed inset-0 z-50 flex-col bg-krem lg:static lg:z-auto lg:flex"
             :class="panelPohon ? 'flex' : 'hidden lg:flex'"
             x-on:keydown.escape.window="panelPohon = false"
             aria-label="Pohon keluarga">
        <div class="flex items-center gap-3 border-b border-marun/10 px-4 py-3">
            <div>
                <h2 class="font-display text-xl font-semibold">Pohon keluargaku</h2>
                <p class="text-xs text-arang/60"><span x-text="akun.pohon.length + 1"></span> dari <span x-text="MAKS_ANGGOTA"></span> orang · berubah hanya setelah kamu tekan <b>Simpan</b></p>
            </div>
            <div class="ml-auto flex items-center gap-1">
                <button type="button" x-on:click="aturUlangPohon()" class="min-h-10 rounded-full px-3 text-xs text-arang/60 hover:bg-marun/10 hover:text-arang">Atur ulang</button>
                <button type="button" x-on:click="panelPohon = false" class="tombol tombol-utama !min-h-10 text-xs lg:!hidden">Tutup</button>
            </div>
        </div>

        <div x-ref="panggung" class="pohon-panggung relative flex-1" role="img" aria-label="Pohon keluarga. Kiri pihak ibu, kanan pihak ayah, atas generasi lebih tua.">
            {{-- bukit jauh & awan --}}
            <svg class="pointer-events-none absolute inset-x-0 bottom-[7%] h-[38%] w-full" viewBox="0 0 800 200" preserveAspectRatio="none" aria-hidden="true">
                <path d="M0 120 C120 60 200 90 300 70 S 480 20 560 60 S 720 50 800 80 V200 H0z" fill="#e9d9b5" opacity=".55"/>
                <path d="M0 150 C140 110 260 140 380 120 S 600 100 800 130 V200 H0z" fill="#e3cfa2" opacity=".6"/>
            </svg>
            <div class="awan pointer-events-none absolute left-[8%] top-[9%] h-8 w-32 rounded-full bg-white/70 blur-[2px]" aria-hidden="true"></div>
            <div class="awan pointer-events-none absolute right-[10%] top-[18%] h-6 w-24 rounded-full bg-white/60 blur-[2px]" style="animation-delay:-20s" aria-hidden="true"></div>
            {{-- tanah --}}
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-[9%] bg-gradient-to-b from-[#dcc391] to-[#cdb07a]" aria-hidden="true"></div>

            <div x-ref="kamera" class="pohon-kamera">
                <div x-ref="bingkai" class="pohon-bingkai">
                    <div x-ref="bayangJatuh" class="pohon-bayang-jatuh" aria-hidden="true"><img src="/img/pohon.webp" alt=""></div>
                    <div x-ref="bayangDasar" class="pohon-bayang-dasar" aria-hidden="true"></div>
                    <div x-ref="goyang" class="pohon-goyang">
                        <img src="/img/pohon.webp" alt="" class="pohon-img">
                        <img x-ref="mahkota" src="/img/pohon.webp" alt="" class="pohon-mahkota" aria-hidden="true">
                        <div class="cahaya-daun" aria-hidden="true">
                            <span style="left:22%;top:14%;width:22%;height:16%"></span>
                            <span style="left:55%;top:8%;width:18%;height:14%;animation-delay:-3s"></span>
                            <span style="left:38%;top:34%;width:16%;height:12%;animation-delay:-6s"></span>
                        </div>
                        <svg x-ref="svgPohon" class="pohon-garis" viewBox="0 0 789 977" preserveAspectRatio="none" aria-hidden="true">
                            <path class="zona-rumah" d="M45 470 L45 250 C 40 180 25 120 20 55 C 70 135 120 170 170 175 C 190 135 200 85 205 30 C 212 85 222 135 245 175 C 290 170 340 135 380 55 C 376 120 370 180 368 250 L368 470 Z"/>
                            <path class="zona-bako" d="M421 470 L421 250 C 419 180 413 120 409 55 C 449 135 499 170 544 175 C 569 135 579 85 589 30 C 597 85 607 135 629 175 C 679 170 729 135 769 55 C 764 120 757 180 754 250 L754 470 Z"/>
                            <g data-garis></g>
                        </svg>
                        <span class="pointer-events-none absolute left-[26%] top-[4.5%] -translate-x-1/2 whitespace-nowrap rounded-full bg-suku px-2.5 py-1 text-[10px] font-bold text-white shadow">Rumah gadang · garis ibu</span>
                        <span class="pointer-events-none absolute left-[74.6%] top-[4.5%] -translate-x-1/2 whitespace-nowrap rounded-full bg-bako px-2.5 py-1 text-[10px] font-bold text-white shadow">Rumah bako · pihak ayah</span>
                        <div x-ref="lapisSimpul" class="absolute inset-0"></div>
                    </div>
                    <div x-ref="lapisDaun" class="pointer-events-none absolute inset-0 overflow-visible" aria-hidden="true"></div>
                </div>
            </div>

            {{-- legenda: warna + ikon + label --}}
            <div class="pointer-events-none absolute bottom-3 left-3 space-y-1 rounded-xl bg-white/85 p-2.5 text-[11px] font-medium shadow-sm backdrop-blur">
                <p class="flex items-center gap-1.5 text-suku"><x-ikon-gonjong class="h-3.5 w-4" /> <span class="text-arang">Satu suku (garis ibu)</span></p>
                <p class="flex items-center gap-1.5 text-bako"><svg viewBox="0 0 16 16" class="size-3.5" aria-hidden="true"><path d="M3 13C3 7 7 3 13 3c0 6-4 10-10 10zM3 13l6-6" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg> <span class="text-arang">Bako (keluarga ayah)</span></p>
                <p class="flex items-center gap-1.5 text-lain"><svg viewBox="0 0 16 16" class="size-3.5" aria-hidden="true"><circle cx="8" cy="9.5" r="4.5" fill="none" stroke="currentColor" stroke-width="1.6"/></svg> <span class="text-arang">Suku lain (lewat nikah)</span></p>
                <p class="flex items-center gap-1.5"><span class="size-3.5 rounded border-2 border-dashed border-emas"></span> Belum disimpan</p>
            </div>
            <p class="pointer-events-none absolute bottom-3 right-3 hidden text-[11px] text-arang/45 sm:block">Gulir untuk perbesar · seret untuk geser · klik dua kali untuk kembali</p>

            {{-- detail simpul --}}
            <div x-show="infoDipilih" x-cloak
                 x-transition:enter="transition duration-300 ease-[cubic-bezier(.34,1.56,.64,1)]" x-transition:enter-start="translate-y-4 opacity-0"
                 x-transition:leave="transition duration-150" x-transition:leave-end="opacity-0"
                 class="absolute inset-x-3 top-3 z-10 rounded-2xl bg-white p-4 shadow-xl ring-1 ring-emas/30 sm:left-auto sm:right-3 sm:w-80">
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

    {{-- notifikasi --}}
    <div x-show="notifikasi" x-cloak x-transition.opacity class="fixed bottom-28 left-1/2 z-[60] -translate-x-1/2 rounded-full bg-arang px-5 py-2.5 text-sm text-krem shadow-lg md:bottom-8" role="status" x-text="notifikasi"></div>
</div>
@endsection
