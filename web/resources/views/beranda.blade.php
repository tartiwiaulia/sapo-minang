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
    <div x-show="!tiraiTerbuka" class="pointer-events-none fixed inset-0 z-[100] overflow-hidden" aria-hidden="true">
        <div x-ref="tiraiKiri" class="tirai absolute inset-y-0 left-0 w-1/2 border-r-4 border-emas"></div>
        <div x-ref="tiraiKanan" class="tirai absolute inset-y-0 right-0 w-1/2 border-l-4 border-emas"></div>
        <div x-ref="kilauTirai" class="absolute inset-0 -translate-x-full bg-gradient-to-r from-transparent via-[#ffe7a6]/50 to-transparent"></div>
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

        {{-- Bukit Barisan 3 lapis (parallax), warna hijau-biru lembut supaya tidak sepia --}}
        <svg data-kedalaman="0.4" class="absolute inset-x-[-4%] bottom-[20%] -z-10 h-[36%] w-[108%]" viewBox="0 0 1200 300" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 220 L120 120 L210 170 L330 60 L450 160 L560 90 L700 180 L820 70 L950 150 L1060 100 L1200 170 V300 H0z" fill="#b9c7b0" opacity=".55"/>
        </svg>
        <svg data-kedalaman="0.8" class="absolute inset-x-[-4%] bottom-[10%] -z-10 h-[32%] w-[108%]" viewBox="0 0 1200 300" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 240 C150 120 260 200 380 140 S 600 60 720 150 S 960 110 1080 160 L1200 140 V300 H0z" fill="#8fab86" opacity=".55"/>
        </svg>
        <svg data-kedalaman="1.4" class="absolute inset-x-[-4%] bottom-0 -z-10 h-[22%] w-[108%]" viewBox="0 0 1200 200" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 120 C200 60 380 130 600 90 S 980 50 1200 100 V200 H0z" fill="#5f8a55" opacity=".6"/>
        </svg>

        <div class="mx-auto grid max-w-7xl items-end gap-6 px-5 pb-4 pt-10 md:grid-cols-[1.1fr_1fr] md:pt-14">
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
                    <a href="{{ route('tanya') }}" class="tombol tombol-utama tombol-nyala px-7 text-base">Mulai Tanya
                        <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                    <a href="{{ route('main') }}" class="tombol tombol-garis px-7 text-base">Coba Main</a>
                </div>
                <dl class="mt-9 flex flex-wrap gap-x-8 gap-y-3 text-sm">
                    <div><dt class="text-arang/55">Hubungan keluarga</dt><dd class="font-display text-2xl font-semibold text-marun">22</dd></div>
                    <div><dt class="text-arang/55">Gaya bertutur</dt><dd class="font-display text-2xl font-semibold text-marun">4</dd></div>
                    <div><dt class="text-arang/55">Kalimat latihan</dt><dd class="font-display text-2xl font-semibold text-marun">767</dd></div>
                </dl>
            </div>

            <div class="relative h-[24rem] sm:h-[30rem] md:h-[36rem]">
                <div data-kedalaman="1" class="absolute bottom-6 right-[-6%] w-[66%] md:right-[-8%]">
                    <div class="relative">
                        <span class="gonjong-nyala absolute left-[8%] top-[0%] size-[18%] rounded-full" aria-hidden="true"></span>
                        <span class="gonjong-nyala absolute left-[33%] top-[5%] size-[16%] rounded-full" style="animation-delay: -1.6s" aria-hidden="true"></span>
                        <img src="/img/rumah-gadang.webp" alt="Rumah gadang" class="relative w-full drop-shadow-[0_18px_22px_rgba(40,50,20,.3)]">
                    </div>
                </div>
                <img data-kedalaman="0.6" src="/img/jam-gadang.webp" alt="" aria-hidden="true" class="absolute bottom-[22%] left-[0%] w-[15%] opacity-75 drop-shadow-[0_10px_12px_rgba(40,50,20,.2)]">
                <div class="absolute bottom-2 left-[18%] w-[40%] md:left-[14%]">
                    <x-etek teks="Mau manggil siapa hari ini?" />
                </div>
            </div>
        </div>
        {{-- sambungan lembut ke bagian gelap --}}
        <svg class="sambung-ombak -mb-px text-arang" viewBox="0 0 1440 70" preserveAspectRatio="none" aria-hidden="true"><path d="M0 40c240-40 480-40 720 0s480 40 720 0v30H0z" fill="currentColor"/></svg>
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

    {{-- ===== CARA KERJANYA ===== --}}
    <section class="relative bg-[#fbf3e2]">
        <div class="mx-auto max-w-7xl px-5 py-16 md:py-24">
            <div class="mx-auto max-w-2xl text-center" data-ungkap-grup>
                <p class="ungkap text-xs font-bold uppercase tracking-[0.2em] text-marun">Cara kerjanya</p>
                <h2 class="ungkap mt-3 font-display text-4xl font-semibold tracking-tight md:text-5xl">Dari satu pertanyaan, jadi pohon keluarga</h2>
                <p class="ungkap mt-4 text-lg text-arang/70">Jawabannya tidak ditebak. AI memahami kalimatmu, lalu aturan adat yang menghitung sapaannya.</p>
            </div>

            <div class="relative mt-14 grid gap-6 md:grid-cols-4" data-ungkap-grup>
                {{-- garis alir penghubung langkah (desktop) --}}
                <svg class="pointer-events-none absolute left-[12%] right-[12%] top-[46px] hidden h-4 md:block" viewBox="0 0 100 4" preserveAspectRatio="none" aria-hidden="true">
                    <path class="langkah-garis" d="M0 2h100" stroke="#e5a823" stroke-width="2" vector-effect="non-scaling-stroke" fill="none"/>
                </svg>
                @foreach ([
                    ['n' => 1, 'judul' => 'Ketik bebas', 'isi' => '“Suami etek aku panggil apa?” Boleh Indonesia, Minang, atau campur.', 'warna' => 'bg-marun'],
                    ['n' => 2, 'judul' => 'Dihitung adat', 'isi' => 'AI mengenali jalurnya (ibu → saudara perempuan → suami), lalu mesin aturan menghitung sapaannya.', 'warna' => 'bg-emas-tua'],
                    ['n' => 3, 'judul' => 'Kartu bisa dibalik', 'isi' => 'Depan: sapaannya. Balik kartu: alasan, posisi suku, peran adat, dan sumbernya.', 'warna' => 'bg-oranye'],
                    ['n' => 4, 'judul' => 'Tumbuh di pohonmu', 'isi' => 'Orangnya muncul di pohon keluargamu, kamera mendekat, lalu tinggal tekan Simpan.', 'warna' => 'bg-suku'],
                ] as $l)
                    <article class="ungkap relative text-center">
                        <span class="relative z-10 mx-auto grid size-[92px] place-items-center rounded-full bg-white shadow-[0_14px_30px_-18px_rgba(90,40,10,.6)] ring-8 ring-[#fbf3e2]">
                            <span class="grid size-14 place-items-center rounded-full {{ $l['warna'] }} font-display text-2xl font-semibold text-white">{{ $l['n'] }}</span>
                        </span>
                        <h3 class="mt-5 font-display text-xl font-semibold">{{ $l['judul'] }}</h3>
                        <p class="mx-auto mt-2 max-w-[16rem] text-sm leading-relaxed text-arang/70">{{ $l['isi'] }}</p>
                    </article>
                @endforeach
            </div>

            {{-- pratinjau hidup: kartu berputar sendiri + pohon kecil menyala --}}
            <div class="mt-16 grid items-center gap-8 rounded-[2rem] bg-gradient-to-br from-white to-[#fff6e3] p-6 shadow-[0_30px_60px_-40px_rgba(90,40,10,.6)] ring-1 ring-emas/20 md:grid-cols-2 md:p-10" data-ungkap-grup>
                <div class="ungkap">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-suku">Contoh jawaban</p>
                    <h3 class="mt-2 font-display text-3xl font-semibold">Kartu yang bisa dibalik</h3>
                    <p class="mt-3 text-arang/70">Setiap jawaban di Tanya berbentuk kartu. Ketuk kartunya atau tekan <b>Balik kartu</b> untuk melihat sisi belakang: jalur hubungannya langkah demi langkah dan sumber tertulisnya.</p>
                    <a href="{{ route('tanya', ['q' => 'suami etek dari pihak ibu aku panggil apa?']) }}" class="tombol tombol-utama mt-6">Coba pertanyaan ini</a>
                </div>
                <div class="ungkap grid place-items-center py-4" style="perspective: 1000px">
                    <div class="pratinjau-balik relative h-56 w-80 max-w-full" style="transform-style: preserve-3d">
                        <div class="bingkai-songket absolute inset-0" style="backface-visibility:hidden">
                            <div class="flex h-full flex-col justify-center rounded-[19px] bg-[#fffaf0] p-6">
                                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-arang/45">Panggil dia</p>
                                <p class="font-display text-5xl font-semibold text-marun">Pak Etek</p>
                                <p class="mt-1 text-sm text-arang/70">Suami saudara perempuan ibu</p>
                                <span class="mt-3 inline-flex w-fit rounded-full bg-lain-muda px-2.5 py-1 text-xs font-bold text-lain">Suku lain</span>
                            </div>
                        </div>
                        <div class="bingkai-songket absolute inset-0" style="backface-visibility:hidden; transform: rotateY(180deg)">
                            <div class="flex h-full flex-col justify-center rounded-[19px] bg-arang p-6 text-sm text-krem">
                                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-krem/50">Kenapa Pak Etek?</p>
                                <p class="mt-2 text-emas">Aku → Ibu → Etek → suaminya</p>
                                <p class="mt-2 text-krem/75">Urang sumando yang menikah masuk ke kaum ibu; dihormati di rumah istrinya meski bukan sesuku.</p>
                                <p class="mt-2 text-xs text-krem/50">Sumber: S01, S02</p>
                            </div>
                        </div>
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
                    <div class="panel-marun absolute -bottom-10 -right-4 w-48 rotate-[4deg] p-4 sm:-right-10">
                        <p class="text-xs text-krem/70">Kombo</p>
                        <p class="font-display text-3xl font-semibold">×3 <span class="text-emas">kombo</span></p>
                        <p class="text-xs text-krem/70">+24 XP</p>
                    </div>
                    <x-kerbau gaya="senang" class="absolute -left-8 -top-10 w-24" />
                </div>
            </div>
            <div class="ungkap order-1 md:order-2">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-marun">Main sambil belajar</p>
                <h2 class="mt-3 font-display text-4xl font-semibold tracking-tight md:text-5xl">Latihan 1–2 menit, makin naik makin menantang</h2>
                <ul class="mt-6 space-y-3 text-arang/80">
                    <li class="flex gap-3"><span class="mt-1 grid size-6 shrink-0 place-items-center rounded-full bg-suku text-xs font-bold text-white">1</span><span><b>Tebak Sapaan</b>: ratusan kombinasi soal dari 22 hubungan, dengan nyawa, kombo, dan petunjuk.</span></li>
                    <li class="flex gap-3"><span class="mt-1 grid size-6 shrink-0 place-items-center rounded-full bg-oranye text-xs font-bold text-white">2</span><span><b>Sopan atau Tidak?</b>: geser 767 kalimat asli, pelajari kapan harus mandaki atau malereang.</span></li>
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
