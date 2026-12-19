@props(['teks' => 'Mau manggil siapa hari ini?', 'sapa' => true, 'jeda' => 1800, 'gelembungKiri' => false, 'bayang' => true])
{{-- Etek: pemandu. Dua pose (diam, melambai) bertukar mulus; suntiang berputar pelan dan berkilau. --}}
<div x-data="etek({ teks: @js($teks), sapa: @js($sapa), jeda: @js($jeda) })" {{ $attributes->merge(['class' => 'relative select-none']) }}>
    <button type="button" class="group relative block w-full cursor-pointer focus-visible:outline-none" x-on:click="lambai()" x-on:mouseenter="lambai()" aria-label="Etek, pemandu SapoMinang. Sentuh untuk menyapa">
        <div class="etek-ambang relative" x-ref="badan">
            @if ($bayang)
                {{-- bayangan di kaki --}}
                <span class="absolute -bottom-1 left-1/2 h-4 w-2/3 -translate-x-1/2 rounded-[50%] bg-arang/15 blur-md" aria-hidden="true"></span>
            @endif
            <div class="relative" style="aspect-ratio: 598 / 955">
                <template x-for="(src, nama) in POSE" :key="nama">
                    <img :src="src" alt="" draggable="false"
                         class="absolute inset-0 size-full object-contain transition-opacity duration-500 ease-in-out drop-shadow-[0_10px_14px_rgba(70,30,10,.25)]"
                         :class="pose === nama ? 'opacity-100' : 'opacity-0'">
                </template>
                {{-- suntiang emas: salinan yang dipotong melingkar lalu diputar pelan --}}
                <img src="/img/etek.webp" alt="" draggable="false" class="suntiang absolute inset-0 size-full object-contain" style="--x: 27.8%; clip-path: circle(7.6% at 27.8% 18.6%); transform-origin: 27.8% 18.6%" aria-hidden="true">
                <img src="/img/etek.webp" alt="" draggable="false" class="suntiang absolute inset-0 size-full object-contain" style="clip-path: circle(7.6% at 77.6% 18.6%); transform-origin: 77.6% 18.6%; animation-delay: -2.5s" aria-hidden="true">
                <span class="kilau-bintang" style="left: 22%; top: 13%"></span>
                <span class="kilau-bintang" style="left: 82%; top: 15%; animation-delay: 1.7s"></span>
                <span class="kilau-bintang" style="left: 29%; top: 24%; animation-delay: 3.1s"></span>
            </div>
        </div>
    </button>
    <div x-show="gelembung" x-cloak x-ref="gelembungEl"
         @class(['pointer-events-none absolute top-[6%] z-10 w-max max-w-[13rem] rounded-2xl bg-white px-4 py-2.5 text-sm font-semibold text-arang shadow-lg ring-1 ring-emas/40',
                 'right-[78%] rounded-br-sm' => $gelembungKiri, 'left-[72%] rounded-bl-sm' => ! $gelembungKiri])
         role="status" x-text="teks"></div>
</div>
