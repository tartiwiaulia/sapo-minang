@extends('layouts.app', ['judul' => 'Bamain'])

@php
    $hati = '<svg viewBox="0 0 24 24" class="size-6" aria-hidden="true"><path d="M12 21s-7.5-4.6-9.6-9.3C1 8.4 3 4.5 6.8 4.5c2.1 0 3.7 1.2 5.2 3 1.5-1.8 3.1-3 5.2-3 3.8 0 5.8 3.9 4.4 7.2C19.5 16.4 12 21 12 21z" fill="#c8281e"/><path d="M7 7.5c-1.3.3-2.2 1.4-2.3 2.8" stroke="#fff" stroke-width="1.4" stroke-linecap="round" fill="none" opacity=".6"/></svg>';
    $bintang = '<svg viewBox="0 0 24 24" class="size-full" aria-hidden="true"><path d="M12 2.5l2.9 6 6.6.8-4.9 4.6 1.3 6.6L12 17.3l-5.9 3.2 1.3-6.6L2.5 9.3l6.6-.8z" fill="currentColor"/></svg>';
@endphp

@section('isi')
<div class="mx-auto w-full max-w-6xl px-4 py-8 md:py-12" x-data>

    {{-- dibuka dari tautan tantangan WhatsApp --}}
    <div x-data="{ t: window.tantanganWA }" x-show="t" x-cloak class="mb-5 flex items-center gap-3 rounded-2xl bg-[#25d366]/12 p-4 ring-1 ring-[#25d366]/30">
        <span class="text-2xl" aria-hidden="true">⚔️</span>
        <p class="text-sm"><b>Kamu ditantang!</b> Temanmu dapat <b x-text="t?.skor"></b> <span x-text="t?.game === 'tebak' ? 'poin di Tebak Sapaan' : 'jawaban benar di Sopan atau Tidak?'"></span>. Bisa kalahkan?</p>
        <a :href="t?.game === 'tebak' ? '#tebak-sapaan' : '#sopan-tidak'" class="tombol tombol-utama ml-auto !min-h-10 shrink-0 text-sm">Terima</a>
    </div>

    {{-- ===== SAPAAN & PROGRES ===== --}}
    <section class="panel-marun relative overflow-hidden p-6 md:p-8" data-ungkap-grup>
        <div class="tekstur-tenun pointer-events-none absolute inset-0 opacity-15" aria-hidden="true"></div>
        <div class="relative grid items-center gap-6 md:grid-cols-[auto_1fr_auto]">
            <div class="ungkap relative mx-auto w-28 md:w-32">
                <x-etek teks="Ayo latihan!" :sapa="false" />
            </div>
            <div class="ungkap">
                <p class="text-sm text-krem/70">@auth Halo, {{ Str::before(auth()->user()->name, ' ') }}! @else Halo, tamu! @endauth Siap latihan hari ini?</p>
                <h1 class="mt-1 font-display text-4xl font-semibold">Level <span x-text="$store.akun.level"></span> · <span class="text-emas" x-text="$store.akun.gelar"></span></h1>
                <div class="mt-4 max-w-md">
                    <div class="flex items-baseline justify-between text-xs text-krem/75">
                        <span>Menuju level <span x-text="$store.akun.level + 1"></span></span>
                        <span class="tabular-nums"><span x-text="$store.akun.xp"></span> / <span x-text="$store.akun.xpLevelIni"></span> XP</span>
                    </div>
                    <div class="relative mt-1.5 h-3.5 overflow-hidden rounded-full bg-black/25 ring-1 ring-white/10" role="progressbar" :aria-valuenow="$store.akun.persenLevel" aria-valuemin="0" aria-valuemax="100">
                        <div class="bilah-cair absolute inset-y-0 left-0 rounded-full transition-[width] duration-1000 ease-[cubic-bezier(.22,1,.36,1)]" :style="`width:${$store.akun.persenLevel}%`"></div>
                    </div>
                </div>
                @guest
                    <p class="mt-3 text-xs text-krem/70"><a href="{{ route('daftar') }}" class="font-semibold text-emas underline-offset-2 hover:underline">Daftar</a> supaya XP dan lencanamu tidak hilang.</p>
                @endguest
            </div>
            <div class="ungkap flex items-center gap-5 md:flex-col md:gap-2">
                <div class="flex flex-col items-center" :aria-label="`Beruntun ${$store.akun.streak} hari`">
                    <svg viewBox="0 0 60 70" class="h-16 w-14" aria-hidden="true">
                        <g class="api-pelita" :style="`--besar:${Math.min(1.6, .75 + $store.akun.streak * .12)}`" style="transform-box: fill-box">
                            <path d="M30 8c6 9 10 14 10 21a10 10 0 0 1-20 0c0-7 4-12 10-21z" fill="#ffb347"/>
                            <path d="M30 18c3 5 5 8 5 12a5 5 0 0 1-10 0c0-4 2-7 5-12z" fill="#fff1a8"/>
                        </g>
                        <path d="M8 46h44c-2 10-10 16-22 16S10 56 8 46z" fill="#e5a823"/>
                        <path d="M8 46h44" stroke="#7a4a2a" stroke-width="2"/>
                        <path d="M22 62h16l3 6H19z" fill="#7a4a2a"/>
                    </svg>
                    <p class="text-sm font-bold"><span x-text="$store.akun.streak"></span> hari beruntun</p>
                </div>
                <p class="text-xs text-krem/65">Terpanjang: <span x-text="$store.akun.streakTerpanjang"></span> hari</p>
            </div>
        </div>
    </section>

    {{-- ===== MISI HARIAN + PETI ===== --}}
    <section class="mt-6 grid gap-4 md:grid-cols-[1fr_15rem]" data-ungkap-grup>
        <div class="ungkap panel p-5 md:p-6">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="font-display text-2xl font-semibold">Misi hari ini</h2>
                    <p class="text-xs text-arang/55">Tingkatnya menyesuaikan level kamu · berganti setiap hari</p>
                </div>
                <span class="rounded-full bg-suku-muda px-3 py-1 text-xs font-bold text-suku"><span x-text="$store.akun.misiSelesai"></span>/3 selesai</span>
            </div>
            <ul class="mt-4 space-y-3">
                <template x-for="m in $store.akun.misi.daftar" :key="m.jenis">
                    <li class="flex items-center gap-3 rounded-2xl p-3 transition duration-500" :class="m.selesai ? 'bg-suku-muda' : 'bg-krem'">
                        <span class="grid size-10 shrink-0 place-items-center rounded-full transition duration-500" :class="m.selesai ? 'bg-suku text-white' : 'bg-white text-emas-tua ring-1 ring-emas/40'">
                            <svg x-show="m.selesai" viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg>
                            <x-ikon-gonjong x-show="!m.selesai" class="h-4 w-5" />
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold" :class="m.selesai && 'text-suku'" x-text="m.judul"></p>
                            <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-white">
                                <div class="h-full rounded-full transition-[width] duration-700 ease-[cubic-bezier(.22,1,.36,1)]" :class="m.selesai ? 'bg-suku' : 'bg-emas'" :style="`width:${m.progres / m.target * 100}%`"></div>
                            </div>
                        </div>
                        <span class="shrink-0 text-xs font-bold tabular-nums text-arang/60"><span x-text="m.progres"></span>/<span x-text="m.target"></span> · +<span x-text="m.xp"></span> XP</span>
                    </li>
                </template>
            </ul>
        </div>
        <div class="ungkap panel-gelap flex flex-col items-center justify-center p-5 text-center" x-data="{ hadiah: 0 }">
            <svg viewBox="0 -36 120 136" class="w-28 overflow-visible" :class="$store.akun.petiSiap && 'peti-goyang'" aria-hidden="true">
                <ellipse cx="60" cy="92" rx="44" ry="6" fill="#000" opacity=".3"/>
                <rect x="16" y="44" width="88" height="44" rx="6" fill="#7a4a2a"/>
                <rect x="16" y="44" width="88" height="10" fill="#5b3519"/>
                <path d="M16 54h88" stroke="#e5a823" stroke-width="3"/>
                <g :style="$store.akun.misi.peti ? 'transform: rotate(-22deg); transform-origin: 16px 44px; transform-box: view-box; transition: transform .7s cubic-bezier(.22,1,.36,1)' : 'transform-origin: 16px 44px; transform-box: view-box; transition: transform .7s'">
                    <path d="M16 44c0-16 12-26 44-26s44 10 44 26z" fill="#9b1c1c"/>
                    <path d="M16 44c0-16 12-26 44-26s44 10 44 26" fill="none" stroke="#e5a823" stroke-width="3"/>
                    <path d="M30 30l6 8 6-8 6 8 6-8 6 8 6-8 6 8 6-8 6 8" fill="none" stroke="#e5a823" stroke-width="1.6" opacity=".8"/>
                </g>
                <rect x="52" y="40" width="16" height="18" rx="3" fill="#e5a823"/>
                <circle cx="60" cy="49" r="3" fill="#5b3519"/>
                <g x-show="$store.akun.misi.peti" class="cahaya-peti"><ellipse cx="62" cy="40" rx="34" ry="10" fill="#ffd56a" opacity=".55"/><path d="M40 40 30 4M62 38V-2M84 40l10-36" stroke="#ffe08a" stroke-width="3" stroke-linecap="round" opacity=".7"/></g>
            </svg>
            <p class="mt-2 font-display text-xl font-semibold">Peti Songket</p>
            <p class="mt-1 text-xs text-krem/65" x-show="!$store.akun.misi.peti && !$store.akun.petiSiap">Selesaikan 3 misi untuk membukanya.</p>
            <p class="mt-1 text-xs text-emas" x-show="$store.akun.misi.peti" x-text="hadiah ? `Kamu dapat +${hadiah} XP!` : 'Sudah dibuka hari ini. Kembali besok!'"></p>
            <button type="button" x-show="$store.akun.petiSiap" x-on:click="hadiah = $store.akun.bukaPeti($el)" class="tombol tombol-nyala mt-3 bg-emas text-sm text-arang hover:bg-[#f0bb3c]">Buka peti</button>
        </div>
    </section>

    {{-- ===== GAME ===== --}}
    <section class="mt-8 grid gap-6 md:grid-cols-2">

        {{-- ---------------- TEBAK SAPAAN ---------------- --}}
        <div id="tebak-sapaan" class="scroll-mt-24" x-data="tebakSapaan" x-on:keydown.escape.window="layar !== 'pilih' && keluar()">
            <article class="ungkap group flex h-full flex-col overflow-hidden rounded-[28px] bg-white shadow-[0_20px_44px_-30px_rgba(90,40,10,.6)] ring-1 ring-emas/20">
                <div class="relative h-44 overflow-hidden bg-gradient-to-br from-[#2f6b3f] to-[#1f4a2b]" aria-hidden="true">
                    <div class="tekstur-tenun absolute inset-0 opacity-20"></div>
                    <div class="absolute left-6 top-6 space-y-2">
                        <span class="block w-44 rounded-xl bg-white px-3 py-2 text-sm font-semibold shadow">Saudara laki-laki ibu?</span>
                        <span class="pratinjau-pilihan block w-28 rounded-xl px-3 py-2 text-sm font-bold shadow">Mamak</span>
                        <span class="block w-28 rounded-xl bg-white/85 px-3 py-2 text-sm shadow">Sumando</span>
                    </div>
                    <x-kerbau class="absolute -bottom-3 right-5 w-32 transition duration-700 group-hover:-translate-y-1" />
                </div>
                <div class="flex flex-1 flex-col p-6">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="font-display text-3xl font-semibold">Tebak Sapaan</h2>
                        <div class="flex gap-0.5 text-emas" :aria-label="`Rekor ${($store.akun.rekor.tebak[tingkat] ?? 0)} bintang`">
                            <template x-for="b in 3"><span class="size-5" :class="b <= ($store.akun.rekor.tebak[tingkat] ?? 0) ? 'text-emas' : 'text-arang/15'">{!! $bintang !!}</span></template>
                        </div>
                    </div>
                    <p class="mt-1 text-sm text-arang/65">Jawab sapaan yang tepat sebelum waktu habis. 3 nyawa, kombo menggandakan XP, 1 petunjuk tiap ronde.</p>
                    <div class="mt-4 grid grid-cols-3 gap-2" role="group" aria-label="Pilih tingkat">
                        <template x-for="t in $store.akun.TINGKAT" :key="t">
                            <button type="button" class="pil-tingkat" :aria-pressed="tingkat === t" :disabled="!$store.akun.terbuka('tebak', t)" x-on:click="pilihTingkat(t)">
                                <span class="flex items-center gap-1 text-sm font-bold">
                                    <svg x-show="!$store.akun.terbuka('tebak', t)" viewBox="0 0 24 24" class="size-3.5" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg>
                                    <span x-text="TINGKAT_NAMA[t]"></span>
                                </span>
                                <span class="text-[11px] leading-tight text-arang/55" x-text="$store.akun.terbuka('tebak', t) ? `${ATURAN[t].soal} soal · ${ATURAN[t].detik} dtk` : `Level ${$store.akun.SYARAT_LEVEL[t]}`"></span>
                            </button>
                        </template>
                    </div>
                    <p class="mt-2 text-xs text-arang/55" x-text="ATURAN[tingkat].ket"></p>
                    <button type="button" x-on:click="mulai()" class="tombol tombol-utama tombol-nyala mt-auto w-full pt-3 text-base !mt-5">Main <span x-text="TINGKAT_NAMA[tingkat]"></span></button>
                </div>
            </article>

            {{-- arena --}}
            <div x-show="layar !== 'pilih'" x-cloak class="fixed inset-0 z-[70] grid place-items-center overflow-y-auto bg-arang/60 p-4 backdrop-blur-sm"
                 x-transition:enter="transition duration-400" x-transition:enter-start="opacity-0" x-transition:leave="transition duration-200" x-transition:leave-end="opacity-0"
                 role="dialog" aria-modal="true" aria-label="Tebak Sapaan">
                <div class="relative w-full max-w-xl" x-show="layar !== 'pilih'"
                     x-transition:enter="transition duration-500 ease-[cubic-bezier(.22,1,.36,1)]" x-transition:enter-start="translate-y-6 scale-95 opacity-0">

                    {{-- main --}}
                    <div x-show="layar === 'main'" class="rounded-[28px] bg-[#fffaf0] p-5 shadow-2xl md:p-7">
                        <div class="flex items-center gap-3">
                            <button type="button" x-on:click="keluar()" class="grid size-10 place-items-center rounded-full bg-arang/5 text-arang/60 transition hover:bg-arang/10" aria-label="Keluar">
                                <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg>
                            </button>
                            <div class="flex gap-0.5" :aria-label="`${nyawa} nyawa`">
                                <template x-for="n in 3"><span class="nyawa" :class="n > nyawa && 'hilang'">{!! $hati !!}</span></template>
                            </div>
                            <span x-show="kombo >= 2" x-cloak class="kombo-pop rounded-full bg-oranye px-2.5 py-1 text-xs font-bold text-white" x-text="`Kombo ${kombo} · ×${pengali}`"></span>
                            <p class="ml-auto text-sm font-semibold tabular-nums text-arang/60"><span x-text="i + 1"></span>/<span x-text="soal.length"></span></p>
                        </div>
                        {{-- pewaktu halus --}}
                        <div class="relative mt-4 h-3 overflow-hidden rounded-full bg-krem-tua">
                            <div class="absolute inset-y-0 left-0 rounded-full" :style="`width:${persenWaktu}%; background:${warnaWaktu}; transition: background-color .4s`"></div>
                        </div>
                        <template x-if="s">
                            <div x-ref="kartuSoal" :key="i">
                                <div class="mt-5 flex items-center justify-between">
                                    <span class="rounded-full bg-suku-muda px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider text-suku" x-text="s.jenis ?? 'Istilah adat'"></span>
                                    <button type="button" x-show="dijawab === null" x-on:click="pakaiPetunjuk()" :disabled="!petunjuk" class="inline-flex min-h-9 items-center gap-1.5 rounded-full bg-emas/15 px-3 text-xs font-bold text-emas-tua transition hover:bg-emas/25 disabled:opacity-40">
                                        <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-4 10.5c.8.8 1 1.6 1 2.5h6c0-.9.2-1.7 1-2.5A6 6 0 0 0 12 3z"/></svg>
                                        Petunjuk (<span x-text="petunjuk"></span>)
                                    </button>
                                </div>
                                <p class="mt-3 min-h-[4.5rem] font-display text-2xl font-semibold leading-snug" x-text="s.soal"></p>
                                <div class="mt-4 grid gap-2.5 sm:grid-cols-2">
                                    <template x-for="pil in s.pilihan" :key="pil">
                                        <button type="button" data-pilihan x-on:click="jawab(pil, $el)" :disabled="dijawab !== null || dibuang.includes(pil)"
                                                class="min-h-14 rounded-2xl border-2 px-4 text-left text-[15px] font-semibold transition duration-500 ease-[cubic-bezier(.22,1,.36,1)]"
                                                :class="dibuang.includes(pil) ? 'scale-95 border-transparent bg-arang/5 text-arang/25 line-through'
                                                      : dijawab === null ? 'border-emas/35 bg-white hover:-translate-y-0.5 hover:border-emas hover:shadow-md'
                                                      : pil === s.benar ? 'border-suku bg-suku text-white shadow-[0_10px_24px_-12px_rgba(47,107,63,.9)]'
                                                      : pil === dijawab ? 'border-merah bg-merah/10 text-merah' : 'border-transparent bg-arang/5 opacity-50'"
                                                x-text="pil"></button>
                                    </template>
                                </div>
                                <div class="mt-4 flex items-start gap-3" x-show="dijawab !== null"
                                     x-transition:enter="transition duration-500 ease-[cubic-bezier(.22,1,.36,1)]" x-transition:enter-start="translate-y-3 opacity-0">
                                    <x-kerbau class="w-16 shrink-0" ::data-gaya="kerbau" />
                                    <div class="flex-1 rounded-2xl p-3 text-sm" :class="dijawab === s.benar ? 'bg-suku-muda' : 'bg-merah/5'">
                                        <p class="font-bold" :class="dijawab === s.benar ? 'text-suku' : 'text-merah'" x-text="dijawab === s.benar ? 'Betul!' : (dijawab === '' ? 'Waktu habis! Jawabannya: ' + s.benar : 'Belum tepat. Jawabannya: ' + s.benar)"></p>
                                        <p class="mt-0.5 text-arang/75" x-text="s.jelas"></p>
                                    </div>
                                </div>
                                <button type="button" x-show="dijawab !== null" x-on:click="lanjut()" class="tombol tombol-utama mt-4 w-full"
                                        x-text="nyawa <= 0 ? 'Nyawa habis · lihat hasil' : (i < soal.length - 1 ? 'Lanjut' : 'Lihat hasil')"></button>
                            </div>
                        </template>
                    </div>

                    {{-- hasil --}}
                    <div x-show="layar === 'hasil'" class="rounded-[28px] bg-[#fffaf0] p-7 text-center shadow-2xl">
                        <div class="flex justify-center gap-2">
                            <template x-for="b in 3" :key="b + '-' + bintang + '-' + layar">
                                <span class="size-14" :class="b <= bintang ? 'bintang-hasil text-emas drop-shadow-[0_4px_10px_rgba(229,168,35,.7)]' : 'text-arang/10'" :style="`animation-delay:${b * 180}ms`">{!! $bintang !!}</span>
                            </template>
                        </div>
                        <p class="mt-3 font-display text-2xl font-semibold" x-text="nyawa <= 0 ? 'Nyawa habis, coba lagi!' : bintang === 3 ? 'Sempurna!' : bintang >= 1 ? 'Bagus!' : 'Terus berlatih!'"></p>
                        <p x-ref="skorAkhir" class="mt-1 font-display text-6xl font-semibold tabular-nums text-marun" x-text="skorTampil"></p>
                        <div class="mx-auto mt-4 grid max-w-sm grid-cols-3 gap-2 text-sm">
                            <div class="rounded-2xl bg-white p-3"><p class="font-display text-xl font-semibold"><span x-text="benarJumlah"></span>/<span x-text="soal.length"></span></p><p class="text-xs text-arang/55">benar</p></div>
                            <div class="rounded-2xl bg-white p-3"><p class="font-display text-xl font-semibold" x-text="komboTerbaik"></p><p class="text-xs text-arang/55">kombo</p></div>
                            <div class="rounded-2xl bg-white p-3"><p class="font-display text-xl font-semibold text-emas-tua">+<span x-text="xpSesi"></span></p><p class="text-xs text-arang/55">XP</p></div>
                        </div>
                        <p class="mt-3 text-xs text-arang/55">3 bintang = semua benar · 2 bintang = 80% · 1 bintang = 60%. Dapat 2 bintang untuk membuka tingkat berikutnya.</p>
                        <div class="mt-6 flex flex-wrap justify-center gap-2">
                            <button type="button" x-on:click="mulai()" class="tombol tombol-utama">Main lagi</button>
                            <button type="button" x-on:click="keluar()" class="tombol tombol-garis">Selesai</button>
                            <button type="button" x-on:click="tantang()" class="tombol !bg-[#25d366] !text-white hover:!bg-[#1ebe5a]"><svg viewBox="0 0 24 24" class="size-4" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2c-1.5 0-3-.4-4.3-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2z"/></svg> Tantang teman</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ---------------- SOPAN ATAU TIDAK? ---------------- --}}
        <div id="sopan-tidak" class="scroll-mt-24" x-data="sopanTidak" x-on:keydown.window="tombolKey($event)" x-on:keydown.escape.window="aturan ? (aturan = false) : (layar !== 'pilih' && keluar())">
            <article class="ungkap group flex h-full flex-col overflow-hidden rounded-[28px] bg-white shadow-[0_20px_44px_-30px_rgba(90,40,10,.6)] ring-1 ring-emas/20">
                <div class="relative grid h-44 place-items-center overflow-hidden bg-gradient-to-br from-[#c8601a] to-[#8f3a0c]" aria-hidden="true">
                    <div class="tekstur-tenun absolute inset-0 opacity-20"></div>
                    <div class="pratinjau-geser relative w-60 rounded-2xl bg-white p-4 shadow-lg">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-arang/40">Pesan untuk Mamak</p>
                        <p class="mt-1 text-sm font-medium">Den dulu yo, nak singgah mambali makan siang.</p>
                    </div>
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 rounded-full bg-white/90 px-2.5 py-1 text-xs font-bold text-merah">← Tidak</span>
                    <span class="absolute right-4 top-1/2 -translate-y-1/2 rounded-full bg-white/90 px-2.5 py-1 text-xs font-bold text-suku">Sopan →</span>
                </div>
                <div class="flex flex-1 flex-col p-6">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="font-display text-3xl font-semibold">Sopan atau Tidak?</h2>
                        <div class="flex gap-0.5">
                            <template x-for="b in 3"><span class="size-5" :class="b <= ($store.akun.rekor.sopan[tingkat] ?? 0) ? 'text-emas' : 'text-arang/15'">{!! $bintang !!}</span></template>
                        </div>
                    </div>
                    <p class="mt-1 text-sm text-arang/65">Baca pesannya, lihat untuk siapa, lalu putuskan: gayanya sudah pas atau kurang sopan?
                        <button type="button" x-on:click="aturan = true" class="font-semibold text-marun underline-offset-2 hover:underline">Lihat aturan main</button></p>
                    <div class="mt-4 grid grid-cols-3 gap-2" role="group" aria-label="Pilih tingkat">
                        <template x-for="t in $store.akun.TINGKAT" :key="t">
                            <button type="button" class="pil-tingkat" :aria-pressed="tingkat === t" :disabled="!$store.akun.terbuka('sopan', t)" x-on:click="pilihTingkat(t)">
                                <span class="flex items-center gap-1 text-sm font-bold">
                                    <svg x-show="!$store.akun.terbuka('sopan', t)" viewBox="0 0 24 24" class="size-3.5" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg>
                                    <span x-text="TINGKAT_NAMA[t]"></span>
                                </span>
                                <span class="text-[11px] leading-tight text-arang/55" x-text="$store.akun.terbuka('sopan', t) ? `${ATURAN[t].kartu} kartu${ATURAN[t].detik ? ' · ' + ATURAN[t].detik + ' dtk' : ''}` : `Level ${$store.akun.SYARAT_LEVEL[t]}`"></span>
                            </button>
                        </template>
                    </div>
                    <p class="mt-2 text-xs text-arang/55" x-text="ATURAN[tingkat].ket"></p>
                    <button type="button" x-on:click="mulai()" class="tombol tombol-utama tombol-nyala w-full text-base !mt-5">Main <span x-text="TINGKAT_NAMA[tingkat]"></span></button>
                </div>
            </article>

            {{-- aturan main --}}
            <div x-show="aturan" x-cloak class="fixed inset-0 z-[75] grid place-items-center overflow-y-auto bg-arang/60 p-4 backdrop-blur-sm"
                 x-transition:enter="transition duration-300" x-transition:enter-start="opacity-0" x-transition:leave="transition duration-200" x-transition:leave-end="opacity-0"
                 role="dialog" aria-modal="true" aria-labelledby="judul-aturan">
                <div class="w-full max-w-lg rounded-[28px] bg-[#fffaf0] p-6 shadow-2xl md:p-7" x-show="aturan"
                     x-transition:enter="transition duration-500 ease-[cubic-bezier(.22,1,.36,1)]" x-transition:enter-start="translate-y-6 scale-95 opacity-0">
                    <h3 id="judul-aturan" class="font-display text-3xl font-semibold">Aturan main</h3>
                    <p class="mt-2 text-sm text-arang/70">Baca pesannya, lihat <b>untuk siapa</b>, lalu putuskan.</p>
                    <div class="mt-4 grid grid-cols-2 gap-2 text-sm">
                        <div class="rounded-2xl bg-merah/10 p-3 text-center"><b class="text-merah">← Tidak</b><p class="text-xs text-arang/60">kurang sopan untuknya</p></div>
                        <div class="rounded-2xl bg-suku-muda p-3 text-center"><b class="text-suku">Sopan →</b><p class="text-xs text-arang/60">gayanya sudah pas</p></div>
                    </div>
                    <p class="mt-4 text-xs font-bold uppercase tracking-[0.16em] text-arang/45">Kato nan ampek</p>
                    <div class="mt-2 grid grid-cols-2 gap-2 text-xs">
                        <div class="rounded-xl bg-[#b42323]/10 p-2.5"><b class="text-marun">Mandaki</b> · ke yang lebih tua</div>
                        <div class="rounded-xl bg-suku-muda p-2.5"><b class="text-suku">Manurun</b> · ke yang lebih muda</div>
                        <div class="rounded-xl bg-emas/15 p-2.5"><b class="text-emas-tua">Mandata</b> · ke yang sebaya</div>
                        <div class="rounded-xl bg-[#7a4a2a]/10 p-2.5"><b class="text-kayu">Malereang</b> · halus, ke yang disegani</div>
                    </div>
                    <p class="mt-4 text-xs text-arang/60">3 nyawa · 5 benar beruntun = XP ganda · bisa pakai tombol ← →</p>
                    <button type="button" x-on:click="tutupAturan()" class="tombol tombol-utama mt-5 w-full" x-text="$store.akun.sudahAturanSopan ? 'Mengerti' : 'Mengerti, mulai main'"></button>
                </div>
            </div>

            {{-- arena --}}
            <div x-show="layar !== 'pilih'" x-cloak class="fixed inset-0 z-[70] grid place-items-center overflow-y-auto bg-arang/60 p-4 backdrop-blur-sm"
                 x-transition:enter="transition duration-400" x-transition:enter-start="opacity-0" x-transition:leave="transition duration-200" x-transition:leave-end="opacity-0"
                 role="dialog" aria-modal="true" aria-label="Sopan atau Tidak?">
                <div class="relative w-full max-w-xl" x-show="layar !== 'pilih'"
                     x-transition:enter="transition duration-500 ease-[cubic-bezier(.22,1,.36,1)]" x-transition:enter-start="translate-y-6 scale-95 opacity-0">

                    <div x-show="layar === 'main'" class="rounded-[28px] bg-[#fffaf0] p-5 shadow-2xl md:p-7">
                        <div class="flex items-center gap-3">
                            <button type="button" x-on:click="keluar()" class="grid size-10 place-items-center rounded-full bg-arang/5 text-arang/60 transition hover:bg-arang/10" aria-label="Keluar">
                                <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg>
                            </button>
                            <div class="flex gap-0.5"><template x-for="n in 3"><span class="nyawa" :class="n > nyawa && 'hilang'">{!! $hati !!}</span></template></div>
                            <span x-show="kombo >= 2" x-cloak class="kombo-pop rounded-full bg-oranye px-2.5 py-1 text-xs font-bold text-white" x-text="`Kombo ${kombo}${kombo >= 5 ? ' · XP ×2' : ''}`"></span>
                            <button type="button" x-on:click="aturan = true" class="ml-auto grid size-9 place-items-center rounded-full bg-arang/5 text-sm font-bold text-arang/60 hover:bg-arang/10" aria-label="Aturan main">?</button>
                            <p class="text-sm font-semibold tabular-nums text-arang/60"><span x-text="i + 1"></span>/<span x-text="dek.length"></span></p>
                        </div>
                        <div x-show="ATURAN[tingkat].detik" class="relative mt-4 h-2.5 overflow-hidden rounded-full bg-krem-tua">
                            <div class="absolute inset-y-0 left-0 rounded-full bg-oranye" :style="`width:${sisa / (ATURAN[tingkat].detik || 1) * 100}%`"></div>
                        </div>

                        <template x-if="k">
                            <div>
                                {{-- untuk siapa pesan ini --}}
                                <div class="mt-4 flex items-center gap-3 rounded-2xl bg-white p-3 ring-1 ring-emas/30">
                                    <span class="grid size-12 shrink-0 place-items-center rounded-full bg-gradient-to-br from-emas to-oranye font-display text-xl font-semibold text-white" x-text="k.untuk[0]"></span>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-[11px] font-bold uppercase tracking-wider text-arang/45">Kamu mengirim pesan ini kepada</p>
                                        <p class="font-display text-xl font-semibold leading-tight" x-text="k.untuk"></p>
                                        <p class="text-xs text-arang/60" x-text="k.ket"></p>
                                    </div>
                                    <span x-show="tingkat === 'mudah'" class="shrink-0 rounded-full bg-suku-muda px-2.5 py-1 text-[11px] font-bold text-suku" x-text="'Pas: ' + LABEL_NADA[k.seharusnya].nama"></span>
                                </div>

                                {{-- kartu pesan yang bisa digeser --}}
                                <div class="relative mt-4 grid min-h-52 place-items-center overflow-hidden rounded-3xl bg-krem-tua p-4">
                                    <span class="pointer-events-none absolute left-4 top-4 rounded-full bg-merah px-3 py-1 text-xs font-bold text-white transition-opacity" :style="`opacity:${Math.min(1, Math.max(0, -dx / 90))}`">TIDAK SOPAN</span>
                                    <span class="pointer-events-none absolute right-4 top-4 rounded-full bg-suku px-3 py-1 text-xs font-bold text-white transition-opacity" :style="`opacity:${Math.min(1, Math.max(0, dx / 90))}`">SOPAN</span>
                                    <div x-ref="kartuGeser" x-show="!hasil" class="relative w-full max-w-sm cursor-grab touch-none select-none rounded-3xl bg-white p-5 shadow-lg active:cursor-grabbing"
                                         :style="`transform: translateX(${dx}px) rotate(${dx / 14}deg); box-shadow: 0 14px 30px -14px rgba(0,0,0,.35), 0 0 0 3px ${dx > 30 ? 'rgba(47,107,63,.7)' : dx < -30 ? 'rgba(200,40,30,.7)' : 'rgba(229,168,35,.25)'}`"
                                         x-on:pointerdown="tekan($event)" x-on:pointermove="seret($event)" x-on:pointerup="lepas()" x-on:pointercancel="lepas()">
                                        <svg viewBox="0 0 24 24" class="absolute -top-3 left-5 size-7 text-emas" fill="currentColor" aria-hidden="true"><path d="M9.5 6C6.5 7 5 9.5 5 13v5h6v-6H8c0-2 1-3.5 2.5-4zM19.5 6c-3 1-4.5 3.5-4.5 7v5h6v-6h-3c0-2 1-3.5 2.5-4z"/></svg>
                                        <p class="pt-2 text-lg font-medium leading-snug" x-text="k.teks"></p>
                                        <p class="mt-3 text-[11px] text-arang/40">Geser kartu ke kiri atau kanan</p>
                                    </div>
                                    <div x-show="hasil" x-ref="umpan" class="w-full max-w-sm"
                                         x-transition:enter="transition duration-500 ease-[cubic-bezier(.22,1,.36,1)]" x-transition:enter-start="translate-y-3 opacity-0">
                                        <div class="rounded-3xl bg-white p-5 shadow-lg">
                                            <p class="font-display text-2xl font-semibold" :class="hasil?.benar ? 'text-suku' : 'text-merah'"
                                               x-text="hasil?.waktuHabis ? 'Waktu habis!' : hasil?.benar ? 'Tepat!' : 'Kurang tepat'"></p>
                                            <p class="mt-2 text-sm leading-relaxed text-arang/80">
                                                Gaya kalimat ini <b x-text="LABEL_NADA[k.label].nama"></b> (<span x-text="LABEL_NADA[k.label].ket"></span>).
                                                Untuk <b x-text="k.untuk"></b>, yang pas adalah <b x-text="LABEL_NADA[k.seharusnya].nama"></b>.
                                                Jadi pesan ini <b :class="k.sopan ? 'text-suku' : 'text-merah'" x-text="k.sopan ? 'sudah sopan' : 'kurang sopan'"></b>.
                                            </p>
                                            <p class="mt-2 rounded-xl bg-krem px-3 py-2 text-sm italic text-arang/70" x-text="'“' + k.teks + '”'"></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-4 grid grid-cols-2 gap-2.5" x-show="!hasil">
                                    <button type="button" x-on:click="pilih(false)" class="tombol min-h-14 border-2 border-merah/40 bg-merah/5 text-merah hover:bg-merah/10">← Tidak sopan</button>
                                    <button type="button" x-on:click="pilih(true)" class="tombol min-h-14 border-2 border-suku/40 bg-suku/5 text-suku hover:bg-suku/10">Sopan →</button>
                                </div>
                                <button type="button" x-show="hasil" x-on:click="lanjut()" class="tombol tombol-utama mt-4 w-full"
                                        x-text="nyawa <= 0 ? 'Nyawa habis · lihat hasil' : (i < dek.length - 1 ? 'Lanjut' : 'Lihat hasil')"></button>
                            </div>
                        </template>
                    </div>

                    <div x-show="layar === 'hasil'" x-ref="hasilSopan" class="rounded-[28px] bg-[#fffaf0] p-7 text-center shadow-2xl">
                        <div class="flex justify-center gap-2">
                            <template x-for="b in 3" :key="b + '-' + bintang + '-' + layar">
                                <span class="size-14" :class="b <= bintang ? 'bintang-hasil text-emas drop-shadow-[0_4px_10px_rgba(229,168,35,.7)]' : 'text-arang/10'" :style="`animation-delay:${b * 180}ms`">{!! $bintang !!}</span>
                            </template>
                        </div>
                        <p class="mt-3 font-display text-5xl font-semibold text-marun"><span x-text="benarJumlah"></span>/<span x-text="dek.length"></span></p>
                        <p class="mt-1 text-arang/70" x-text="nyawa <= 0 ? 'Nyawa habis. Baca lagi aturan kato nan ampek, lalu coba lagi!' : 'pesan kamu nilai dengan tepat'"></p>
                        <p class="mt-2 font-semibold text-emas-tua">+<span x-text="xpSesi"></span> XP</p>
                        <div class="mt-6 flex flex-wrap justify-center gap-2">
                            <button type="button" x-on:click="mulai()" class="tombol tombol-utama">Main lagi</button>
                            <button type="button" x-on:click="keluar()" class="tombol tombol-garis">Selesai</button>
                            <button type="button" x-on:click="tantang()" class="tombol !bg-[#25d366] !text-white hover:!bg-[#1ebe5a]"><svg viewBox="0 0 24 24" class="size-4" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2c-1.5 0-3-.4-4.3-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2z"/></svg> Tantang teman</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <p class="mt-8 text-center text-xs text-arang/45">Soal disusun dari 22 hubungan keluarga dan ratusan kalimat sehari-hari yang dikumpulkan tim. Semua masih menunggu dicek penutur asli.</p>
</div>
@endsection
