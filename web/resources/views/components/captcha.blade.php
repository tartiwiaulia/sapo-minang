{{-- Captcha gambar: kode 5 huruf, bisa diganti; jawaban dicek di server (CaptchaController). --}}
<div x-data="{ t: Date.now(), muat: true }">
    <label for="captcha" class="mb-1.5 block text-sm font-semibold">Ketik kode di gambar</label>
    <div class="flex items-center gap-2">
        <div class="relative h-[72px] w-[220px] shrink-0 overflow-hidden rounded-[14px]">
            <div x-show="muat" class="absolute inset-0 animate-pulse rounded-[14px] bg-krem-tua"></div>
            <img :src="`{{ route('captcha') }}?t=${t}`" x-on:load="muat = false" alt="Kode captcha. Kalau sulit dibaca, tekan tombol ganti kode." width="220" height="72" class="captcha-gambar">
        </div>
        <button type="button" x-on:click="muat = true; t = Date.now(); $refs.isi.value = ''; $refs.isi.focus()" class="grid size-12 shrink-0 place-items-center rounded-full bg-white text-marun ring-1 ring-emas/40 transition duration-500 hover:rotate-180 hover:bg-krem" aria-label="Ganti kode captcha">
            <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12a8 8 0 0 1 14-5.3M20 12a8 8 0 0 1-14 5.3M18 3v4h-4M6 21v-4h4"/></svg>
        </button>
    </div>
    <input id="captcha" name="captcha" x-ref="isi" type="text" inputmode="text" autocomplete="off" autocapitalize="characters" spellcheck="false" maxlength="5" required
           class="isian mt-2 font-mono text-lg uppercase tracking-[0.35em] @error('captcha') salah @enderror" placeholder="•••••" aria-describedby="captcha-ket">
    <p id="captcha-ket" class="mt-1 text-xs text-arang/50">Huruf besar/kecil tidak masalah. Kode berlaku 5 menit.</p>
    @error('captcha')<p class="mt-1 text-sm font-medium text-merah">{{ $message }}</p>@enderror
    {{-- jebakan bot: manusia tidak melihat kolom ini --}}
    <div class="absolute -left-[9999px]" aria-hidden="true"><label>Situs web <input type="text" name="situs_web" tabindex="-1" autocomplete="off"></label></div>
</div>
