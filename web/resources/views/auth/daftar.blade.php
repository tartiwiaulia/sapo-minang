@extends('layouts.app', ['judul' => 'Daftar'])

@section('isi')
<x-bingkai-akun judul-kiri="Mulai menyusun pohon keluargamu." sapa="Salamaik datang!"
    :poin="['Tanya sapaan apa saja, jawabannya bersumber', 'Pohon keluarga yang tumbuh dari pertanyaanmu', 'Mini game dengan level, kombo, dan lencana']">
    <h1 class="font-display text-3xl font-semibold">Buat akun</h1>

    <form method="POST" action="{{ url('/daftar') }}" class="relative mt-6 space-y-4" novalidate
          x-data="{ lihat: false, kirim: false, sandi: '', ulang: '',
                    get kuat() { let n = 0; if (this.sandi.length >= 8) n++; if (/[a-zA-Z]/.test(this.sandi) && /\d/.test(this.sandi)) n++; if (this.sandi.length >= 12 || /[^a-zA-Z0-9]/.test(this.sandi)) n++; return n } }"
          x-on:submit="kirim = true">
        @csrf
        <div>
            <label for="name" class="mb-1.5 block text-sm font-semibold">Nama panggilan</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="nickname" required autofocus maxlength="60" class="isian @error('name') salah @enderror" placeholder="misal: Rina">
            @error('name')<p class="mt-1 text-sm font-medium text-merah">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="email" class="mb-1.5 block text-sm font-semibold">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required class="isian @error('email') salah @enderror" placeholder="nama@contoh.com">
            @error('email')<p class="mt-1 text-sm font-medium text-merah">{{ $message }}</p>@enderror
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="password" class="mb-1.5 block text-sm font-semibold">Kata sandi</label>
                <div class="relative">
                    <input id="password" name="password" :type="lihat ? 'text' : 'password'" x-model="sandi" autocomplete="new-password" required class="isian pr-14 @error('password') salah @enderror">
                    <x-tombol-mata class="absolute right-1.5 top-1/2 -translate-y-1/2" />
                </div>
            </div>
            <div>
                <label for="password_confirmation" class="mb-1.5 block text-sm font-semibold">Ulangi kata sandi</label>
                <div class="relative">
                    <input id="password_confirmation" name="password_confirmation" :type="lihat ? 'text' : 'password'" x-model="ulang" autocomplete="new-password" required class="isian pr-14" :class="ulang && ulang !== sandi && 'salah'">
                    <x-tombol-mata class="absolute right-1.5 top-1/2 -translate-y-1/2" />
                </div>
            </div>
        </div>
        <div class="-mt-1 flex items-center gap-3">
            <div class="flex flex-1 gap-1" aria-hidden="true">
                <template x-for="n in 3"><span class="h-1.5 flex-1 rounded-full transition-colors duration-500" :class="n <= kuat ? (kuat === 1 ? 'bg-merah' : kuat === 2 ? 'bg-emas' : 'bg-suku') : 'bg-arang/10'"></span></template>
            </div>
            <span class="text-xs text-arang/55" x-text="!sandi ? 'Min. 8 karakter, huruf + angka' : ['Terlalu lemah', 'Lemah', 'Cukup', 'Kuat'][kuat]"></span>
        </div>
        @error('password')<p class="-mt-2 text-sm font-medium text-merah">{{ $message }}</p>@enderror
        <p x-show="ulang && ulang !== sandi" x-cloak class="-mt-2 text-sm text-merah">Kata sandi belum sama.</p>
        <x-captcha />
        <label class="flex items-start gap-2 text-sm text-arang/75">
            <input type="checkbox" name="setuju" value="1" class="mt-0.5 size-4 accent-marun" @checked(old('setuju'))>
            <span>Saya mengerti SapoMinang masih terus disempurnakan, dan isinya sedang dicek bersama penutur asli Minang.</span>
        </label>
        @error('setuju')<p class="-mt-2 text-sm font-medium text-merah">{{ $message }}</p>@enderror
        <button type="submit" class="tombol tombol-utama w-full text-base" :disabled="kirim">
            <span x-show="!kirim">Buat akun</span>
            <span x-show="kirim" x-cloak>Menyiapkan akunmu…</span>
        </button>
    </form>
    <p class="mt-6 border-t border-arang/10 pt-5 text-center text-sm text-arang/60">Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-marun hover:underline">Masuk di sini</a></p>
</x-bingkai-akun>
@endsection
