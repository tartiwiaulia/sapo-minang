"""Penulis ulang saran AI 3: mengubah kalimat USER SENDIRI ke gaya yang pas untuk penerima,
dan menyusun komentar yang bervariasi. Tidak dilatih: ini aturan (dipakai juga sebagai pemeriksa hasil T5).

    from penulis_ulang import tulis_ulang
    tulis_ulang('oi, manga tu?', 'lebih tua', sapaan='Mak', gaya='mandata')
"""
import random, re

GAYA_PAS = {"lebih tua": "mandaki", "lebih muda": "manurun", "sebaya": "mandata", "disegani": "malereang"}
SAPAAN_BAWAAN = {"lebih tua": "Mak", "lebih muda": "Nak", "sebaya": "Wak", "disegani": "Uda"}
NAMA_POSISI = {"lebih tua": "orang yang lebih tua", "lebih muda": "yang lebih muda", "sebaya": "teman sebaya",
               "disegani": "orang yang disegani (mertua, ipar, sumando)"}

MINANG = re.compile(r"\b(ambo|awak|den|aden|ang|waang|indak|ndak|alah|baa|manga|bana|sajo|se|pai|nan|jo|dek|ko|tu|lai|bisuak|beko|pitih|urang|kok|yo|lah|dima|kama|bara|apo|pulo|mah|ha)\b", re.I)
PANGGIL_KASAR = r"(woi+|woy+|oi+|oy+|heh+|hei+|hey+|eh+|bro|bre|sis|cuy|coy|bos|gan|wak)"
KASAR = r"(anjirr*|anjay|anjrit|anjing|njir|bego|begok|goblok|goblog|tolol|bangsat|sialan|kampret|babi|setan|brengsek|kurang ajar|pantek|kapalo ang|bodoh|bongak|pandia|ongeh|cilako|sumpah)"
KETUS = r"(dong|sih|deh|buruan|cepetan|cepat|lah woi|a|ha|tuh|kek)"
DIRI_KASAR_MIN = r"(den|aden|awak den)"
DIRI_KASAR_ID = r"(gue|gw|gua|ane|aing)"
KAMU_MIN = r"(ang|waang|kau|wa ang|kau tu)"
KAMU_ID = r"(lu|lo|elu|elo|loe|lw|ente|kamu|kau|engkau)"
GANTI_KATA = [  # slang Indonesia -> lebih halus (hanya dipakai ke yang lebih tua / disegani)
    (r"\bkirimin\b", "kirimkan"), (r"\bbeliin\b", "belikan"), (r"\bambilin\b", "ambilkan"), (r"\bbawain\b", "bawakan"),
    (r"\bjemput(in)?\b", "jemput"), (r"\btransferin\b", "transferkan"), (r"\bkasih\b", "beri"), (r"\bngapain\b", "sedang apa"),
    (r"\bgak\b|\bga\b|\bnggak\b|\bngga\b|\bgk\b|\bkagak\b", "tidak"), (r"\budah\b|\budh\b", "sudah"), (r"\bmau\b", "ingin"),
    (r"\bbgt\b|\bbanget\b", "sekali"), (r"\bpengen\b|\bpingin\b", "ingin"), (r"\baja\b", "saja"), (r"\s+lah\b", ""),
    (r"\bcapek\b", "lelah"), (r"\bkesel\b", "kesal"), (r"\b(kesal|lelah|sedih|bingung|senang|takut|mahal|susah|berat) kali\b", r"\1 sekali"),
    (r"^\s*(kesal|lelah|sedih|bingung|takut) sekali aku\b", r"aku lagi \1 sekali"), (r"\bsumpah\b", ""), (r"\bduit\b", "uang"), (r"\bntar\b|\bnanti\b", "nanti"), (r"\bknp\b|\bkenapa\b", "kenapa"),
]
MINTA = re.compile(r"\b(kirim\w*|transfer\w*|beli\w*|ambil\w*|bawa\w*|jemput\w*|japuik|ambiak|bali|agiah\w*|kasih|bantu\w*|pinjam\w*|tolong|bayar\w*|antar\w*|antaan|mintak|minta)\b", re.I)
HALUS = re.compile(r"\b(tolong|mohon|maaf|kok buliah|buliah|boleh|permisi|kalau tidak keberatan|kok indak marapotkan|barangkali|mungkin)\b", re.I)


