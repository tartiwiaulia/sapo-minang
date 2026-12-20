@props(['ukuran' => 'md', 'gelap' => false])
{{-- Logo SapoMinang: satu bentuk yang sama di header, footer, dan halaman akun.
     ukuran: sm | md | lg. gelap: true kalau diletakkan di atas latar gelap/marun. --}}
@php
    $u = [
        'sm' => ['lambang' => 'size-8 rounded-[10px]', 'ikon' => 'h-4 w-5', 'teks' => 'text-[1.15rem]', 'jarak' => 'gap-2'],
        'md' => ['lambang' => 'size-9 rounded-xl', 'ikon' => 'h-[18px] w-6', 'teks' => 'text-[1.35rem]', 'jarak' => 'gap-2.5'],
        'lg' => ['lambang' => 'size-12 rounded-2xl', 'ikon' => 'h-6 w-8', 'teks' => 'text-[1.9rem]', 'jarak' => 'gap-3'],
    ][$ukuran];
@endphp
<span {{ $attributes->merge(['class' => "merek-kunci inline-flex items-center {$u['jarak']}"]) }}>
    <span class="merek-lambang grid shrink-0 place-items-center {{ $u['lambang'] }} {{ $gelap ? 'bg-krem/10 ring-1 ring-emas/40' : 'bg-gradient-to-br from-merah to-marun shadow-[0_6px_14px_-6px_rgba(155,28,28,.7)]' }}">
        <x-ikon-gonjong class="{{ $u['ikon'] }} text-emas" />
    </span>
    <span class="merek font-display font-semibold leading-none tracking-[-0.01em] {{ $u['teks'] }} {{ $gelap ? 'text-krem' : 'text-arang' }}">Sapo<span class="{{ $gelap ? 'text-emas' : 'text-marun' }}">Minang</span></span>
</span>
