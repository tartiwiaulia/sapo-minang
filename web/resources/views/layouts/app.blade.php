@php
    $menu = [
        ['rute' => 'tanya', 'label' => 'Batanyo', 'ikon' => 'M4 5h16v10H9l-5 4z'],
        ['rute' => 'main', 'label' => 'Bamain', 'ikon' => 'M7 9h10a4 4 0 0 1 0 8c-1.5 0-2.3-1-3-2h-4c-.7 1-1.5 2-3 2a4 4 0 0 1 0-8zM9 11v3M7.5 12.5h3M15.5 12h.01M17 14h.01'],
        ['rute' => 'kamus', 'label' => 'Kamus', 'ikon' => 'M5 4h10a3 3 0 0 1 3 3v13H8a3 3 0 0 1-3-3zM5 17a3 3 0 0 1 3-3h10M9 8h6'],
        ['rute' => 'profil', 'label' => 'Profil', 'ikon' => 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM4 20c1.5-4 4.5-6 8-6s6.5 2 8 6'],
    ];
    if (! auth()->check()) {
        $menu = array_values(array_filter($menu, fn ($m) => $m['rute'] !== 'profil')); // tamu: tanpa Profil
    }
    $aktif = collect($menu)->search(fn ($m) => request()->routeIs($m['rute']));
    $pengguna = auth()->user();
    $polos = $polos ?? false; // halaman tanpa footer (Tanya)
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#FBF6EC">
    <meta name="pengguna" content="{{ $pengguna?->id ?? 'tamu' }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $judul ?? 'SapoMinang' }} · SapoMinang</title>
    <meta name="description" content="Bingung harus memanggil siapa dengan apa? SapoMinang menghitung hubungan keluargamu dengan aturan adat Minangkabau.">
    <meta property="og:title" content="{{ $judul ?? 'SapoMinang' }} · SapoMinang">
    <meta property="og:description" content="Tanya sapaan keluarga Minang, lihat pohonmu tumbuh, dan uji kesopananmu lewat game.">
    <meta property="og:image" content="{{ url('/img/bagikan.png') }}">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="description" content="SapoMinang: tanya sapaan keluarga Minangkabau. Jawabannya dihitung dengan aturan adat lalu ditunjukkan di pohon keluargamu.">
    <link rel="icon" href="/img/kerbau.webp">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="latar-hangat flex min-h-dvh flex-col font-sans text-arang antialiased"
      x-data="{ online: navigator.onLine, lencana: null, level: null, misi: null, sambut: @js(session('sambut')) }"
      x-init="if (sambut) setTimeout(() => sambut = null, 4200)"
      x-on:online.window="online = true" x-on:offline.window="online = false"
      x-on:lencana-baru.window="lencana = $event.detail; setTimeout(() => lencana = null, 3800)"
      x-on:naik-level.window="level = $event.detail; setTimeout(() => level = null, 3800)"
      x-on:misi-selesai.window="misi = $event.detail; setTimeout(() => misi = null, 3600)">

    <a href="#isi-halaman" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-full focus:bg-marun focus:px-4 focus:py-2 focus:text-krem">Langsung ke isi</a>

    {{-- garis emas tipis saat pindah halaman --}}
    <div id="sapu-emas" class="pointer-events-none fixed inset-x-0 top-0 z-[95] h-[3px] origin-left scale-x-0 bg-gradient-to-r from-emas-tua via-emas to-merah opacity-0"></div>

    {{-- bilah atas --}}
    <header class="vt-kepala sticky top-0 z-40 bg-krem/80 shadow-[0_1px_0_rgba(155,28,28,.06),0_8px_24px_-18px_rgba(90,40,10,.35)] backdrop-blur-xl">
        <div class="mx-auto flex h-[4.5rem] max-w-[1600px] items-center justify-between gap-6 px-5 sm:px-6 lg:px-8">
            <a href="{{ route('beranda') }}" class="group shrink-0 transition duration-300 hover:opacity-90" aria-label="SapoMinang, ke beranda">
                <x-merek />
            </a>
            <nav class="menu-pil relative hidden items-center rounded-full bg-white/75 p-1 shadow-sm ring-1 ring-arang/[.07] md:flex" aria-label="Utama" data-aktif="{{ $aktif === false ? -1 : $aktif }}">
                <span class="menu-pil-aktif" aria-hidden="true"></span>
                @foreach ($menu as $i => $m)
                    <a href="{{ route($m['rute']) }}" data-indeks="{{ $i }}"
                       @class(['relative z-[1] flex min-h-10 items-center gap-2 rounded-full px-4 text-sm font-semibold transition-colors duration-300', 'text-krem' => $aktif === $i, 'text-arang/60 hover:text-arang' => $aktif !== $i])
                       @if ($aktif === $i) aria-current="page" @endif>
                        <svg viewBox="0 0 24 24" class="size-[18px]" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $m['ikon'] }}"/></svg>
                        {{ $m['label'] }}
                    </a>
                @endforeach
            </nav>
            <div class="flex items-center gap-2.5" x-data>
                <a href="{{ $pengguna ? route('profil') : route('main') }}" class="flex items-center gap-2 rounded-full bg-white/80 py-1 pl-1 pr-3 text-xs font-semibold shadow-sm ring-1 ring-emas/30 transition duration-300 hover:bg-white" aria-label="Level dan XP">
                    <span class="grid size-7 place-items-center rounded-full bg-gradient-to-br from-merah to-marun font-display text-sm text-krem" x-text="$store.akun.level"></span>
                    <span class="hidden tabular-nums sm:inline"><span x-text="$store.akun.xp"></span>/<span x-text="$store.akun.xpLevelIni"></span> XP</span>
                </a>
                @auth
                    <div class="relative" x-data="{ buka: false }" x-on:click.outside="buka = false" x-on:keydown.escape="buka = false">
                        <button type="button" x-on:click="buka = !buka" class="flex items-center gap-2 rounded-full py-1 pl-1 pr-2 transition hover:bg-marun/5" :aria-expanded="buka" aria-label="Menu akun">
                            <span class="relative grid size-9 place-items-center overflow-hidden rounded-full bg-emas/25 font-display text-base font-semibold text-marun ring-2 ring-emas/40">
                                {{-- foto profil pilihan (Etek/Kerbau), huruf depan nama hanya cadangan --}}
                                <img x-show="$store.akun?.avatar" :src="$store.akun?.avatar === 'kerbau' ? '/img/kerbau.webp' : '/img/etek.webp'" alt="" class="absolute inset-x-0 top-0.5 mx-auto w-[92%]">
                                <span x-show="!$store.akun?.avatar">{{ mb_strtoupper(mb_substr($pengguna->name, 0, 1)) }}</span>
                            </span>
                            <span class="hidden max-w-28 truncate text-sm font-semibold lg:inline">{{ $pengguna->name }}</span>
                            <svg viewBox="0 0 20 20" class="hidden size-4 text-arang/50 sm:block" fill="currentColor" aria-hidden="true"><path d="M5.5 7.5 10 12l4.5-4.5"/></svg>
                        </button>
                        <div x-show="buka" x-cloak x-transition:enter="transition duration-300 ease-[cubic-bezier(.22,1,.36,1)]" x-transition:enter-start="-translate-y-2 opacity-0" x-transition:leave="transition duration-150" x-transition:leave-end="opacity-0"
                             class="absolute right-0 top-12 w-56 overflow-hidden rounded-2xl bg-white p-1.5 shadow-xl ring-1 ring-emas/25">
                            <p class="px-3 pb-2 pt-2 text-sm font-semibold">{{ $pengguna->name }}<span class="block truncate text-xs font-normal text-arang/55">{{ $pengguna->email }}</span></p>
                            <a href="{{ route('profil') }}" class="block rounded-xl px-3 py-2.5 text-sm hover:bg-krem">Profil &amp; lencana</a>
                            <form method="POST" action="{{ route('keluar') }}">@csrf<button type="submit" class="block w-full rounded-xl px-3 py-2.5 text-left text-sm text-merah hover:bg-merah/5">Keluar</button></form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="hidden rounded-full px-4 py-2 text-sm font-semibold text-marun transition hover:bg-marun/5 sm:inline-flex">Masuk</a>
                    <a href="{{ route('daftar') }}" class="tombol tombol-utama !min-h-10 !px-4 text-sm">Daftar</a>
                @endauth
            </div>
        </div>
    </header>

    <div x-show="!online" x-cloak x-transition class="bg-arang px-4 py-2 text-center text-sm text-krem">Kamu sedang luring. Jawaban contoh tetap bisa dicoba.</div>

    {{-- kabar singkat (mis. "gambar sudah disalin") --}}
    <div x-data="{ teks: '', t: null }" x-on:kabar.window="teks = $event.detail; clearTimeout(t); t = setTimeout(() => (teks = ''), 5000)"
         x-show="teks" x-cloak x-transition.opacity.duration.300ms
         class="fixed bottom-28 left-1/2 z-[95] max-w-[90vw] -translate-x-1/2 rounded-2xl bg-arang px-5 py-3 text-center text-sm text-krem shadow-lg md:bottom-8" role="status" x-text="teks"></div>

    {{-- tamu kehabisan jatah harian: ajak daftar --}}
    <div x-data="{ buka: false, jenis: 'tanya', batas: 5 }" x-on:batas-tamu.window="jenis = $event.detail.jenis; batas = $event.detail.batas; buka = true"
         x-show="buka" x-cloak x-transition.opacity.duration.250ms x-on:keydown.escape.window="buka = false"
         class="fixed inset-0 z-[90] grid place-items-center bg-arang/50 p-4 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="judul-batas">
        <div x-show="buka" x-transition:enter="transition duration-300 ease-[cubic-bezier(.22,1,.36,1)]" x-transition:enter-start="translate-y-4 scale-95 opacity-0"
             x-on:click.outside="buka = false" class="w-full max-w-sm rounded-3xl bg-krem p-6 text-center shadow-2xl ring-1 ring-emas/40">
            <img src="/img/komik/etek-senang.webp" alt="" class="mx-auto -mt-16 w-24 drop-shadow-lg" width="96" height="128">
            <h2 id="judul-batas" class="mt-2 font-display text-2xl font-semibold text-marun">Jatah tamu hari ini habis</h2>
            <p class="mt-2 text-sm leading-relaxed text-arang/70">
                Tamu bisa <span x-text="jenis === 'tanya' ? 'batanyo' : 'bamain'"></span> <b x-text="batas"></b> kali sehari.
                Daftar gratis supaya bebas bertanya, main sepuasnya, dan pohon keluargamu tersimpan.
            </p>
            <div class="mt-5 flex flex-col gap-2">
                <a href="{{ route('daftar') }}" class="tombol tombol-utama justify-center">Daftar gratis</a>
                <a href="{{ route('login') }}" class="rounded-full py-2 text-sm font-semibold text-marun hover:bg-marun/5">Sudah punya akun? Masuk</a>
            </div>
        </div>
    </div>

    <main id="isi-halaman" class="flex min-h-0 flex-1 flex-col {{ $polos ? '' : 'pb-20 md:pb-0' }}">
        @yield('isi')
    </main>

    @unless ($polos)
        <footer class="mt-auto">
            <svg class="sambung-ombak -mt-px text-arang" style="background: {{ $atasFooter ?? 'transparent' }}" viewBox="0 0 1440 70" preserveAspectRatio="none" aria-hidden="true"><path d="M0 40c160-30 320-30 480 0s320 30 480 0 320-30 480 0v30H0z" fill="currentColor"/></svg>
            <div class="bg-arang pb-24 text-krem/70 md:pb-0">
                <div class="mx-auto grid max-w-6xl gap-8 px-4 py-10 sm:px-6 md:grid-cols-[1.4fr_1fr_1fr]">
                    <div>
                        <x-merek :gelap="true" />
                        <p class="mt-2 max-w-sm text-sm">Belajar menyapa keluarga Minangkabau dengan benar: dihitung dengan aturan adat, ditunjukkan di pohonmu sendiri.</p>
                    </div>
                    <div class="text-sm">
                        <p class="mb-2 font-semibold text-krem">Jelajahi</p>
                        <a href="{{ route('tanya') }}" class="block py-1 hover:text-emas">Batanyo</a>
                        <a href="{{ route('main') }}" class="block py-1 hover:text-emas">Bamain</a>
                        <a href="{{ route('kamus') }}" class="block py-1 hover:text-emas">Kamus sapaan</a>
                    </div>
                    <div class="text-sm">
                        <p class="mb-2 font-semibold text-krem">Tentang</p>
                        <a href="{{ route('sumber') }}" class="block py-1 hover:text-emas">Sumber &amp; Lisensi</a>
                    </div>
                </div>
                <div class="mx-auto max-w-6xl border-t border-krem/10 px-4 py-5 text-xs text-krem/45 sm:px-6">© {{ date('Y') }} SapoMinang</div>
            </div>
        </footer>
    @endunless

    {{-- bilah tab bawah (ponsel) --}}
    <nav class="vt-tab-bawah fixed inset-x-0 bottom-0 z-40 bg-krem/95 pb-[env(safe-area-inset-bottom)] shadow-[0_-8px_24px_-16px_rgba(90,40,10,.4)] backdrop-blur-xl md:hidden" aria-label="Utama">
        <div class="relative grid grid-cols-4">
            @foreach ($menu as $i => $m)
                <a href="{{ route($m['rute']) }}"
                   @class(['relative flex min-h-16 flex-col items-center justify-center gap-1 text-[11px] font-semibold transition', 'text-marun' => $aktif === $i, 'text-arang/50' => $aktif !== $i])
                   @if ($aktif === $i) aria-current="page" @endif>
                    <span @class(['grid h-8 w-14 place-items-center rounded-full transition duration-300', 'bg-marun/10' => $aktif === $i])><svg viewBox="0 0 24 24" class="size-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $m['ikon'] }}"/></svg></span>
                    {{ $m['label'] }}
                </a>
            @endforeach
        </div>
    </nav>

    {{-- notifikasi --}}
    <div class="pointer-events-none fixed inset-x-0 top-20 z-[85] flex flex-col items-center gap-2 px-4">
        @foreach ([['sambut', 'bg-white text-arang ring-1 ring-emas/40', 'Halo!', 'sambut'], ['misi', 'bg-suku text-white', 'Misi selesai', 'misi?.judul'], ['lencana', 'bg-arang text-krem', 'Lencana baru', 'lencana?.nama']] as [$k, $warna, $atas, $isi])
            <div x-show="{{ $k }}" x-cloak
                 x-transition:enter="transition duration-500 ease-[cubic-bezier(.22,1,.36,1)]" x-transition:enter-start="-translate-y-6 opacity-0"
                 x-transition:leave="transition duration-300" x-transition:leave-end="-translate-y-2 opacity-0"
                 class="flex items-center gap-3 rounded-2xl px-5 py-3 shadow-xl {{ $warna }}">
                <span class="grid size-10 place-items-center rounded-full bg-emas text-arang"><x-ikon-gonjong class="h-5 w-6" /></span>
                <div><p class="text-xs opacity-70">{{ $atas }}</p><p class="font-display text-lg font-semibold" x-text="{{ $isi }}"></p></div>
            </div>
        @endforeach
        <div x-show="level" x-cloak
             x-transition:enter="transition duration-500 ease-[cubic-bezier(.22,1,.36,1)]" x-transition:enter-start="-translate-y-6 scale-95 opacity-0"
             x-transition:leave="transition duration-300" x-transition:leave-end="opacity-0"
             class="panel-marun flex items-center gap-3 !rounded-2xl px-5 py-3 shadow-xl">
            <x-ikon-gonjong class="h-8 w-10 text-emas drop-shadow-[0_0_8px_rgba(255,207,77,.9)]" />
            <div><p class="text-xs text-krem/70">Naik level!</p><p class="font-display text-lg font-semibold">Level <span x-text="level"></span> · <span x-text="$store.akun.gelar"></span></p></div>
        </div>
    </div>

    <script>
        // pil menu aktif: diletakkan di bawah menu sekarang, meluncur halus dari menu sebelumnya
        (() => {
            const nav = document.querySelector('.menu-pil');
            if (!nav) return;
            const pil = nav.querySelector('.menu-pil-aktif');
            const kini = +nav.dataset.aktif;
            const tautan = nav.querySelector(`[data-indeks="${kini}"]`);
            const dulu = sessionStorage.getItem('sm:tab');
            const taruh = (el) => {
                pil.style.width = `${el.offsetWidth}px`;
                pil.style.transform = `translateX(${el.offsetLeft - 4}px)`;
            };
            if (!tautan) { pil.style.opacity = '0'; sessionStorage.removeItem('sm:tab'); return; }
            const asal = dulu !== null ? nav.querySelector(`[data-indeks="${dulu}"]`) : null;
            if (asal && asal !== tautan && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
                pil.style.transition = 'none';
                taruh(asal);
                pil.getBoundingClientRect();
                pil.style.transition = '';
            }
            requestAnimationFrame(() => taruh(tautan));
            addEventListener('resize', () => taruh(tautan));
            document.fonts?.ready.then(() => taruh(tautan));
            sessionStorage.setItem('sm:tab', kini);
        })();
    </script>
</body>
</html>