INDO = re.compile(r"\b(aku|saya|gue|gw|lu|kamu|tidak|nggak|gak|ga|mau|pengen|ingin|bisa|yang|sudah|udah|dong|aja|saja|banget|bgt|nanti|besok|kenapa|apa|kok|sih|deh|kirimin|capek|lagi|sama|ini|itu|juga)\b", re.I)
def bahasa(t):
    m, i = len(MINANG.findall(t)), len(INDO.findall(t))
    return "Minang" if m > i else "Indonesia"


def _rapikan(t):
    t = re.sub(r"\s+([,.?!])", r"\1", t)
    t = re.sub(r"([,.?!]){2,}", r"\1", t)
    t = re.sub(r",\s*,", ",", t)
    t = re.sub(r"^[,.\s]+", "", t)
    t = re.sub(r"\s{2,}", " ", t).strip()
    t = re.sub(r"\b(barangkali|maaf|tolong|mohon)( \1\b)+", r"\1", t, flags=re.I)
    return t[:1].upper() + t[1:] if t else t


def temukan(kal, posisi):
    """Daftar temuan: (jenis, kata, alasan)."""
    t = kal.lower(); hasil = []
    hormat = posisi in ("lebih tua", "disegani")
    m = re.match(r"^\s*" + PANGGIL_KASAR + r"\b", t)
    if m and hormat: hasil.append(("panggil", m.group(1), "panggilan akrab ke teman"))
    for k in re.findall(r"\b" + KASAR + r"(?:lah|nyo|kah|an|in|lo|deh)?\b", t): hasil.append(("kasar", k, "kata kasar"))
    if hormat:
        for k in re.findall(r"\b" + DIRI_KASAR_MIN + r"\b", t): hasil.append(("diri", k, "kata ganti diri untuk teman sebaya"))
        for k in re.findall(r"\b" + DIRI_KASAR_ID + r"\b", t): hasil.append(("diri", k, "kata ganti diri yang sangat santai"))
        for k in re.findall(r"\b" + KAMU_MIN + r"\b", t): hasil.append(("kamu", k, "kata 'kamu' yang kasar untuk orang tua"))
        for k in re.findall(r"\b(lu|lo|elu|elo|ente)\b", t): hasil.append(("kamu", k, "kata 'kamu' yang sangat santai"))
        for k in re.findall(r"\b(dong|sih|deh|buruan|cepetan|cepat)\b", t): hasil.append(("ketus", k, "terdengar memerintah atau ketus"))
        if MINTA.search(t) and not HALUS.search(t): hasil.append(("minta", "", "meminta tanpa kata halus"))
    if re.search(r"[A-Z]{4,}", kal) and sum(c.isupper() for c in kal) > 0.5 * sum(c.isalpha() for c in kal):
        hasil.append(("kapital", "", "huruf kapital semua terasa membentak"))
    if re.search(r"[!?]{2,}", kal): hasil.append(("tanda", "", "tanda seru/tanya berulang terasa membentak"))
    return hasil


