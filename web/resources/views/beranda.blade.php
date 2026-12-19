@extends('layouts.app', ['judul' => 'Sapaan keluarga Minang', 'atasFooter' => '#9b1c1c'])

@php
    $nada = [
        ['kode' => 'mandaki', 'nama' => 'Mandaki', 'arti' => 'Mendaki: ke yang lebih tua', 'untuk' => 'Amak, Apak, Mamak, Etek', 'contoh' => 'Assalamualaikum Mak, ambo pulang minggu muko.', 'id' => 'KNA-001', 'warna' => 'from-[#b42323] to-[#7d1414]', 'ikon' => 'M4 18 12 6l8 12'],
        ['kode' => 'manurun', 'nama' => 'Manurun', 'arti' => 'Menurun: ke yang lebih muda', 'untuk' => 'Adiak, kamanakan, anak', 'contoh' => 'Nak, jan lupo makan dulu sabalun main kalua.', 'id' => 'KNA-114', 'warna' => 'from-[#2f6b3f] to-[#1f4a2b]', 'ikon' => 'M4 6l8 12 8-12'],
        ['kode' => 'mandata', 'nama' => 'Mandata', 'arti' => 'Mendatar: ke yang sebaya', 'untuk' => 'Kawan, sepupu sebaya', 'contoh' => 'Jadi kito ka rumah Nenek jam bara? Den jampuik yo.', 'id' => 'KNA-228', 'warna' => 'from-[#e5a823] to-[#b7841a]', 'ikon' => 'M4 12h16M15 7l5 5-5 5'],
        ['kode' => 'malereang', 'nama' => 'Malereang', 'arti' => 'Melereng: halus, tidak langsung', 'untuk' => 'Mintuo, ipar, urang sumando', 'contoh' => 'Ma, kito istirahat dulu yo, bisuak kito sambuang mangecek.', 'id' => 'KNA-365', 'warna' => 'from-[#7a4a2a] to-[#4d2c17]', 'ikon' => 'M4 17c5 0 6-10 16-10'],
    ];
    $situasi = [
        ['judul' => 'Lebaran di kampung', 'isi' => 'Puluhan kerabat datang bergantian. Ada mamak, etek, induak bako, sumando. Kamu cuma bisa senyum karena takut salah sebut.', 'ikon' => 'M3 21h18M5 21V10l7-6 7 6v11M9 21v-6h6v6'],
        ['judul' => 'Baralek keluarga', 'isi' => 'Disuruh menyambut tamu dari pihak bako. Siapa yang dipanggil Mak Tuo, siapa yang Uwo? Salah sedikit, satu ruangan menoleh.', 'ikon' => 'M12 3l2.5 5 5.5.8-4 3.9.9 5.5L12 15.6 7.1 18.2l.9-5.5-4-3.9 5.5-.8z'],
        ['judul' => 'Pesan untuk mertua', 'isi' => 'Ingin bilang tidak bisa datang tanpa terdengar kasar. Ternyata ada cara bertutur khusus: kato malereang.', 'ikon' => 'M4 5h16v10H9l-5 4z'],
    ];
@endphp

