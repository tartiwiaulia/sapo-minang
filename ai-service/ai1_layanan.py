"""AI 1 SapoMinang: kalimat bebas -> kode hubungan keluarga (atau tanya_balik / di_luar_topik / di_luar_daftar).

Pakai:
    from ai1_layanan import AI1
    ai1 = AI1("models/model_ai1_indobert-base-p1")   # folder model dari Drive (berisi ai1_config.json)
    ai1.tanya("suami etek aku panggil apa?")
    # -> {'hasil': 'ok', 'label': 'suami_saudara_pr_ibu', 'yakin': 0.97}
Keluaran lain:
    {'hasil': 'tanya_balik', 'pilihan': [...kode...], 'yakin': ..}   # ambigu: tampilkan pilihan (chip) ke user
    {'hasil': 'di_luar_topik' | 'di_luar_daftar', 'yakin': ..}        # tolak sopan / hubungan belum didukung
Kode hubungan diteruskan ke AI 2 (data sapaan: web/resources/js/data/hubungan.js).
"""
import json, os, re
import torch
from transformers import AutoTokenizer, AutoModelForSequenceClassification

KERABAT = ('ibu|ayah|mama|mamah|papa|bapak|abah|bunda|nyokap|bokap|amak|apak|abak|mandeh|ande|suami|istri|bini|laki|anak|'
           'kakak|adik|adiak|abang|uda|uni|om|tante|etek|mamak|pihak|keluarga|pasangan')


def rapikan(t):  # 'dariibu' -> 'dari ibu'
    return re.sub(r'\b(dari|dr)(?=(%s))' % KERABAT, r'\1 ', t.strip())


# Pilihan tanya balik dari kata ambigu (urutan penting: frasa panjang dulu)
AMBIGU = [(re.compile(r'\b(' + p + r')\b'), pil) for p, pil in [
    (r'suami (tante|bibi|bulik)', ['suami_saudara_pr_ibu', 'suami_saudara_pr_ayah']),
    (r'istri (om|oom|paman|paklik)', ['istri_saudara_lk_ibu', 'istri_saudara_lk_ayah']),
    (r'anak (om|oom|paman)', ['anak_saudara_lk_ibu', 'anak_saudara_lk_ayah']),
    (r'anak (tante|bibi)', ['anak_saudara_pr_ibu', 'anak_saudara_pr_ayah']),
    (r'pak (etek|tuo)', ['saudara_lk_ayah', 'suami_saudara_pr_ibu', 'suami_saudara_pr_ayah']),
    (r'o+m+|om2|paman|pakde|pakdhe|paklik|uncle', ['saudara_lk_ibu', 'saudara_lk_ayah', 'suami_saudara_pr_ibu', 'suami_saudara_pr_ayah']),
    (r'tante|tante2|tnte|bibi|bude|budhe|bulik|aunty', ['saudara_pr_ibu', 'saudara_pr_ayah', 'istri_saudara_lk_ibu', 'istri_saudara_lk_ayah']),
    (r'etek|mak tuo', ['saudara_pr_ibu', 'saudara_pr_ayah']),
    (r's[ae]pupu|spupu|cousin', ['anak_saudara_lk_ibu', 'anak_saudara_pr_ibu', 'anak_saudara_lk_ayah', 'anak_saudara_pr_ayah']),
    (r'ipar|ipa', ['suami_saudara_pr', 'istri_saudara_lk']),
    (r'mertua|mintuo', ['mertua_lk', 'mertua_pr']),
    (r'keponakan|ponakan|kamanakan', ['anak_saudara_pr', 'anak_saudara_lk']),
    (r'nenek|nenk|oma|anduang|uwo|niniak', ['nenek_ibu', 'nenek_ayah']),
    (r'kakek|kakel|opa|inyiak|gaek|angku', ['kakek_ibu', 'kakek_ayah']),
    (r'kakak|adik|adek|adiak|saudara|dunsanak', ['saudara_lk', 'saudara_pr']),
    (r'mak', ['ibu', 'saudara_lk_ibu']),
]]
KHUSUS = ('tanya_balik', 'di_luar_topik', 'di_luar_daftar')


class AI1:
    def __init__(self, folder, device=None):
        cfg = json.load(open(os.path.join(folder, 'ai1_config.json'), encoding='utf-8'))
        self.label, self.ambang, self.maks = cfg['label'], cfg.get('ambang', 0.3), cfg.get('maks_token', 64)
        self.tok = AutoTokenizer.from_pretrained(folder)
        self.model = AutoModelForSequenceClassification.from_pretrained(folder).eval()
        self.device = device or ('cuda' if torch.cuda.is_available() else 'cpu')
        self.model.to(self.device)

    def _pilihan(self, teks, cadangan):
        t = rapikan(teks).lower()
        for pola, pil in AMBIGU:
            if pola.search(t): return pil
        return cadangan

    def tanya(self, teks):
        teks = teks[:200]  # batas panjang pertanyaan
        enc = self.tok(rapikan(teks), return_tensors='pt', truncation=True, max_length=self.maks).to(self.device)
        with torch.no_grad():
            prob = torch.softmax(self.model(**enc).logits[0], -1).cpu().numpy()
        urut = prob.argsort()[::-1]; label, yakin = self.label[urut[0]], float(prob[urut[0]])
        if label in ('di_luar_topik', 'di_luar_daftar'):
            return {'hasil': label, 'yakin': round(yakin, 3)}
        if label == 'tanya_balik':
            calon = [self.label[i] for i in urut[:5] if self.label[i] not in KHUSUS][:3]
            return {'hasil': 'tanya_balik', 'pilihan': self._pilihan(teks, calon), 'yakin': round(yakin, 3)}
        if yakin < self.ambang:  # model ragu: 2-3 label teratas jadi pilihan
            calon = [self.label[i] for i in urut[:4] if self.label[i] not in KHUSUS][:3]
            return {'hasil': 'tanya_balik', 'pilihan': calon, 'yakin': round(yakin, 3)}
        return {'hasil': 'ok', 'label': label, 'yakin': round(yakin, 3)}
