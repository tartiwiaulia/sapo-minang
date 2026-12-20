<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

/**
 * Captcha gambar buatan sendiri (GD), tanpa layanan pihak ketiga.
 * Jawaban disimpan sebagai hash di sesi, berlaku 5 menit, dan sekali pakai.
 */
class CaptchaController extends Controller
{
    private const HURUF = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789'; // tanpa 0/O, 1/I/L yang mirip
    private const PANJANG = 5;
    private const BERLAKU_DETIK = 300;

    public function gambar(Request $request): Response
    {
        $kode = '';
        for ($i = 0; $i < self::PANJANG; $i++) {
            $kode .= self::HURUF[random_int(0, strlen(self::HURUF) - 1)];
        }
        $request->session()->put('captcha', [
            'hash' => hash('sha256', $kode.config('app.key')),
            'kadaluarsa' => now()->addSeconds(self::BERLAKU_DETIK)->timestamp,
        ]);

        return response($this->lukis($kode), 200, [
            'Content-Type' => 'image/png',
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
        ]);
    }

    /** Cek jawaban captcha (tidak peka huruf besar/kecil), lalu hapus supaya sekali pakai. */
    public static function cocok(Request $request, ?string $jawaban): bool
    {
        $data = $request->session()->pull('captcha');
        if (! $data || ! $jawaban || now()->timestamp > $data['kadaluarsa']) {
            return false;
        }

        return hash_equals($data['hash'], hash('sha256', Str::upper(trim($jawaban)).config('app.key')));
    }

    private function lukis(string $kode): string
    {
        $w = 220;
        $h = 72;
        $img = imagecreatetruecolor($w, $h);
        imagealphablending($img, true);

        // latar krem bergradasi
        for ($y = 0; $y < $h; $y++) {
            $t = $y / $h;
            $warna = imagecolorallocate($img, (int) (252 - 10 * $t), (int) (246 - 14 * $t), (int) (236 - 24 * $t));
            imageline($img, 0, $y, $w, $y, $warna);
        }

        // motif belah ketupat samar
        $motif = imagecolorallocatealpha($img, 183, 132, 26, 105);
        for ($x = -20; $x < $w + 20; $x += 18) {
            imageline($img, $x, 0, $x + $h, $h, $motif);
            imageline($img, $x + $h, 0, $x, $h, $motif);
        }

        // garis pengacau melengkung
        for ($i = 0; $i < 5; $i++) {
            $c = imagecolorallocatealpha($img, random_int(120, 200), random_int(30, 90), random_int(20, 40), 70);
            imagesetthickness($img, random_int(1, 2));
            imagearc($img, random_int(0, $w), random_int(0, $h), random_int(80, 260), random_int(30, 90), random_int(0, 360), random_int(0, 360), $c);
        }
        imagesetthickness($img, 1);

        $font = $this->cariFont();
        $palet = [[155, 28, 28], [26, 21, 18], [122, 74, 42], [183, 90, 10], [47, 107, 63]];
        $lebarHuruf = ($w - 30) / strlen($kode);
        foreach (str_split($kode) as $i => $huruf) {
            [$r, $g, $b] = $palet[array_rand($palet)];
            $c = imagecolorallocate($img, $r, $g, $b);
            $x = (int) (16 + $i * $lebarHuruf + random_int(-3, 3));
            if ($font) {
                $ukuran = random_int(26, 32);
                imagettftext($img, $ukuran, random_int(-24, 24), $x, (int) ($h / 2 + $ukuran / 2.4 + random_int(-5, 5)), $c, $font, $huruf);
            } else {
                // cadangan tanpa TTF: huruf bawaan GD diperbesar
                $kecil = imagecreatetruecolor(12, 16);
                $bg = imagecolorallocate($kecil, 255, 0, 255);
                imagefill($kecil, 0, 0, $bg);
                imagecolortransparent($kecil, $bg);
                imagestring($kecil, 5, 1, 0, $huruf, imagecolorallocate($kecil, $r, $g, $b));
                $putar = imagerotate($kecil, random_int(-20, 20), $bg);
                imagecopyresized($img, $putar, $x, random_int(8, 18), 0, 0, 30, 42, imagesx($putar), imagesy($putar));
                imagedestroy($kecil);
                imagedestroy($putar);
            }
        }

        // bintik pengacau
        for ($i = 0; $i < 260; $i++) {
            $c = imagecolorallocatealpha($img, random_int(60, 160), random_int(40, 110), random_int(20, 60), random_int(50, 100));
            imagesetpixel($img, random_int(0, $w - 1), random_int(0, $h - 1), $c);
        }

        ob_start();
        imagepng($img);
        imagedestroy($img);

        return ob_get_clean();
    }

    private function cariFont(): ?string
    {
        if (! function_exists('imagettftext')) {
            return null;
        }
        $calon = [
            resource_path('fonts/captcha.ttf'),
            'C:/Windows/Fonts/georgiab.ttf',
            'C:/Windows/Fonts/verdanab.ttf',
            'C:/Windows/Fonts/arialbd.ttf',
            '/usr/share/fonts/truetype/dejavu/DejaVuSerif-Bold.ttf',
            '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf',
            '/usr/share/fonts/dejavu/DejaVuSans-Bold.ttf',
            '/System/Library/Fonts/Supplemental/Georgia Bold.ttf',
        ];
        foreach ($calon as $f) {
            if (is_file($f)) {
                return $f;
            }
        }

        return null;
    }
}