def tulis_ulang(kal, posisi, sapaan=None, gaya=None, acak=None):
    """Tulis ulang kalimat user ke gaya yang pas. Isi dan maksud kalimat dipertahankan."""
    rnd = acak or random
    S = sapaan or SAPAAN_BAWAAN[posisi]
    pas = GAYA_PAS[posisi]; bhs = bahasa(kal)
    temuan = temukan(kal, posisi)
    t = " " + kal.strip() + " "
    t = re.sub(r"([!?]){2,}", r"\1", t)
    if sum(c.isupper() for c in t) > 0.5 * max(1, sum(c.isalpha() for c in t)): t = t.lower()
    t = re.sub(r"\b" + KASAR + r"(?:lah|nyo|kah|an|in|lo|deh)?\b", "", t, flags=re.I)
    ada_sapaan = re.search(r"\b" + re.escape(S) + r"\b", t, re.I)

    if pas in ("mandaki", "malereang"):
        t = re.sub(r"^\s*" + PANGGIL_KASAR + r"\b[\s,]*", " ", t, flags=re.I)
        t = re.sub(r"\b(dong|sih|deh|buruan|cepetan|cepat)\b", "", t, flags=re.I)
        t = re.sub(r"\s(a|ha|tuh)\s*([?.!])", r"\2", t)
        if bhs == "Minang":
            t = re.sub(r"\b(den|aden)\b", "ambo", t, flags=re.I)
            t = re.sub(r"\b(ang|waang|kau)\b", S, t, flags=re.I)
            t = re.sub(r"(\w)mu\b", r"\1 " + S, t)
            t = re.sub(r"\bmanga tu\?", "sadang manga?", t, flags=re.I)
        else:
            t = re.sub(r"\b(gue|gw|gua|ane|aing)\b", "aku", t, flags=re.I)
            t = re.sub(r"\b(lu|lo|elu|elo|loe|lw|ente|kau|engkau)\b", S, t, flags=re.I)
            t = re.sub(r"(\w)mu\b", r"\1 " + S, t)
            for p, g in GANTI_KATA: t = re.sub(p, g, t, flags=re.I)
        t = _rapikan(t)
        t = re.sub(r"^(" + re.escape(S) + r"|mak|ma|pak|pa|bu|yah|tek|da|ni|uda|uni|mintuo|dik|diak|adiak|nak|wak|sanak|bro|upiak|buyuang|jon|ndut|kak|bang|uwo|nek)\b[\s,]*", "", t, flags=re.I)
        t = t[:1].lower() + t[1:]
        minta = bool(MINTA.search(t)) and not HALUS.search(t)
        curhat = bool(re.search(r"\b(capek|lelah|sedih|sadiah|panek|kesel|kesal|kecewa|down|bingung|pusing|pusiang|stres|kecewa|takut|takuik|galau|berhenti|baranti|gagal|nangis|manangih)\b", t, re.I))
        if pas == "malereang" and bhs == "Minang":
            m_ = re.match(r"^(angkek|ambiak|japuik|bali|basuah|tutuik|bukak|antaan|baok|kirim|bayia|jago)\s+([^,.!?]+)", t, re.I)
            if m_: t = "barangkali " + m_.group(2).strip() + " paralu di" + m_.group(1).lower() + t[m_.end():]
        t = t.rstrip("!").rstrip()
        if pas == "mandaki":
            if minta:
                lunak = rnd.choice(["kok buliah, tolong", "kok indak marapotkan, tolong", "maaf mangganggu, tolong"] if bhs == "Minang"
                                   else ["maaf ganggu, boleh minta tolong", "kalau tidak repot, boleh minta tolong", "maaf ya, boleh minta tolong"])
                if bhs != "Minang":
                    t = re.sub(r"\bsekarang\b", "hari ini kalau bisa", t, flags=re.I)
                    inti, _, sisa = t.partition(", ")
                    sisa = sisa.strip().rstrip(".!?")
                    if sisa and not MINTA.search(sisa):
                        sisa = re.sub(r"^aku butuh$", "aku lagi butuh", sisa)
                        t = lunak + " " + inti.rstrip(".!?") + "? " + sisa[:1].upper() + sisa[1:] + "."
                    else:
                        t = lunak + " " + t.rstrip(".!?") + "?"
                else:
                    t = lunak + " " + t.rstrip(".!") + "."
            elif curhat:
                t = rnd.choice(["maaf yo, ambo nio bacarito saketek. ", "ambo nio curhat saketek, buliah? "] if bhs == "Minang"
                               else ["maaf ya, aku mau cerita sedikit. ", "boleh aku cerita sebentar? "]) + t[:1].upper() + t[1:]
            t = S + ", " + t
            if minta: t = t + (rnd.choice([" Tarimo kasih, " + S + ".", " Tarimo kasih banyak yo, " + S + "."]) if bhs == "Minang"
                               else rnd.choice([" Terima kasih, " + S + ".", " Makasih banyak ya, " + S + "."]))
            elif curhat: t = t.rstrip(".") + (rnd.choice([". Mohon doanyo yo, " + S + ".", ". Baa manuruik " + S + "?"]) if bhs == "Minang"
                                            else rnd.choice([". Mohon doanya ya, " + S + ".", ". Menurut " + S + " bagaimana?"]))
        else:  # malereang: maksud disampaikan tidak langsung
            pembuka = rnd.choice([f"{S}, mohon maaf sabalumnyo, ", f"{S}, kok indak marapotkan, ", f"Maaf {S}, barangkali "] if bhs == "Minang"
                                 else [f"{S}, mohon maaf sebelumnya, ", f"{S}, kalau tidak merepotkan, ", f"Maaf {S}, barangkali "])
            t = pembuka + t
            if minta: t = t.rstrip(".!") + (rnd.choice([", itu kok indak manyusahkan.", ", kok sampek sajo."]) if bhs == "Minang"
                                          else rnd.choice([", itu pun kalau tidak menyusahkan.", ", kalau sempat saja."]))
            elif not re.search(r"[.?!]$", t): t += "."
    elif pas == "manurun" and gaya in ("mandaki", "malereang") and not temuan:
        t = _rapikan(t)
    elif pas == "manurun":
        t = re.sub(r"\b(dong|buruan|cepetan)\b", "", t, flags=re.I)
        t = _rapikan(t)
        if not ada_sapaan and not re.match(r"^(nak|dik|diak|upiak|buyuang)\b", t, re.I): t = S + ", " + t[:1].lower() + t[1:]
        if not re.search(r"\b(yo|ya)\b", t, re.I) and not t.endswith("?"): t = t.rstrip(".!") + (" yo." if bhs == "Minang" else " ya.")
    else:  # mandata: ke teman cukup dibersihkan dari kata kasar
        t = _rapikan(t)
    t = _rapikan(t)
    if pas in ("mandaki", "malereang") and not re.search(r"[.?!)]$", t): t += "."
    t = re.sub(r"^(\w+(?: \w+)?, )([A-Z])(?=[a-z])", lambda m: m.group(1) + m.group(2).lower(), t)
    return {"kalimat": t, "gaya_pas": pas, "temuan": temuan, "bahasa": bhs,
            "komentar": komentar(gaya, posisi, temuan, S, rnd)}


