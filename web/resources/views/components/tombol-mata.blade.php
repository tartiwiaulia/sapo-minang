{{-- Tombol lihat/sembunyikan kata sandi. Memakai variabel Alpine `lihat` dari induknya. --}}
<button type="button" x-on:click="lihat = !lihat" {{ $attributes->merge(['class' => 'grid size-10 place-items-center rounded-full text-arang/50 transition hover:bg-marun/5 hover:text-marun']) }}
        :aria-label="lihat ? 'Sembunyikan kata sandi' : 'Lihat kata sandi'" :aria-pressed="lihat">
    <svg x-show="!lihat" viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
    <svg x-show="lihat" x-cloak viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3l18 18M10.6 5.1A10 10 0 0 1 12 5c6.4 0 10 7 10 7a17 17 0 0 1-3.2 4M6.6 6.6C3.7 8.4 2 12 2 12s3.6 7 10 7c1.9 0 3.6-.6 5-1.4M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
</button>
