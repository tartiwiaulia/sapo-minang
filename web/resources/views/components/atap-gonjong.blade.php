@props(['warna' => '#2f6b3f', 'label' => 'Rumah gadang', 'id' => 'g'])
{{-- Atap rumah gadang bergonjong: atap ijuk bergradasi dengan serat, 4 tanduk melengkung berujung emas,
     pita ukiran pucuak rabuang di bawahnya. Dipakai sebagai penanda zona kaum di pohon. --}}
<div {{ $attributes->merge(['class' => 'mahkota-gonjong']) }}>
    <svg viewBox="0 0 240 118" aria-hidden="true">
        <defs>
            <linearGradient id="ijuk-{{ $id }}" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0" stop-color="#4a3424"/>
                <stop offset=".55" stop-color="#2b1d14"/>
                <stop offset="1" stop-color="#1a110b"/>
            </linearGradient>
            <linearGradient id="kilap-{{ $id }}" x1="0" y1="0" x2="1" y2="0">
                <stop offset="0" stop-color="#fff" stop-opacity="0"/>
                <stop offset=".5" stop-color="#ffe7b0" stop-opacity=".35"/>
                <stop offset="1" stop-color="#fff" stop-opacity="0"/>
            </linearGradient>
            <linearGradient id="emas-{{ $id }}" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0" stop-color="#fff1b8"/>
                <stop offset=".5" stop-color="#e5a823"/>
                <stop offset="1" stop-color="#9a6a12"/>
            </linearGradient>
            <pattern id="pucuak-{{ $id }}" width="12" height="10" patternUnits="userSpaceOnUse">
                <path d="M0 10 6 1l6 9z" fill="#e5a823"/>
                <path d="M3 10 6 5.5 9 10z" fill="{{ $warna }}"/>
            </pattern>
        </defs>
        {{-- dinding & tiang --}}
        <path d="M44 86h152v26H44z" fill="#7a4a2a"/>
        <path d="M44 86h152v4H44z" fill="#5b3519"/>
        @foreach ([62, 92, 120, 148, 178] as $x)
            <rect x="{{ $x - 7 }}" y="93" width="14" height="15" rx="2" fill="#3a2414"/>
            <rect x="{{ $x - 5 }}" y="95" width="10" height="11" rx="1.5" fill="#f3c96a" opacity=".55"/>
        @endforeach
        {{-- pita ukiran di bawah atap --}}
        <rect x="34" y="74" width="172" height="13" fill="{{ $warna }}"/>
        <rect x="34" y="75.5" width="172" height="10" fill="url(#pucuak-{{ $id }})"/>
        <path d="M34 74h172M34 87h172" stroke="#e5a823" stroke-width="1.4"/>
        {{-- atap ijuk dengan 4 gonjong --}}
        <path d="M4 6C14 30 22 52 40 64c-4 4-8 8-10 12h180c-2-4-6-8-10-12 18-12 26-34 36-58-14 16-30 28-50 33-10-10-16-24-20-36-6 14-14 26-26 34-6 1-14 1-20 0-12-8-20-20-26-34-4 12-10 26-20 36C34 34 18 22 4 6z"
              fill="url(#ijuk-{{ $id }})"/>
        {{-- serat ijuk --}}
        <g fill="none" stroke="#6b4c34" stroke-width=".9" opacity=".7">
            <path d="M12 16c10 18 18 34 32 46"/><path d="M20 22c9 15 16 28 28 39"/>
            <path d="M228 16c-10 18-18 34-32 46"/><path d="M220 22c-9 15-16 28-28 39"/>
            <path d="M97 12c4 12 10 20 18 25"/><path d="M163 12c-4 12-10 20-18 25"/>
            <path d="M64 66h112M52 70h136"/>
        </g>
        <path d="M4 6C14 30 22 52 40 64c-4 4-8 8-10 12h180" fill="none" stroke="url(#kilap-{{ $id }})" stroke-width="3"/>
        {{-- ujung gonjong emas --}}
        <g class="ujung-emas" fill="url(#emas-{{ $id }})">
            <path d="M4 6 0 -4l7 6z"/><path d="M236 6l4-10-7 6z"/>
            <path d="M94 3 93 -8l5 9z"/><path d="M166 3l1-11-5 9z"/>
            <circle cx="4" cy="6" r="2.4"/><circle cx="236" cy="6" r="2.4"/><circle cx="94" cy="3" r="2.2"/><circle cx="166" cy="3" r="2.2"/>
        </g>
    </svg>
    <span class="papan-nama" style="background: {{ $warna }}">{{ $label }}</span>
</div>
