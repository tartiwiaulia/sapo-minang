import Alpine from 'alpinejs';
import { buatStore } from './akun.js';
import { tanya, kartu, meterNada } from './tanya.js';
import { tebakSapaan, sopanTidak } from './main.js';
import { beranda, etek } from './beranda.js';
import { pasangGerakGlobal } from './gerak.js';

// Store dan komponen didaftarkan di antara import Alpine dan Alpine.start()
Alpine.store('akun', buatStore());
Alpine.data('tanya', tanya);
Alpine.data('kartu', kartu);
Alpine.data('meterNada', meterNada);
Alpine.data('tebakSapaan', tebakSapaan);
Alpine.data('sopanTidak', sopanTidak);
Alpine.data('beranda', beranda);
Alpine.data('etek', etek);

window.Alpine = Alpine;
Alpine.start();

pasangGerakGlobal();