# ---------- komentar: banyak variasi, dipilih sesuai temuan ----------
K_TEMUAN = {
    "panggil": ["Panggilan '{k}' biasanya dipakai ke teman. Ke {np}, lebih baik langsung sapa '{S}'.",
                "'{k}' itu sapaan akrab sesama kawan, ke {np} terdengar kurang hormat.",
                "Membuka pesan dengan '{k}' ke {np} bisa terasa seperti memanggil teman nongkrong.",
                "Coba ganti '{k}' dengan sapaan '{S}', jadi lebih sopan."],
    "kasar": ["Kata '{k}' sebaiknya dibuang, apalagi ke {np}.", "'{k}' termasuk kata kasar. Walau maksudnya bercanda, tetap kurang elok.",
              "Ada kata '{k}' yang bisa menyinggung perasaan."],
    "diri": ["'{k}' biasa dipakai ke kawan sebaya. Ke {np}, pakai 'ambo' (atau 'saya').",
             "Kata ganti '{k}' terasa terlalu akrab untuk {np}.", "Ganti '{k}' dengan 'ambo', terdengar lebih hormat."],
    "kamu": ["Menyebut {np} dengan '{k}' terdengar kasar. Pakai sapaannya saja, misalnya '{S}'.",
             "Di Minang, orang tua tidak dipanggil '{k}', tapi dengan sapaan seperti '{S}'.",
             "'{k}' ke {np} bisa terasa tidak menghargai."],
    "ketus": ["Kata '{k}' membuat kalimat terdengar menyuruh-nyuruh.", "'{k}' di akhir kalimat terasa ketus kalau ke {np}.",
              "Tanpa '{k}', pesanmu terdengar lebih lembut."],
    "minta": ["Kamu sedang meminta sesuatu, tapi belum ada kata 'tolong' atau 'kok buliah'.",
              "Permintaan ke {np} lebih enak didengar kalau diawali 'tolong' atau 'kok indak marapotkan'.",
              "Kalimatnya langsung menyuruh. Tambahkan kata halus supaya terdengar meminta, bukan memerintah."],
    "kapital": ["Huruf kapital semua terasa seperti berteriak.", "Tulisan kapital penuh bisa dibaca sebagai marah."],
    "tanda": ["Tanda seru/tanya berulang terasa membentak.", "Cukup satu tanda tanya, supaya tidak terkesan mendesak."],
}
K_UMUM = {
    ("mandata", "lebih tua"): ["Gayamu seperti ngobrol dengan kawan (mandata), padahal ke {np} sebaiknya mandaki: hormat dan halus.",
                               "Ke {np}, orang Minang memakai kato mandaki. Kalimatmu masih bergaya santai.",
                               "Isinya tidak salah, hanya caranya terlalu santai untuk {np}."],
    ("manurun", "lebih tua"): ["Kalimatmu terdengar seperti menasihati atau menyuruh yang lebih muda (manurun). Ke {np} posisinya terbalik.",
                               "Nadamu seperti orang tua ke anak, padahal penerimanya {np}."],
    ("malereang", "lebih tua"): ["Kalimatmu sudah halus (malereang). Ke {np} boleh lebih langsung tapi tetap hormat (mandaki).",
                                 "Sudah sopan, hanya agak berputar-putar. Ke {np} cukup mandaki."],
    ("mandaki", "lebih muda"): ["Sopan sekali. Ke yang lebih muda boleh lebih santai dan hangat (manurun).",
                                "Tidak salah, tapi terdengar kaku untuk adik atau anak."],
    ("mandata", "lebih muda"): ["Ke yang lebih muda boleh santai, tapi akan lebih hangat kalau ada nada membimbing (manurun).",
                                "Gayamu seperti ke teman. Ke adik atau anak bisa ditambah 'yo/ya' supaya lebih lembut."],
    ("malereang", "lebih muda"): ["Terlalu berputar-putar untuk yang lebih muda. Sampaikan saja langsung dengan lembut."],
    ("mandaki", "sebaya"): ["Sopan, tapi ke teman sebaya terdengar kaku. Tidak salah kok.", "Ke kawan sendiri boleh lebih santai (mandata)."],
    ("manurun", "sebaya"): ["Nadamu seperti menasihati, ke teman sebaya bisa terasa menggurui.",
                            "Hati-hati, ke kawan sebaya gaya menyuruh bisa terasa sok tua."],
    ("malereang", "sebaya"): ["Terlalu halus untuk teman sendiri, bisa disangka menyindir."],
    ("mandata", "disegani"): ["Ke {np}, gaya santai seperti ke kawan bisa dianggap kurang menghargai.",
                              "Ke mertua, ipar, atau sumando, orang Minang memakai kato malereang: halus dan tidak langsung."],
    ("mandaki", "disegani"): ["Sudah sopan. Ke {np} biasanya lebih halus lagi: maksud disampaikan tidak langsung (malereang).",
                              "Hormat, tapi terlalu langsung untuk {np}. Coba sampaikan dengan kiasan atau 'barangkali'."],
    ("manurun", "disegani"): ["Nadamu seperti menyuruh. Ke {np} ini bisa menyinggung.",
                              "Kalimat menyuruh ke {np} kurang elok. Lebih baik disampaikan tidak langsung."],
}
K_COCOK = ["Sudah pas! Gayanya cocok untuk {np}.", "Elok bana, caranya sudah sesuai.", "Sudah sopan dan sesuai dengan penerimanya.",
           "Pas. Nada seperti ini enak didengar {np}.", "Sudah tepat, tidak ada yang perlu diganti."]


