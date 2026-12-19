@extends('layouts.app', ['judul' => 'Sapaan keluarga Minang'])

@section('isi')
<div x-data="beranda">

    {{-- ===== TIRAI SONGKET (sekali per sesi) ===== --}}
    <div x-show="!tiraiTerbuka" class="pointer-events-none fixed inset-0 z-[100] overflow-hidden" aria-hidden="true">
        <div x-ref="tiraiKiri" class="tirai absolute inset-y-0 left-0 w-1/2 border-r-4 border-emas"></div>
        <div x-ref="tiraiKanan" class="tirai absolute inset-y-0 right-0 w-1/2 border-l-4 border-emas"></div>
        <div x-ref="kilauTirai" class="absolute inset-0 -translate-x-full bg-gradient-to-r from-transparent via-[#ffe7a6]/50 to-transparent"></div>
    </div>

    {{-- ===== HERO ===== --}}
    <section class="relative isolate overflow-hidden">
        <canvas x-ref="jejak" class="pointer-events-none absolute inset-0 z-20 size-full" aria-hidden="true"></canvas>

        {{-- langit & partikel benang emas --}}
        <div class="absolute inset-0 -z-10 bg-gradient-to-b from-[#fbf1dc] via-krem to-[#f3e4c3]"></div>
        <div class="tekstur-tenun absolute inset-0 -z-10 opacity-[.18]"></div>
        <div class="absolute inset-0 -z-10 overflow-hidden" aria-hidden="true">
            @for ($i = 0; $i < 22; $i++)
                <span class="benang-emas" style="left: {{ ($i * 37) % 100 }}%; animation-delay: -{{ ($i * 1.7) % 14 }}s; animation-duration: {{ 11 + ($i % 6) * 1.5 }}s"></span>
            @endfor
        </div>
        <div class="awan absolute left-[6%] top-[12%] -z-10 h-10 w-44 rounded-full bg-white/80 blur-sm" aria-hidden="true"></div>
        <div class="awan absolute right-[12%] top-[22%] -z-10 h-8 w-36 rounded-full bg-white/70 blur-sm" style="animation-delay: -25s" aria-hidden="true"></div>

        {{-- Bukit Barisan 3 lapis (parallax) --}}
        <svg data-kedalaman="0.4" class="absolute inset-x-[-4%] bottom-[22%] -z-10 h-[38%] w-[108%]" viewBox="0 0 1200 300" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 220 L120 120 L210 170 L330 60 L450 160 L560 90 L700 180 L820 70 L950 150 L1060 100 L1200 170 V300 H0z" fill="#d9c7a6" opacity=".55"/>
        </svg>
        <svg data-kedalaman="0.8" class="absolute inset-x-[-4%] bottom-[12%] -z-10 h-[34%] w-[108%]" viewBox="0 0 1200 300" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 240 C150 120 260 200 380 140 S 600 60 720 150 S 960 110 1080 160 L1200 140 V300 H0z" fill="#b9a27a" opacity=".55"/>
        </svg>
        <svg data-kedalaman="1.4" class="absolute inset-x-[-4%] bottom-0 -z-10 h-[24%] w-[108%]" viewBox="0 0 1200 200" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 120 C200 60 380 130 600 90 S 980 50 1200 100 V200 H0z" fill="#8c7451" opacity=".55"/>
        </svg>

        <div class="mx-auto grid max-w-7xl items-end gap-8 px-5 pb-10 pt-10 md:grid-cols-[1.15fr_1fr] md:pb-16 md:pt-16">
            <div class="relative z-10 pb-4 md:pb-16">
                <p class="mb-4 inline-flex items-center gap-2 rounded-full bg-white/70 px-3 py-1.5 text-xs font-semibold text-marun ring-1 ring-emas/40">
                    <x-ikon-gonjong class="h-3.5 w-4" /> Kekerabatan Minangkabau
                </p>
                <h1 class="font-display text-[3.4rem] font-semibold leading-[0.95] tracking-tight sm:text-7xl lg:text-[5.6rem]" style="perspective: 600px" aria-label="Panggil Apo?">
                    @foreach (mb_str_split('Panggil') as $h)<span data-huruf class="inline-block">{{ $h }}</span>@endforeach
                    <br class="sm:hidden"><span class="hidden sm:inline"> </span>
                    <span class="kilau-emas inline-block">@foreach (mb_str_split('Apo?') as $h)<span data-huruf class="inline-block">{{ $h }}</span>@endforeach</span>
                </h1>
                <p class="mt-6 max-w-lg text-lg leading-relaxed text-arang/80">
                    Chatbot umum menebak. <b class="text-arang">Panggil Apo?</b> menghitung hubunganmu dengan aturan adat, lalu menunjukkannya di pohonmu.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('tanya') }}" data-pindah="kiri" class="tombol tombol-utama tombol-nyala px-7 text-base">Mulai Tanya</a>
                    <a href="{{ route('main') }}" data-pindah="kiri" class="tombol tombol-garis px-7 text-base">Coba Main</a>
                </div>
            </div>

            <div class="relative h-[25rem] sm:h-[30rem] md:h-[34rem]">
                {{-- rumah gadang dengan gonjong bercahaya --}}
                <div data-kedalaman="1" class="absolute bottom-2 right-[-6%] w-[66%] md:right-[-10%]">
                    <div class="relative">
                        <span class="gonjong-nyala absolute left-[8%] top-[0%] size-[18%] rounded-full" aria-hidden="true"></span>
                        <span class="gonjong-nyala absolute left-[33%] top-[5%] size-[16%] rounded-full" style="animation-delay: -1.6s" aria-hidden="true"></span>
                        <img src="/img/rumah-gadang.webp" alt="Rumah gadang" class="relative w-full drop-shadow-[0_18px_22px_rgba(70,40,15,.3)]">
                    </div>
                </div>
                {{-- Jam Gadang di kejauhan --}}
                <img data-kedalaman="0.6" src="/img/jam-gadang.webp" alt="" aria-hidden="true" class="absolute bottom-[18%] left-[2%] w-[19%] opacity-80 drop-shadow-[0_10px_12px_rgba(70,40,15,.2)]">
                {{-- Etek --}}
                <div class="absolute bottom-0 left-[16%] w-[42%] md:left-[12%]">
                    <x-etek />
                </div>
            </div>
        </div>
        <div class="pita-pucuak opacity-90"></div>
    </section>

    {{-- ===== FITUR ===== --}}
    <section class="mx-auto max-w-7xl px-5 py-16 md:py-24">
        <x-garis-ukir class="mb-6" />
        <div class="mx-auto max-w-2xl text-center" data-ungkap-grup>
            <h2 class="ungkap font-display text-4xl font-semibold tracking-tight md:text-5xl">Bukan sekadar menjawab</h2>
            <p class="ungkap mt-4 text-lg text-arang/75">Setiap jawaban dihitung, bisa ditelusuri, dan langsung terlihat di keluargamu sendiri.</p>
        </div>

        <div class="mt-12 grid gap-6 md:grid-cols-3" data-ungkap-grup>
            {{-- 1. kartu bisa dibalik --}}
            <article class="ungkap group rounded-3xl bg-white p-6 shadow-sm ring-1 ring-emas/20 transition hover:-translate-y-1 hover:shadow-lg">
                <div class="relative grid h-44 place-items-center overflow-hidden rounded-2xl bg-krem-tua" style="perspective: 800px" aria-hidden="true">
                    <div class="pratinjau-balik relative h-28 w-44" style="transform-style: preserve-3d">
                        <div class="absolute inset-0 grid place-items-center rounded-xl bg-[#fffaf0] shadow ring-2 ring-emas" style="backface-visibility:hidden">
                            <div class="text-center"><p class="text-[9px] font-bold uppercase tracking-widest text-arang/40">Panggil dia</p><p class="font-display text-2xl font-semibold text-marun">Pak Etek</p></div>
                        </div>
                        <div class="absolute inset-0 rounded-xl bg-arang p-3 text-[10px] text-krem shadow ring-2 ring-emas" style="backface-visibility:hidden; transform: rotateY(180deg)">
                            <p class="text-emas">Aku → Ibu → Etek → suaminya</p><p class="mt-1 text-krem/70">Urang sumando di kaum ibu. Sumber S01, S02.</p>
                        </div>
                    </div>
                </div>
                <h3 class="mt-5 font-display text-2xl font-semibold">Kartu yang bisa dibalik</h3>
                <p class="mt-2 text-arang/70">Depannya jawaban singkat. Balik untuk melihat langkah, posisi suku, peran, dan sumbernya.</p>
            </article>

            {{-- 2. pohon menyala --}}
            <article class="ungkap group rounded-3xl bg-white p-6 shadow-sm ring-1 ring-emas/20 transition hover:-translate-y-1 hover:shadow-lg">
                <div class="relative h-44 overflow-hidden rounded-2xl bg-gradient-to-b from-krem to-[#efe0bd]" aria-hidden="true">
                    <img src="/img/pohon.webp" alt="" class="pratinjau-pohon absolute bottom-[-8%] left-1/2 h-[118%] -translate-x-1/2" style="transform-origin: 50% 90%">
                    <span class="titik-nyala absolute left-[39%] top-[30%]"></span>
                    <span class="titik-nyala absolute left-[60%] top-[30%]" style="animation-delay: .5s"></span>
                    <span class="titik-nyala absolute left-[31%] top-[46%]" style="animation-delay: 1s"></span>
                    <span class="absolute left-1/2 top-[68%] -translate-x-1/2 rounded-md bg-marun px-2 py-0.5 font-display text-xs text-krem">Aku</span>
                </div>
                <h3 class="mt-5 font-display text-2xl font-semibold">Pohon menyala</h3>
                <p class="mt-2 text-arang/70">Jalur dari kamu ke kerabat itu menyala di pohonmu. Hijau satu suku, oranye bako.</p>
            </article>

            {{-- 3. penilai nada --}}
            <article class="ungkap group rounded-3xl bg-white p-6 shadow-sm ring-1 ring-emas/20 transition hover:-translate-y-1 hover:shadow-lg">
                <div class="relative grid h-44 place-items-center overflow-hidden rounded-2xl bg-krem-tua" aria-hidden="true">
                    <svg viewBox="0 0 200 110" class="w-48">
                        <path d="M10 100 A90 90 0 0 1 36 36 L57 57 A60 60 0 0 0 40 100z" fill="#efe7d8"/>
                        <path d="M37 35 A90 90 0 0 1 99 10 L99 40 A60 60 0 0 0 58 56z" fill="#f6e3b4"/>
                        <path d="M101 10 A90 90 0 0 1 163 35 L142 56 A60 60 0 0 0 101 40z" fill="#efe7d8"/>
                        <path d="M164 36 A90 90 0 0 1 190 100 L160 100 A60 60 0 0 0 143 57z" fill="#efe7d8"/>
                        <g transform="translate(100 100)"><g class="pratinjau-jarum"><path d="M-3 0 L0 -80 L3 0z" fill="#1a1512"/></g><circle r="7" fill="#9b1c1c" stroke="#e5a823" stroke-width="2"/></g>
                    </svg>
                </div>
                <h3 class="mt-5 font-display text-2xl font-semibold">Penilai nada</h3>
                <p class="mt-2 text-arang/70">Tulis pesan untuk mamak atau mertua. Meter kato nan ampek bilang sudah pas atau belum.</p>
            </article>
        </div>
    </section>

    {{-- ===== AJAKAN ===== --}}
    <section class="relative overflow-hidden bg-marun text-krem">
        <div class="tekstur-tenun absolute inset-0 opacity-20" aria-hidden="true"></div>
        <div class="relative mx-auto grid max-w-7xl items-center gap-8 px-5 py-14 md:grid-cols-[1fr_auto]" data-ungkap-grup>
            <div>
                <h2 class="ungkap font-display text-4xl font-semibold">Kumpul keluarga tanpa takut salah sapa.</h2>
                <p class="ungkap mt-3 max-w-xl text-krem/80">Tanya sekali, simpan di pohonmu, lalu latih lewat mini game 1–2 menit.</p>
            </div>
            <div class="ungkap flex items-end gap-4">
                <x-kerbau class="w-28" />
                <a href="{{ route('tanya') }}" data-pindah="kiri" class="tombol bg-emas px-7 text-base text-arang hover:bg-[#f0bb3c]">Mulai Tanya</a>
            </div>
        </div>
    </section>

    <footer class="mx-auto flex max-w-7xl flex-wrap items-center gap-4 px-5 py-8 text-sm text-arang/60">
        <span>Panggil Apo? · Tekinfo Hackathon 2026</span>
        <a href="{{ route('sumber') }}" class="ml-auto font-semibold text-marun hover:underline">Sumber &amp; Lisensi</a>
        <a href="{{ route('kesehatan') }}" class="font-semibold text-marun hover:underline">Mode Demo</a>
    </footer>
</div>
@endsection
