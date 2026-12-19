{{-- keadaan kosong: kerbau bernapas, contoh pertanyaan mengambang --}}
<div class="flex items-end gap-3">
    <x-kerbau class="w-20 shrink-0" />
    <div class="rounded-2xl rounded-bl-sm bg-white p-4 shadow-sm ring-1 ring-emas/20">
        <p class="font-display text-lg font-semibold">Assalamualaikum! Mau manggil siapa?</p>
        <p class="mt-1 text-sm text-arang/70">Tulis bebas, boleh campur Indonesia dan Minang. Jawabannya muncul di kartu, dan orangnya menyala di pohonmu.</p>
        <div class="mt-3 flex flex-wrap gap-2">
            <template x-for="(c, i) in p.chip" :key="c">
                <button type="button" class="chip chip-mengambang" :style="`animation-delay:${-i * 1.1}s`" x-on:click="pilihChip(c, $el)" x-text="c"></button>
            </template>
        </div>
    </div>
</div>
