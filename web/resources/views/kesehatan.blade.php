@extends('layouts.app', ['judul' => 'Mode Demo'])

@php
    $layanan = ['router', 'ai1', 'ai2', 'ai3', 'ai4', 'llm'];
    $contoh = [
        'suami etek dari pihak ibu aku panggil apa?' => 'Kartu Jalur + simpul hantu di pohon',
        'etek aku panggil apa?' => 'Kartu Tanya balik (pihak ibu / ayah)',
        'apa itu bako?' => 'Kartu Adat bersumber',
        'coba sapa mamak' => 'Mode Coba sapa dia → Kartu Nada',
        'cara masak rendang' => 'Kartu Tolak, pohon tidak berubah',
    ];
@endphp

@section('isi')
<div class="mx-auto w-full max-w-3xl px-4 py-8 md:py-12" x-data="kesehatan()" x-init="cek()">
    <h1 class="font-display text-4xl font-semibold">Mode Demo</h1>
    <p class="mt-2 text-arang/70">Untuk presentasi: cek status layanan dan pakai 5 pertanyaan yang sudah disiapkan.</p>

    <div class="mt-6 flex flex-wrap gap-2">
        <template x-for="l in daftar" :key="l.nama">
            <span class="inline-flex items-center gap-2 rounded-full bg-white px-3 py-1.5 text-sm font-semibold ring-1 ring-suku/30">
                <span class="size-2 rounded-full" :class="l.ok ? 'bg-suku' : 'bg-merah'"></span>
                <span x-text="l.nama + ': ' + (l.ok ? 'ok' : 'tidak tersedia')"></span>
            </span>
        </template>
    </div>
    <p class="mt-2 text-xs text-arang/50">
        <span x-show="!dimuat">Memeriksa layanan…</span>
        <span x-show="dimuat && semuaOk" class="text-suku">Semua layanan AI siap.</span>
        <span x-show="dimuat && !semuaOk" class="text-merah" x-text="galat || 'Sebagian layanan belum siap — halaman Tanya akan memakai jawaban contoh.'"></span>
    </p>

    <ol class="mt-8 space-y-3">
        @foreach ($contoh as $tanya => $hasil)
            <li>
                <a href="{{ route('tanya', ['q' => $tanya]) }}" class="group flex items-center gap-4 rounded-2xl bg-white p-4 ring-1 ring-emas/20 transition hover:-translate-y-0.5 hover:shadow-md">
                    <span class="grid size-9 shrink-0 place-items-center rounded-full bg-marun font-display text-krem">{{ $loop->iteration }}</span>
                    <span class="flex-1"><span class="block font-semibold">“{{ $tanya }}”</span><span class="text-sm text-arang/60">{{ $hasil }}</span></span>
                    <span class="text-marun transition group-hover:translate-x-1" aria-hidden="true">→</span>
                </a>
            </li>
        @endforeach
    </ol>
</div>
@endsection
