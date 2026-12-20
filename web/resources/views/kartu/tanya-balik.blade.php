{{-- Kartu Tanya balik: tanda tanya bergoyang sekali, chip muncul bergantian --}}
<div x-data="kartu" data-jenis="tanya_balik" class="w-full max-w-md">
    <div class="rounded-2xl border border-arang/10 bg-white p-5 shadow-sm">
        <div class="flex items-start gap-3">
            <span class="grid size-10 shrink-0 place-items-center rounded-full bg-emas/20 font-display text-2xl font-bold text-emas-tua"
                  x-init="$nextTick(() => window.Alpine && $el.animate([{ rotate: '0deg' }, { rotate: '-18deg' }, { rotate: '14deg' }, { rotate: '-8deg' }, { rotate: '0deg' }], { duration: 700, delay: 250, easing: 'ease-in-out' }))">?</span>
            <div>
                <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-arang/45">Biar tepat, aku tanya dulu</p>
                <p class="mt-1 text-[15px] font-semibold" x-text="p.kartu.depan.pertanyaan"></p>
            </div>
        </div>
        <div class="mt-4 flex flex-wrap gap-2">
            <template x-for="(c, i) in p.chip" :key="c">
                <button type="button" class="chip" x-on:click="pilihChip(c, $el)" x-text="c"
                        x-init="$el.animate([{ opacity: 0, transform: 'translateY(10px) scale(.8)' }, { opacity: 1, transform: 'translateY(-3px) scale(1.04)', offset: .7 }, { opacity: 1, transform: 'none' }], { duration: 480, delay: 350 + i * 110, easing: 'cubic-bezier(.34,1.56,.64,1)', fill: 'backwards' })"></button>
            </template>
        </div>
    </div>
</div>
