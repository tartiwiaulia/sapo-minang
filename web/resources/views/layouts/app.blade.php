@php
    $menu = [
        ['rute' => 'tanya', 'label' => 'Tanya', 'ikon' => 'M4 5h16v10H9l-5 4z'],
        ['rute' => 'main', 'label' => 'Main', 'ikon' => 'M7 9h10a4 4 0 0 1 0 8c-1.5 0-2.3-1-3-2h-4c-.7 1-1.5 2-3 2a4 4 0 0 1 0-8zM9 11v3M7.5 12.5h3M15.5 12h.01M17 14h.01'],
        ['rute' => 'profil', 'label' => 'Profil', 'ikon' => 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM4 20c1.5-4 4.5-6 8-6s6.5 2 8 6'],
    ];
    $aktif = collect($menu)->search(fn ($m) => request()->routeIs($m['rute']));
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#FBF6EC">
    <title>{{ $judul ?? 'Panggil Apo?' }} · Panggil Apo?</title>
    <meta name="description" content="Tanya sapaan keluarga Minangkabau. Jawabannya dihitung dengan aturan adat lalu ditunjukkan di pohon keluargamu.">
    <link rel="icon" href="/img/kerbau.webp">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-dvh flex-col bg-krem font-sans text-arang antialiased"
      x-data="{ online: navigator.onLine, lencana: null, level: null }"
      x-on:online.window="online = true" x-on:offline.window="online = false"
      x-on:lencana-baru.window="lencana = $event.detail; setTimeout(() => lencana = null, 3800)"
      x-on:naik-level.window="level = $event.detail; setTimeout(() => level = null, 3800)">

    <a href="#isi-halaman" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-full focus:bg-marun focus:px-4 focus:py-2 focus:text-krem">Langsung ke isi</a>

    {{-- garis emas transisi halaman --}}
    <div id="sapu-emas" class="pointer-events-none fixed inset-x-0 top-0 z-[95] h-1 origin-left scale-x-0 bg-gradient-to-r from-emas-tua via-emas to-merah opacity-0"></div>

    {{-- bilah atas (desktop) --}}
    <header class="sticky top-0 z-40 border-b border-marun/10 bg-krem/85 backdrop-blur-md">
        <div class="mx-auto flex h-16 max-w-7xl items-center gap-6 px-4">
            <a href="{{ route('beranda') }}" data-pindah="kanan" class="group flex items-center gap-2.5">
                <x-ikon-gonjong class="h-7 w-9 text-marun transition group-hover:text-merah" />
                <span class="font-display text-xl font-semibold tracking-tight">Panggil <span class="text-merah">Apo?</span></span>
            </a>
            <nav class="relative ml-auto hidden items-center gap-1 md:flex" aria-label="Utama">
                @foreach ($menu as $i => $m)
                    <a href="{{ route($m['rute']) }}" data-pindah="{{ $aktif === false || $i > $aktif ? 'kiri' : 'kanan' }}"
                       @class(['relative rounded-full px-5 py-2.5 text-sm font-semibold transition', 'text-marun' => $aktif === $i, 'text-arang/65 hover:text-arang' => $aktif !== $i])
                       @if ($aktif === $i) aria-current="page" @endif>
                        {{ $m['label'] }}
                        @if ($aktif === $i)
                            <span class="pucuak-penanda absolute inset-x-3 -bottom-[13px] h-3" data-indeks="{{ $i }}" aria-hidden="true"><span class="block h-full pita-pucuak"></span></span>
                        @endif
                    </a>
                @endforeach
            </nav>
            <div class="ml-auto flex items-center gap-2 md:ml-2" x-data>
                <a href="{{ route('profil') }}" data-pindah="kiri" class="flex items-center gap-2 rounded-full bg-white/70 py-1 pl-1 pr-3 text-xs font-semibold shadow-sm ring-1 ring-emas/30 transition hover:bg-white" aria-label="Level dan XP">
                    <span class="grid size-7 place-items-center rounded-full bg-marun font-display text-sm text-krem" x-text="$store.akun.level"></span>
                    <span class="hidden sm:inline"><span x-text="$store.akun.xp"></span>/<span x-text="$store.akun.xpLevelIni"></span> XP</span>
                </a>
            </div>
        </div>
    </header>

    {{-- banner luring --}}
    <div x-show="!online" x-cloak x-transition class="bg-arang px-4 py-2 text-center text-sm text-krem">Kamu sedang luring. Jawaban mode contoh tetap bisa dicoba.</div>

    <main id="isi-halaman" class="flex min-h-0 flex-1 flex-col pb-20 md:pb-0">
        @yield('isi')
    </main>

    {{-- bilah tab bawah (ponsel) --}}
    <nav class="fixed inset-x-0 bottom-0 z-40 border-t border-marun/10 bg-krem/95 pb-[env(safe-area-inset-bottom)] backdrop-blur-md md:hidden" aria-label="Utama">
        <div class="relative grid grid-cols-3">
            @foreach ($menu as $i => $m)
                <a href="{{ route($m['rute']) }}" data-pindah="{{ $aktif === false || $i > $aktif ? 'kiri' : 'kanan' }}"
                   @class(['flex min-h-16 flex-col items-center justify-center gap-1 text-[11px] font-semibold', 'text-marun' => $aktif === $i, 'text-arang/55' => $aktif !== $i])
                   @if ($aktif === $i) aria-current="page" @endif>
                    <svg viewBox="0 0 24 24" class="size-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $m['ikon'] }}"/></svg>
                    {{ $m['label'] }}
                </a>
            @endforeach
            @if ($aktif !== false)
                <span class="pucuak-penanda absolute top-0 h-2.5 w-1/3 px-8" data-indeks="{{ $aktif }}" style="left: {{ $aktif * 33.333 }}%" aria-hidden="true"><span class="block h-full rotate-180 pita-pucuak"></span></span>
            @endif
        </div>
    </nav>

    {{-- notifikasi lencana & naik level --}}
    <div class="pointer-events-none fixed inset-x-0 top-20 z-[85] flex justify-center px-4">
        <div x-show="lencana" x-cloak
             x-transition:enter="transition duration-500 ease-[cubic-bezier(.34,1.56,.64,1)]" x-transition:enter-start="-translate-y-6 scale-90 opacity-0"
             x-transition:leave="transition duration-300" x-transition:leave-end="opacity-0"
             class="kilat-petunjuk flex items-center gap-3 rounded-2xl bg-arang px-5 py-3 text-krem shadow-xl">
            <span class="grid size-10 place-items-center rounded-full bg-emas text-arang"><x-ikon-gonjong class="h-5 w-6" /></span>
            <div><p class="text-xs text-krem/70">Lencana baru</p><p class="font-display text-lg font-semibold" x-text="lencana?.nama"></p></div>
        </div>
        <div x-show="level" x-cloak
             x-transition:enter="transition duration-500 ease-[cubic-bezier(.34,1.56,.64,1)]" x-transition:enter-start="-translate-y-6 scale-90 opacity-0"
             x-transition:leave="transition duration-300" x-transition:leave-end="opacity-0"
             class="flex items-center gap-3 rounded-2xl bg-marun px-5 py-3 text-krem shadow-xl">
            <x-ikon-gonjong class="h-8 w-10 text-emas drop-shadow-[0_0_8px_rgba(255,207,77,.9)]" />
            <div><p class="text-xs text-krem/70">Naik level!</p><p class="font-display text-lg font-semibold">Level <span x-text="level"></span></p></div>
        </div>
    </div>

    <script>
        // penanda pucuak rabuang meluncur dari tab sebelumnya ke tab sekarang (pegas, sedikit melewati)
        (() => {
            const dulu = sessionStorage.getItem('pa:tab');
            document.querySelectorAll('.pucuak-penanda').forEach((el) => {
                const kini = +el.dataset.indeks;
                if (dulu !== null && +dulu !== kini && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
                    const jarak = (+dulu - kini) * (el.closest('nav').offsetWidth / 3);
                    el.animate([{ transform: `translateX(${jarak}px)` }, { transform: 'translateX(-6%)', offset: 0.75 }, { transform: 'translateX(0)' }],
                        { duration: 520, easing: 'cubic-bezier(.34,1.56,.64,1)' });
                }
                sessionStorage.setItem('pa:tab', kini);
            });
        })();
    </script>
</body>
</html>
