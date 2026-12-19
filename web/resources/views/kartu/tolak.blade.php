{{-- Kartu Tolak: kerbau menggeleng sopan, 3 saran pertanyaan. Pohon tidak berubah. --}}
<div x-data="kartu" data-jenis="tolak" class="flex w-full max-w-md items-end gap-3">
    <x-kerbau gaya="geleng" class="w-16 shrink-0" />
    <div class="rounded-2xl rounded-bl-sm bg-[#f1ede6] p-4 shadow-sm ring-1 ring-arang/10">
        <p class="text-[15px] font-medium" x-text="p.kartu.depan.ringkas"></p>
        <div class="mt-3 flex flex-wrap gap-2" x-show="p.chip?.length">
            <template x-for="(c, i) in p.chip" :key="c">
                <button type="button" class="chip" x-on:click="pilihChip(c, $el)" x-text="c"
                        x-init="$el.animate([{ opacity: 0, transform: 'scale(.8)' }, { opacity: 1, transform: 'none' }], { duration: 380, delay: 300 + i * 100, easing: 'cubic-bezier(.34,1.56,.64,1)', fill: 'backwards' })"></button>
            </template>
        </div>
    </div>
</div>
