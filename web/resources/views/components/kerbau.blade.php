@props(['gaya' => 'diam'])
{{-- Maskot anak kerbau. gaya: diam | senang | bingung | geleng (bisa diikat ke Alpine lewat ::data-gaya).
     Pembungkus luar tanpa `position` supaya pemanggil bebas memberi absolute/relative. --}}
<div {{ $attributes->merge(['class' => 'kerbau select-none']) }} data-gaya="{{ $gaya }}">
    <div class="relative">
        <span class="absolute -bottom-0.5 left-1/2 h-3 w-3/4 -translate-x-1/2 rounded-[50%] bg-arang/15 blur-sm" aria-hidden="true"></span>
        <img src="/img/kerbau.webp" alt="Maskot anak kerbau" draggable="false" class="kerbau-badan relative w-full" style="aspect-ratio: 640 / 601">
    </div>
</div>