def komentar(gaya, posisi, temuan, S, rnd=random):
    pas = GAYA_PAS[posisi]; np_ = NAMA_POSISI[posisi]
    f = lambda s, k="": s.format(k=k, np=np_, S=S)
    baris = []
    if gaya == pas and not temuan:
        return [f(rnd.choice(K_COCOK))]
    if gaya and gaya != pas and (gaya, posisi) in K_UMUM: baris.append(f(rnd.choice(K_UMUM[(gaya, posisi)])))
    sudah = set()
    for jenis, kata, _ in temuan:
        if (jenis, kata) in sudah: continue
        sudah.add((jenis, kata)); baris.append(f(rnd.choice(K_TEMUAN[jenis]), kata))
    return baris[:4]


if __name__ == "__main__":
    import sys
    sys.stdout.reconfigure(encoding="utf-8")
    contoh = [("oi, manga tu?", "lebih tua", "Mak", "mandata"), ("woi mak, kirimin duit dong", "lebih tua", "Mak", "mandata"),
              ("Pak, transfer duit sekarang, aku butuh.", "lebih tua", "Pak", "mandata"),
              ("den indak pulang malam ko, ang jan tunggu den", "lebih tua", "Amak", "mandata"),
              ("Ma aku capek bgt sumpah, kuliah ga jelas, pengen berhenti aja lah", "lebih tua", "Ma", "mandata"),
              ("Uda, angkek jamuran tu, ka ujan!", "disegani", "Uda", "manurun"),
              ("CEPETAN JEMPUT GUE DI TERMINAL!!", "lebih tua", "Pa", "mandata"),
              ("Bapak, saya mohon izin bertanya, apakah adik sudah makan?", "lebih muda", "Dik", "mandaki"),
              ("Nak, makan dulu yo, beko sakik paruik", "lebih muda", "Nak", "manurun")]
    for k, pos, s, g in contoh:
        h = tulis_ulang(k, pos, s, g, random.Random(1))
        print(f"{k}\n  -> {h['kalimat']}\n  komentar: {' | '.join(h['komentar'])}\n")
