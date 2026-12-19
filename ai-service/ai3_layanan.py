"""AI 3 SapoMinang: pesan + posisi penerima -> gaya kato nan ampek, cocok/tidak, komentar, saran.

Pakai:
    from ai3_layanan import AI3
    ai3 = AI3("models/model_ai3_NusaBERT-base", "models/ai3_v3/tfidf_gabungan.joblib")
    ai3.nilai("oi, manga tu?", "lebih tua", "Mak")
    # -> {'gaya': 'mandata', 'gaya_pas': 'mandaki', 'cocok': False, 'komentar': [...], 'saran': 'Mak, sadang manga?', ...}
posisi: 'lebih tua' | 'lebih muda' | 'sebaya' | 'disegani'
"""
import json, os, sys
import joblib, torch
from transformers import AutoTokenizer, AutoModelForSequenceClassification
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from penulis_ulang import tulis_ulang


class AI3:
    def __init__(self, folder_model, path_tfidf, device=None):
        cfg = json.load(open(os.path.join(folder_model, 'ai3_config.json'), encoding='utf-8'))
        self.label, self.maks, self.pas = cfg['label'], cfg.get('maks_token', 128), cfg['pas']
        self.tok = AutoTokenizer.from_pretrained(folder_model)
        self.model = AutoModelForSequenceClassification.from_pretrained(folder_model).eval()
        self.device = device or ('cuda' if torch.cuda.is_available() else 'cpu')
        self.model.to(self.device)
        t = joblib.load(path_tfidf)
        self.vec, self.lr, self.bobot = t['vec'], t['lr'], t.get('bobot_model', 0.6)
        self.urut = [list(self.lr.classes_).index(l) for l in self.label]

    def peluang(self, kalimat):
        enc = self.tok(kalimat, return_tensors='pt', truncation=True, max_length=self.maks).to(self.device)
        with torch.no_grad():
            pm = torch.softmax(self.model(**enc).logits[0], -1).cpu().numpy()
        pt = self.lr.predict_proba(self.vec.transform([kalimat.lower()]))[0][self.urut]
        return self.bobot * pm + (1 - self.bobot) * pt

    def nilai(self, kalimat, posisi, sapaan=None):
        kalimat = kalimat[:600]
        pr = self.peluang(kalimat); gaya = self.label[int(pr.argmax())]; pas = self.pas[posisi]
        h = tulis_ulang(kalimat, posisi, sapaan, gaya)
        hasil = {'gaya': gaya, 'peluang': {l: round(float(v), 3) for l, v in zip(self.label, pr)}, 'gaya_pas': pas,
                 'cocok': gaya == pas and not h['temuan'], 'komentar': h['komentar'],
                 'temuan': [{'jenis': j, 'kata': k, 'alasan': a} for j, k, a in h['temuan']]}
        if not hasil['cocok']:
            hasil['saran'] = h['kalimat']
        return hasil
