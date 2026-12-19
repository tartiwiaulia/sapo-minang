@extends('layouts.app', ['judul' => 'Masuk'])

@section('isi')
<x-bingkai-akun judul-kiri="Selamat datang kembali, dunsanak." sapa="Lamo indak basuo!"
    :poin="['Pohon keluargamu tersimpan di akunmu', 'XP, level, dan lencana tidak hilang', 'Misi harian dan Peti Songket menunggu']">
    <h1 class="font-display text-3xl font-semibold">Masuk</h1>
    <p class="mt-1 text-sm text-arang/60">Belum punya akun? <a href="{{ route('daftar') }}" class="font-semibold text-marun hover:underline">Daftar dulu</a></p>

    <form method="POST" action="{{ url('/masuk') }}" class="relative mt-6 space-y-4" x-data="{ lihat: false, kirim: false }" x-on:submit="kirim = true" novalidate>
        @csrf
        <div>
            <label for="email" class="mb-1.5 block text-sm font-semibold">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus class="isian @error('email') salah @enderror" placeholder="nama@contoh.com">
            @error('email')<p class="mt-1 text-sm font-medium text-merah">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="password" class="mb-1.5 block text-sm font-semibold">Kata sandi</label>
            <div class="relative">
                <input id="password" name="password" :type="lihat ? 'text' : 'password'" autocomplete="current-password" required class="isian pr-24 @error('password') salah @enderror">
                <button type="button" x-on:click="lihat = !lihat" class="absolute right-2 top-1/2 min-h-9 -translate-y-1/2 rounded-full px-3 text-xs font-semibold text-marun hover:bg-marun/5" x-text="lihat ? 'Sembunyikan' : 'Lihat'"></button>
            </div>
            @error('password')<p class="mt-1 text-sm font-medium text-merah">{{ $message }}</p>@enderror
        </div>
        <x-captcha />
        <label class="flex items-center gap-2 text-sm text-arang/75"><input type="checkbox" name="ingat" value="1" class="size-4 accent-marun"> Ingat saya di perangkat ini</label>
        <button type="submit" class="tombol tombol-utama w-full text-base" :disabled="kirim">
            <span x-show="!kirim">Masuk</span>
            <span x-show="kirim" x-cloak>Memeriksa…</span>
        </button>
    </form>
</x-bingkai-akun>
@endsection
