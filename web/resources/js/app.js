import Alpine from 'alpinejs';
import { buatStore } from './akun.js';
import { tanya, kartu, meterNada } from './tanya.js';
import { tebakSapaan, sopanTidak } from './main.js';
import { beranda, etek, caraKerja } from './beranda.js';
import { profil } from './profil.js';
import { kamus } from './kamus.js';
import { kesehatan } from './kesehatan.js';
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
Alpine.data('caraKerja', caraKerja);
Alpine.data('profil', profil);
Alpine.data('kamus', kamus);
Alpine.data('kesehatan', kesehatan);

window.Alpine = Alpine;
Alpine.start();

pasangGerakGlobal();