@section('isi')
<div x-data="beranda" class="overflow-x-clip">

    {{-- ===== TIRAI SONGKET (sekali per sesi) ===== --}}
    <div x-show="!tiraiTerbuka" x-transition:leave="transition-opacity duration-300" x-transition:leave-end="opacity-0" class="pointer-events-none fixed inset-0 z-[100] overflow-hidden" aria-hidden="true">
        {{-- tirai bioskop: kain beludru berlipat, tersibak dan mengumpul ke tepi --}}
        <div x-ref="tiraiKiri" class="tirai tirai-kiri absolute inset-y-0 left-0 w-[52%]"><span class="tirai-rumbai"></span></div>
        <div x-ref="tiraiKanan" class="tirai tirai-kanan absolute inset-y-0 right-0 w-[52%]"><span class="tirai-rumbai"></span></div>
        <div class="tirai-valance absolute inset-x-0 top-0 h-14"></div>
    </div>

    {{-- ===== HERO ===== --}}
    <section class="relative isolate">
        <canvas x-ref="jejak" class="pointer-events-none absolute inset-0 z-20 size-full" aria-hidden="true"></canvas>
        <div class="absolute inset-0 -z-10 bg-gradient-to-b from-[#fdf0d5] via-[#fbf3e2] to-[#f6e6c4]"></div>
        <div class="absolute -left-40 -top-40 -z-10 size-[34rem] rounded-full bg-[radial-gradient(closest-side,rgba(229,168,35,.28),transparent)]"></div>
        <div class="absolute -right-32 top-10 -z-10 size-[30rem] rounded-full bg-[radial-gradient(closest-side,rgba(200,40,30,.14),transparent)]"></div>
        <div class="absolute inset-0 -z-10 overflow-hidden" aria-hidden="true">
            @for ($i = 0; $i < 18; $i++)
                <span class="benang-emas" style="left: {{ ($i * 37) % 100 }}%; animation-delay: -{{ ($i * 1.7) % 14 }}s; animation-duration: {{ 12 + ($i % 6) * 1.5 }}s"></span>
            @endfor
        </div>
        <div class="awan absolute left-[6%] top-[12%] -z-10 h-10 w-44 rounded-full bg-white/80 blur-md" aria-hidden="true"></div>
        <div class="awan absolute right-[12%] top-[20%] -z-10 h-8 w-36 rounded-full bg-white/70 blur-md" style="animation-delay: -25s" aria-hidden="true"></div>

        {{-- Bukit Barisan 3 lapis (parallax), semua rata bawah agar tidak ada garis potong mendatar --}}
        <svg data-kedalaman="0.4" class="pointer-events-none absolute inset-x-[-4%] bottom-0 -z-10 h-[48%] w-[108%]" viewBox="0 0 1200 360" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 190 L120 90 L210 140 L330 35 L450 130 L560 60 L700 150 L820 45 L950 125 L1060 75 L1200 140 V360 H0z" fill="#b9c7b0" opacity=".5"/>
        </svg>
        <svg data-kedalaman="0.8" class="pointer-events-none absolute inset-x-[-4%] bottom-0 -z-10 h-[34%] w-[108%]" viewBox="0 0 1200 300" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 160 C150 70 260 135 380 85 S 600 20 720 100 S 960 65 1080 110 L1200 95 V300 H0z" fill="#8fab86" opacity=".55"/>
        </svg>
        <svg data-kedalaman="1.4" class="pointer-events-none absolute inset-x-[-4%] bottom-0 -z-10 h-[20%] w-[108%]" viewBox="0 0 1200 200" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 95 C220 40 420 115 640 75 S 990 35 1200 85 V200 H0z" fill="#6d9661" opacity=".65"/>
        </svg>

        <div class="mx-auto grid max-w-7xl items-end gap-6 px-5 pb-0 pt-10 md:grid-cols-[1.1fr_1fr] md:pt-14">
            <div class="relative z-10 pb-6 md:pb-24">
                <p class="mb-5 inline-flex items-center gap-2 rounded-full bg-white/80 px-3 py-1.5 text-xs font-semibold text-marun shadow-sm ring-1 ring-emas/40">
                    <x-ikon-gonjong class="h-3.5 w-4" /> Kekerabatan Minangkabau, dihitung dengan aturan adat
                </p>
                <h1 class="font-display text-[3.1rem] font-semibold tracking-tight sm:text-7xl lg:text-[5.4rem]" style="perspective: 600px" aria-label="SapoMinang">
                    <span class="merek">@foreach (mb_str_split('Sapo') as $h)<span data-huruf class="inline-block">{{ $h }}</span>@endforeach<span class="kilau-emas">@foreach (mb_str_split('Minang') as $h)<span data-huruf class="inline-block">{{ $h }}</span>@endforeach</span></span>
                </h1>
                <p class="mt-4 max-w-lg text-lg leading-relaxed text-arang/80">
                    Bingung harus memanggil siapa dengan apa? Tanya saja. SapoMinang <b class="text-arang">menghitung hubunganmu</b> dengan aturan adat, menjelaskan alasannya, lalu menumbuhkannya di <b class="text-suku">pohon keluargamu</b>.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('tanya') }}" class="tombol tombol-utama tombol-nyala px-7 text-base">Mulai Batanyo
                        <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                    <a href="{{ route('main') }}" class="tombol tombol-garis px-7 text-base">Coba Bamain</a>
                </div>
                <dl class="mt-9 flex flex-wrap gap-x-8 gap-y-3 text-sm">
                    <div><dt class="text-arang/55">Hubungan keluarga</dt><dd class="font-display text-2xl font-semibold text-marun">28</dd></div>
                    <div><dt class="text-arang/55">Gaya bertutur</dt><dd class="font-display text-2xl font-semibold text-marun">4</dd></div>
                    <div><dt class="text-arang/55">Kalimat latihan</dt><dd class="font-display text-2xl font-semibold text-marun">500+</dd></div>
                </dl>
            </div>

            <div class="relative h-[24rem] sm:h-[30rem] md:h-[35rem]">
                {{-- latar belakang kiri: Rangkiang di halaman Rumah Gadang --}}
                <div data-kedalaman="0.6" class="absolute bottom-[12%] -left-[2%] z-0 w-[26%]">
                    <span class="absolute -bottom-1 left-1/2 h-4 w-[82%] -translate-x-1/2 rounded-[50%] bg-[#2a4524]/40 blur-[5px]" aria-hidden="true"></span>
                    <img src="/img/rangkiang.webp" alt="Rangkiang" class="relative w-full opacity-95 drop-shadow-[0_10px_14px_rgba(30,45,20,.2)]">
                </div>
                {{-- tengah-kanan: Rumah Gadang --}}
                <div data-kedalaman="1" class="absolute bottom-2 right-[-4%] z-[1] w-[62%] md:right-[-6%]">
                    <div class="relative">
                        <span class="absolute bottom-[1.5%] left-1/2 h-5 w-[74%] -translate-x-1/2 rounded-[50%] bg-[#2a4524]/35 blur-[6px]" aria-hidden="true"></span>
                        <span class="gonjong-nyala absolute left-[8%] top-[0%] size-[18%] rounded-full" aria-hidden="true"></span>
                        <span class="gonjong-nyala absolute left-[33%] top-[5%] size-[16%] rounded-full" style="animation-delay: -1.6s" aria-hidden="true"></span>
                        <img src="/img/rumah-gadang.webp" alt="Rumah gadang" class="relative w-full drop-shadow-[0_14px_18px_rgba(40,50,20,.26)]">
                    </div>
                </div>
                {{-- depan kiri: Etek menempel ke ombak bawah (tepi bawahnya tertutup ombak) --}}
                <div class="absolute -bottom-16 left-[12%] z-10 w-[40%] sm:-bottom-20 md:left-[10%]">
                    <x-etek teks="Mau manggil siapa hari ini?" :bayang="false" />
                </div>
            </div>
        </div>
        {{-- sambungan lembut ke bagian gelap (di depan tepi bawah Etek) --}}
        <svg class="sambung-ombak relative z-20 -mb-px text-arang" viewBox="0 0 1440 70" preserveAspectRatio="none" aria-hidden="true"><path d="M0 40c240-40 480-40 720 0s480 40 720 0v30H0z" fill="currentColor"/></svg>
    </section>

    {{-- ===== MASALAHNYA ===== --}}
    <section class="relative bg-arang text-krem">
        <div class="tekstur-tenun pointer-events-none absolute inset-0 opacity-[.06]" aria-hidden="true"></div>
        <div class="relative mx-auto max-w-7xl px-5 py-16 md:py-20" data-ungkap-grup>
            <p class="ungkap text-xs font-bold uppercase tracking-[0.2em] text-emas">Kenapa SapoMinang ada</p>
            <h2 class="ungkap mt-3 max-w-3xl font-display text-4xl font-semibold leading-tight md:text-5xl">Salah panggil di depan keluarga besar itu <span class="text-emas">malunya awet.</span></h2>
            <p class="ungkap mt-4 max-w-2xl text-krem/70">Banyak anak muda Minang, apalagi yang besar di rantau, tidak lagi diajari sapaan kekerabatan. Padahal sapaan menunjukkan posisi: siapa satu suku, siapa bako, siapa sumando.</p>
            <div class="mt-10 grid gap-5 md:grid-cols-3">
                @foreach ($situasi as $s)
                    <article class="ungkap group rounded-3xl bg-white/[.06] p-6 ring-1 ring-white/10 transition duration-500 hover:-translate-y-1 hover:bg-white/[.09]">
                        <span class="grid size-12 place-items-center rounded-2xl bg-emas/15 text-emas transition duration-500 group-hover:scale-110 group-hover:bg-emas group-hover:text-arang">
                            <svg viewBox="0 0 24 24" class="size-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $s['ikon'] }}"/></svg>
                        </span>
                        <h3 class="mt-4 font-display text-xl font-semibold">{{ $s['judul'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-krem/65">{{ $s['isi'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
        <svg class="sambung-ombak -mb-px text-[#fbf3e2]" viewBox="0 0 1440 70" preserveAspectRatio="none" aria-hidden="true"><path d="M0 30c240 40 480 40 720 0s480-40 720 0v40H0z" fill="currentColor"/></svg>
    </section>

    {{-- ===== CARA KERJANYA: demo yang berjalan sendiri ===== --}}
    <section class="relative bg-[#fbf3e2]" x-data="caraKerja">
        <div class="mx-auto max-w-7xl px-5 py-16 md:py-24">
            <div class="mx-auto max-w-2xl text-center" data-ungkap-grup>
                <p class="ungkap text-xs font-bold uppercase tracking-[0.2em] text-marun">Cara kerjanya</p>
                <h2 class="ungkap mt-3 font-display text-4xl font-semibold tracking-tight md:text-5xl">Dari satu pertanyaan, jadi pohon keluarga</h2>
                <p class="ungkap mt-4 text-lg text-arang/70">Jawabannya tidak ditebak. AI memahami kalimatmu, lalu aturan adat yang menghitung sapaannya.</p>
            </div>

            <div class="mt-12 grid items-stretch gap-6 lg:grid-cols-[22rem_1fr]" x-on:mouseenter="jeda = true" x-on:mouseleave="jeda = false" data-ungkap-grup>
                {{-- daftar langkah --}}
                <ol class="ungkap flex flex-col gap-2.5" role="tablist" aria-label="Langkah cara kerja">
                    @foreach ([
                        ['Ketik bebas', 'Indonesia, Minang, atau campur. Boleh singkat dan salah ketik.'],
                        ['Jalurnya dihitung', 'AI mengenali jalurnya, lalu mesin aturan adat menghitung sapaannya.'],
                        ['Kartu bisa dibalik', 'Depan: sapaannya. Belakang: alasan, posisi suku, dan sumbernya.'],
                        ['Tumbuh di pohonmu', 'Cahaya mengalir dari Aku ke orangnya, lalu tinggal tekan Simpan.'],
                    ] as $i => [$judul, $isi])
                        <li>
                            <button type="button" role="tab" :aria-selected="langkah === {{ $i }}" x-on:click="pilih({{ $i }})"
                                    class="group relative w-full overflow-hidden rounded-2xl p-4 text-left transition duration-300"
                                    :class="langkah === {{ $i }} ? 'bg-white shadow-[0_14px_30px_-18px_rgba(90,40,10,.55)] ring-1 ring-emas/40' : 'hover:bg-white/60'">
                                <span class="flex items-start gap-3">
                                    <span class="grid size-9 shrink-0 place-items-center rounded-full font-display text-lg font-semibold transition duration-300"
                                          :class="langkah === {{ $i }} ? 'bg-marun text-krem' : langkah > {{ $i }} ? 'bg-suku text-white' : 'bg-arang/[.07] text-arang/50'">{{ $i + 1 }}</span>
                                    <span>
                                        <span class="block font-display text-lg font-semibold leading-tight">{{ $judul }}</span>
                                        <span class="mt-0.5 block text-sm leading-snug text-arang/65">{{ $isi }}</span>
                                    </span>
                                </span>
                                <span class="absolute inset-x-0 bottom-0 h-[3px] bg-arang/[.05]" x-show="langkah === {{ $i }}">
                                    <span class="block h-full origin-left bg-gradient-to-r from-emas to-oranye" :style="`transform: scaleX(${progres})`"></span>
                                </span>
                            </button>
                        </li>
                    @endforeach
                    <a href="{{ route('tanya', ['q' => 'suami etek dari pihak ibu aku panggil apa?']) }}" class="tombol tombol-utama mt-2 self-start">Coba sendiri</a>
                </ol>

                {{-- panggung demo --}}
                <div class="ungkap relative min-h-[23rem] overflow-hidden rounded-[2rem] bg-gradient-to-br from-white to-[#fff3da] shadow-[0_30px_60px_-40px_rgba(90,40,10,.6)] ring-1 ring-emas/25" aria-live="polite">
                    <div class="tekstur-tenun pointer-events-none absolute inset-0 opacity-[.05]" aria-hidden="true"></div>

                    {{-- 1. ketik --}}
                    <div x-show="langkah === 0" x-transition:enter="transition duration-300" x-transition:enter-start="opacity-0 translate-y-2" class="absolute inset-0 flex flex-col justify-center gap-4 p-6 md:p-10">
                        <div class="flex items-end gap-3">
                            <x-kerbau class="w-16 shrink-0" />
                            <p class="rounded-2xl rounded-bl-sm bg-white px-4 py-3 text-sm shadow-sm ring-1 ring-arang/5">Mau manggil siapa hari ini?</p>
                        </div>
                        <div class="ml-auto max-w-sm rounded-2xl rounded-br-sm bg-marun px-4 py-3 text-krem shadow-md" x-show="ketikan.length" x-transition.opacity>
                            <span x-text="ketikan"></span><span class="ml-0.5 inline-block h-4 w-0.5 animate-pulse bg-krem/80 align-middle"></span>
                        </div>
                        <div class="mt-2 flex items-center gap-2 rounded-full bg-white p-1.5 pl-4 shadow-sm ring-1 ring-emas/30">
                            <span class="flex-1 truncate text-sm text-arang/40" x-text="ketikan ? '' : 'Tanya apa saja soal keluarga Minang…'"></span>
                            <span class="grid size-9 place-items-center rounded-full bg-marun text-krem"><svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
                        </div>
                    </div>

                    {{-- 2. jalur dihitung --}}
                    <div x-show="langkah === 1" x-cloak x-transition:enter="transition duration-300" x-transition:enter-start="opacity-0 translate-y-2" class="absolute inset-0 flex flex-col items-center justify-center gap-6 p-6">
                        <p class="text-xs font-bold uppercase tracking-[0.2em] text-arang/45">Jalur yang dikenali</p>
                        <div class="flex flex-wrap items-center justify-center gap-2">
                            @foreach (['Kamu', 'Ibu', 'Saudara perempuan', 'Suaminya'] as $k => $simpul)
                                @if ($k > 0)
                                    <svg viewBox="0 0 24 24" class="size-5 transition duration-300" :class="nyala >= {{ $k }} ? 'text-emas' : 'text-arang/15'" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                                @endif
                                <span class="rounded-full px-4 py-2 text-sm font-semibold transition duration-300"
                                      :class="nyala >= {{ $k }} ? 'bg-arang text-krem shadow-[0_0_0_3px_rgba(229,168,35,.5)]' : 'bg-white text-arang/40 ring-1 ring-arang/10'">{{ $simpul }}</span>
                            @endforeach
                        </div>
                        <div class="grid w-full max-w-md grid-cols-3 gap-2 text-center text-xs" x-show="nyala >= 3" x-transition.opacity.duration.300ms>
                            <div class="rounded-2xl bg-white p-3 ring-1 ring-arang/5"><p class="text-arang/50">Sapaan</p><p class="font-display text-lg font-semibold text-marun">Pak Etek</p></div>
                            <div class="rounded-2xl bg-white p-3 ring-1 ring-arang/5"><p class="text-arang/50">Posisi</p><p class="font-display text-lg font-semibold text-lain">Suku lain</p></div>
                            <div class="rounded-2xl bg-white p-3 ring-1 ring-arang/5"><p class="text-arang/50">Peran</p><p class="font-display text-lg font-semibold">Sumando</p></div>
                        </div>
                    </div>

                    {{-- 3. kartu dibalik --}}
                    <div x-show="langkah === 2" x-cloak x-transition:enter="transition duration-300" x-transition:enter-start="opacity-0 translate-y-2" class="absolute inset-0 grid place-items-center p-6" style="perspective: 1100px">
                        <div class="relative h-60 w-full max-w-sm cursor-pointer transition-transform duration-700 ease-[cubic-bezier(.22,1,.36,1)]" style="transform-style: preserve-3d"
                             :style="`transform: rotateY(${dibalik ? 180 : 0}deg)`" x-on:click="dibalik = !dibalik">
                            <div class="bingkai-songket absolute inset-0" style="backface-visibility:hidden">
                                <div class="relative flex h-full flex-col rounded-[19px] bg-[#fffaf0] p-6">
                                    <div class="flex items-start justify-between">
                                        <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-arang/45">Panggil dia</p>
                                        <span class="rounded-full bg-lain-muda px-2.5 py-1 text-xs font-bold text-lain">Suku lain</span>
                                    </div>
                                    <p class="mt-1 font-display text-5xl font-semibold leading-none text-marun">Pak Etek</p>
                                    <p class="mt-2 text-sm text-arang/70">Suami saudara perempuan ibu</p>
                                    <p class="mt-1 text-sm text-arang/60">Juga dipanggil: <b class="text-arang">Pak Tuo · Sumando</b></p>
                                    <span class="tombol-balik mt-auto w-fit"><svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12a8 8 0 0 1 14-5.3M20 12a8 8 0 0 1-14 5.3M18 3v4h-4M6 21v-4h4"/></svg> Balik kartu · Kenapa?</span>
                                    <span class="sudut-lipat" aria-hidden="true"></span>
                                </div>
                            </div>
                            <div class="bingkai-songket absolute inset-0" style="backface-visibility:hidden; transform: rotateY(180deg)">
                                <div class="flex h-full flex-col rounded-[19px] bg-arang p-6 text-sm text-krem">
                                    <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-krem/50">Kenapa Pak Etek?</p>
                                    <ol class="mt-3 space-y-1.5 border-l-2 border-emas/60 pl-3">
                                        <li>Ibumu</li><li>saudara perempuannya</li><li class="font-semibold text-emas">suaminya → Pak Etek</li>
                                    </ol>
                                    <p class="mt-3 leading-relaxed text-krem/75">Urang sumando yang menikah masuk ke kaum ibu; dihormati di rumah istrinya meski bukan sesuku.</p>
                                    <p class="mt-auto text-xs text-krem/50">Sumber: S01, S02 · belum dicek penutur asli</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 4. tumbuh di pohon --}}
                    <div x-show="langkah === 3" x-cloak x-transition:enter="transition duration-300" x-transition:enter-start="opacity-0 translate-y-2" class="absolute inset-0 grid place-items-center p-4">
                        <svg viewBox="0 0 360 300" class="h-full max-h-[21rem] w-full" aria-label="Pohon keluarga: cahaya mengalir dari Aku ke Amak, Etek, lalu Pak Etek muncul">
                            <image href="/img/pohon.webp" x="59" y="0" width="242" height="300" preserveAspectRatio="xMidYMid meet"/>
                            <path d="M180 214 Q180 147 152 82" stroke="#e5a823" stroke-width="2.5" fill="none" opacity=".9"/>
                            <path d="M152 82 Q152 96 112 108" stroke="#e5a823" stroke-width="2.5" fill="none" opacity=".9"/>
                            <path d="M112 108 Q95 84 76 130" class="demo-garis-baru" :class="tumbuh && 'tumbuh'" stroke="#ffcf4d" stroke-width="3" stroke-dasharray="160" fill="none"/>
                            <g font-family="Plus Jakarta Sans, sans-serif" font-size="10" font-weight="700" text-anchor="middle">
                                <rect x="160" y="204" width="40" height="20" rx="6" fill="#9b1c1c" stroke="#e5a823" stroke-width="1.5"/><text x="180" y="218" fill="#fbf6ec">Kamu</text>
                                <rect x="128" y="72" width="48" height="20" rx="6" fill="#fff" stroke="#2f6b3f" stroke-width="1.5"/><text x="152" y="86" fill="#1a1512">Amak</text>
                                <rect x="90" y="98" width="44" height="20" rx="6" fill="#fff" stroke="#2f6b3f" stroke-width="1.5"/><text x="112" y="112" fill="#1a1512">Etek</text>
                                <g class="demo-simpul-baru" :class="tumbuh && 'tumbuh'">
                                    <rect x="46" y="120" width="60" height="20" rx="6" fill="#fffaf0" stroke="#e5a823" stroke-width="2" stroke-dasharray="4 3"/><text x="76" y="134" fill="#1a1512">Pak Etek</text>
                                </g>
                            </g>
                            <path x-ref="jalurDemo" d="M180 214 Q180 147 152 82 Q152 96 112 108 Q95 84 76 130" fill="none" stroke="none"/>
                            <circle x-ref="kunangDemo" r="5" cx="180" cy="214" fill="#fff6c9" opacity="0" style="filter: drop-shadow(0 0 5px #ffcf4d)"/>
                        </svg>
                        <span class="absolute bottom-5 right-5 rounded-full bg-marun px-4 py-2 text-xs font-semibold text-krem shadow-md transition duration-500" :class="tumbuh ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-2'">+ Simpan ke pohon</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== KATO NAN AMPEK ===== --}}
    <section class="relative overflow-hidden bg-gradient-to-b from-[#fbf3e2] to-[#f5e3d2]">
        <div class="mx-auto max-w-7xl px-5 pb-20 pt-4">
            <div class="grid items-end gap-6 md:grid-cols-[1fr_auto]" data-ungkap-grup>
                <div>
                    <p class="ungkap text-xs font-bold uppercase tracking-[0.2em] text-marun">Kato nan ampek</p>
                    <h2 class="ungkap mt-3 max-w-2xl font-display text-4xl font-semibold tracking-tight md:text-5xl">Empat cara bertutur, tergantung siapa lawan bicaramu</h2>
                </div>
                <a href="{{ route('tanya', ['q' => 'coba sapa mamak']) }}" class="ungkap tombol tombol-garis">Nilai pesanmu</a>
            </div>
            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4" data-ungkap-grup>
                @foreach ($nada as $n)
                    <article class="ungkap ubin-nada flex flex-col overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-black/5">
                        <div class="relative bg-gradient-to-br {{ $n['warna'] }} p-5 text-white">
                            <svg viewBox="0 0 24 24" class="absolute right-4 top-4 size-10 opacity-30" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $n['ikon'] }}"/></svg>
                            <h3 class="font-display text-2xl font-semibold">{{ $n['nama'] }}</h3>
                            <p class="text-sm text-white/80">{{ $n['arti'] }}</p>
                        </div>
                        <div class="flex flex-1 flex-col p-5">
                            <p class="text-xs font-semibold uppercase tracking-wider text-arang/45">Untuk</p>
                            <p class="text-sm font-medium">{{ $n['untuk'] }}</p>
                            <blockquote class="mt-4 flex-1 rounded-2xl bg-krem px-4 py-3 text-[15px] italic leading-relaxed text-arang/85">“{{ $n['contoh'] }}”</blockquote>
                            <p class="mt-2 text-[11px] text-arang/40">Contoh dari data tim ({{ $n['id'] }})</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===== MAIN ===== --}}
    <section class="relative bg-[#f5e3d2]">
        <div class="mx-auto grid max-w-7xl items-center gap-10 px-5 pb-20 md:grid-cols-2" data-ungkap-grup>
            <div class="ungkap order-2 md:order-1">
                <div class="relative mx-auto max-w-md">
                    <div class="panel rotate-[-3deg] p-5">
                        <p class="text-xs font-bold uppercase tracking-widest text-suku">Tebak Sapaan · Sedang</p>
                        <p class="mt-2 font-display text-xl font-semibold">Suami saudara perempuan ayah kamu panggil apa?</p>
                        <div class="mt-4 grid grid-cols-2 gap-2 text-sm font-semibold">
                            <span class="pratinjau-pilihan rounded-xl px-3 py-2.5 text-center ring-1 ring-emas/40">Pak Etek</span>
                            <span class="rounded-xl bg-krem px-3 py-2.5 text-center ring-1 ring-emas/30">Mamak</span>
                            <span class="rounded-xl bg-krem px-3 py-2.5 text-center ring-1 ring-emas/30">Kamanakan</span>
                            <span class="rounded-xl bg-krem px-3 py-2.5 text-center ring-1 ring-emas/30">Uni</span>
                        </div>
                    </div>
                    <div class="panel-marun absolute -bottom-16 -right-4 w-44 rotate-[4deg] p-4 sm:-right-12">
                        <p class="text-xs text-krem/70">Kombo</p>
                        <p class="font-display text-3xl font-semibold">×3 <span class="text-emas">kombo</span></p>
                        <p class="text-xs text-krem/70">+24 XP</p>
                    </div>
                    <x-kerbau gaya="senang" class="absolute -left-14 -top-20 w-24 drop-shadow-md" />
                </div>
            </div>
            <div class="ungkap order-1 md:order-2">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-marun">Main sambil belajar</p>
                <h2 class="mt-3 font-display text-4xl font-semibold tracking-tight md:text-5xl">Latihan 1–2 menit, makin naik makin menantang</h2>
                <ul class="mt-6 space-y-3 text-arang/80">
                    <li class="flex gap-3"><span class="mt-1 grid size-6 shrink-0 place-items-center rounded-full bg-suku text-xs font-bold text-white">1</span><span><b>Tebak Sapaan</b>: ratusan kombinasi soal dari 28 hubungan, dengan nyawa, kombo, dan petunjuk.</span></li>
                    <li class="flex gap-3"><span class="mt-1 grid size-6 shrink-0 place-items-center rounded-full bg-oranye text-xs font-bold text-white">2</span><span><b>Sopan atau Tidak?</b>: geser ratusan kalimat sehari-hari, pelajari kapan harus mandaki atau malereang.</span></li>
                    <li class="flex gap-3"><span class="mt-1 grid size-6 shrink-0 place-items-center rounded-full bg-marun text-xs font-bold text-white">3</span><span><b>Tingkat Mudah → Sulit</b> terbuka seiring level. Selesaikan 3 misi harian untuk membuka Peti Songket.</span></li>
                </ul>
                <a href="{{ route('main') }}" class="tombol tombol-utama mt-8">Mulai main</a>
            </div>
        </div>
        <svg class="sambung-ombak -mb-px text-marun" viewBox="0 0 1440 70" preserveAspectRatio="none" aria-hidden="true"><path d="M0 40c240-40 480-40 720 0s480 40 720 0v30H0z" fill="currentColor"/></svg>
    </section>

    {{-- ===== AJAKAN ===== --}}
    <section class="relative overflow-hidden bg-marun text-krem">
        <div class="tekstur-tenun absolute inset-0 opacity-15" aria-hidden="true"></div>
        <div class="absolute -right-20 -top-20 size-80 rounded-full bg-[radial-gradient(closest-side,rgba(255,213,106,.35),transparent)]" aria-hidden="true"></div>
        <div class="relative mx-auto grid max-w-7xl items-center gap-8 px-5 py-14 md:grid-cols-[1fr_auto]" data-ungkap-grup>
            <div>
                <h2 class="ungkap font-display text-4xl font-semibold md:text-5xl">Kumpul keluarga tanpa takut salah sapa.</h2>
                <p class="ungkap mt-3 max-w-xl text-krem/80">Buat akun supaya pohon keluarga, XP, dan lencanamu tersimpan.</p>
            </div>
            <div class="ungkap flex flex-wrap items-center gap-3">
                @guest
                    <a href="{{ route('daftar') }}" class="tombol bg-emas px-7 text-base text-arang hover:bg-[#f0bb3c]">Daftar gratis</a>
                    <a href="{{ route('tanya') }}" class="tombol border border-krem/40 px-7 text-base text-krem hover:bg-krem/10">Coba dulu</a>
                @else
                    <a href="{{ route('tanya') }}" class="tombol bg-emas px-7 text-base text-arang hover:bg-[#f0bb3c]">Lanjut bertanya</a>
                @endguest
            </div>
        </div>
    </section>
</div>
@endsection
