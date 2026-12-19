@props(['judulKiri' => '', 'poin' => [], 'sapa' => 'Ayo masuk!'])
{{-- Bingkai halaman akun: ilustrasi di kiri (desktop), formulir di kanan. --}}
<div class="mx-auto grid w-full max-w-6xl flex-1 gap-8 px-4 py-8 md:grid-cols-2 md:py-12">
    <aside class="panel-marun relative hidden overflow-hidden p-8 md:flex md:flex-col">
        <div class="tekstur-tenun pointer-events-none absolute inset-0 opacity-15" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -right-20 -top-20 size-80 rounded-full bg-[radial-gradient(closest-side,rgba(255,213,106,.35),transparent)]" aria-hidden="true"></div>
        <p class="relative merek font-display text-3xl font-semibold">Sapo<span class="text-emas">Minang</span></p>
        <h2 class="relative mt-6 font-display text-4xl font-semibold leading-tight">{{ $judulKiri }}</h2>
        <ul class="relative mt-6 space-y-3 text-sm text-krem/85">
            @foreach ($poin as $p)
                <li class="flex gap-3"><span class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-full bg-emas text-arang"><svg viewBox="0 0 24 24" class="size-3.5" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5 9-10"/></svg></span>{{ $p }}</li>
            @endforeach
        </ul>
        <div class="relative mt-auto flex items-end justify-between pt-8">
            <img src="/img/rumah-gadang.webp" alt="" class="w-[62%] drop-shadow-[0_16px_20px_rgba(0,0,0,.35)]" aria-hidden="true">
            <div class="w-[32%]"><x-etek :teks="$sapa" :sapa="true" :gelembung-kiri="true" /></div>
        </div>
    </aside>
    <div class="flex items-center">
        <div class="panel w-full p-6 md:p-9">
            {{ $slot }}
        </div>
    </div>
</div>
