{{-- Pemuat "Menenun Jawaban": benang emas & merah bersilang, pelanduak (sekoci) bolak-balik,
     pola songket terbuka sedikit demi sedikit mengikuti langkah. Dipakai di dalam komponen tanya (langkah, langkahTeks). --}}
<div class="flex items-center gap-4 rounded-2xl bg-white/80 px-4 py-3 shadow-sm ring-1 ring-emas/25" role="status" aria-live="polite">
    <svg viewBox="0 0 180 56" class="h-12 w-40 shrink-0" aria-hidden="true">
        <defs>
            <clipPath id="buka-pola"><rect x="0" y="0" height="56" :width="18 + (langkah + 1) * 54" style="transition: width .7s cubic-bezier(.22,1,.36,1)"/></clipPath>
        </defs>
        {{-- benang lungsin --}}
        <g class="benang-lungsin">
            @for ($x = 8; $x <= 172; $x += 12)
                <line x1="{{ $x }}" y1="4" x2="{{ $x }}" y2="52"/>
            @endfor
        </g>
        {{-- pola songket yang terbuka --}}
        <g clip-path="url(#buka-pola)">
            @for ($x = 14; $x <= 170; $x += 24)
                <path d="M{{ $x }} 28l9-10 9 10-9 10z" fill="#e5a823" opacity=".85"/>
                <path d="M{{ $x }} 28l5-5 4 5-4 5z" fill="#9b1c1c" transform="translate(4 0)"/>
            @endfor
        </g>
        {{-- benang pakan bersilang --}}
        <path class="benang-pakan" stroke="#e5a823" d="M4 14 Q 24 8 44 14 T 84 14 T 124 14 T 176 14"/>
        <path class="benang-pakan" stroke="#c8281e" style="animation-direction: reverse" d="M4 44 Q 24 50 44 44 T 84 44 T 124 44 T 176 44"/>
        {{-- pelanduak --}}
        <g class="pelanduak">
            <path d="M6 22h14l4 6-4 6H6l-4-6z" fill="#7a4a2a"/>
            <path d="M8 28h12" stroke="#e5a823" stroke-width="2"/>
        </g>
    </svg>
    <div class="relative h-5 flex-1 overflow-hidden text-sm font-medium text-arang/75">
        <template x-for="(t, i) in langkahTeks" :key="i">
            <span class="absolute inset-0 transition duration-500"
                  :class="i === langkah ? 'translate-y-0 opacity-100' : (i < langkah ? '-translate-y-4 opacity-0' : 'translate-y-4 opacity-0')"
                  x-text="t"></span>
        </template>
    </div>
</div>
