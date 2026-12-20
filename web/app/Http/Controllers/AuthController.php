<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function formMasuk(): View
    {
        return view('auth.masuk');
    }

    public function formDaftar(): View
    {
        return view('auth.daftar');
    }

    public function masuk(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'captcha' => ['required', 'string'],
        ], $this->pesan());

        if (filled($request->input('situs_web'))) { // jebakan bot (kolom tersembunyi)
            return back()->withErrors(['email' => 'Permintaan ditolak.'])->onlyInput('email');
        }

        $kunciBatas = 'masuk:'.Str::lower($data['email']).'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($kunciBatas, 5)) {
            $detik = RateLimiter::availableIn($kunciBatas);

            return back()->withErrors(['email' => "Terlalu banyak percobaan. Coba lagi dalam {$detik} detik."])->onlyInput('email');
        }

        if (! CaptchaController::cocok($request, $data['captcha'])) {
            RateLimiter::hit($kunciBatas, 60);

            return back()->withErrors(['captcha' => 'Kode captcha salah atau sudah kedaluwarsa. Coba kode yang baru.'])->onlyInput('email');
        }

        if (! Auth::attempt(['email' => $data['email'], 'password' => $data['password']], $request->boolean('ingat'))) {
            RateLimiter::hit($kunciBatas, 60);

            return back()->withErrors(['email' => 'Email atau kata sandi tidak cocok.'])->onlyInput('email');
        }

        RateLimiter::clear($kunciBatas);
        $request->session()->regenerate();

        return redirect()->intended(route('tanya'))->with('sambut', 'Selamat datang kembali, '.Str::before(Auth::user()->name, ' ').'!');
    }

    public function daftar(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:60'],
            'email' => ['required', 'email', 'max:120', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'captcha' => ['required', 'string'],
            'setuju' => ['accepted'],
        ], $this->pesan());

        if (filled($request->input('situs_web'))) {
            return back()->withErrors(['email' => 'Permintaan ditolak.'])->withInput($request->except('password', 'password_confirmation'));
        }

        if (! CaptchaController::cocok($request, $data['captcha'])) {
            return back()->withErrors(['captcha' => 'Kode captcha salah atau sudah kedaluwarsa. Coba kode yang baru.'])
                ->withInput($request->except('password', 'password_confirmation', 'captcha'));
        }

        $user = User::create([
            'name' => $data['name'],
            'email' => Str::lower($data['email']),
            'password' => $data['password'],
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('tanya')->with('sambut', 'Akunmu sudah jadi, '.Str::before($user->name, ' ').'. Ayo mulai bertanya!');
    }

    public function keluar(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda');
    }

    private function pesan(): array
    {
        return [
            'required' => 'Kolom ini wajib diisi.',
            'email' => 'Format email belum benar.',
            'email.unique' => 'Email ini sudah terdaftar. Coba masuk saja.',
            'name.min' => 'Nama minimal 2 huruf.',
            'password.confirmed' => 'Konfirmasi kata sandi belum sama.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.letters' => 'Kata sandi harus memuat huruf.',
            'password.numbers' => 'Kata sandi harus memuat angka.',
            'setuju.accepted' => 'Centang dulu persetujuannya, ya.',
        ];
    }
}
