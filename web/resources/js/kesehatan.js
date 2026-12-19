// Halaman Mode Demo: status layanan AI diambil dari GET /api/kesehatan
// (Laravel meneruskan ke ai-service: ai1, ai3, ai4).
export function kesehatan() {
    const NAMA = ['ai1', 'ai2', 'ai3', 'ai4', 'router', 'llm'];

    return {
        dimuat: false,
        semuaOk: false,
        galat: '',
        daftar: NAMA.map((nama) => ({ nama, ok: false })),

        async cek() {
            try {
                const r = await fetch('/api/kesehatan', { headers: { Accept: 'application/json' } });
                const j = await r.json();
                const model = j.model ?? {};
                // router & ai2 = aturan di Laravel/DB (ikut hidup kalau layanan AI hidup);
                // llm belum dipakai (kartu adat dari RAG tanpa LLM).
                this.daftar = this.daftar.map((l) => {
                    if (l.nama === 'router' || l.nama === 'ai2') return { ...l, ok: !!j.ok };
                    if (l.nama === 'llm') return { ...l, ok: false };
                    return { ...l, ok: !!model[l.nama] };
                });
                this.semuaOk = !!j.ok;
                this.galat = j.galat || '';
            } catch (e) {
                this.galat = 'Layanan AI tidak bisa dihubungi (' + e.message + ').';
            } finally {
                this.dimuat = true;
            }
        },
    };
}
