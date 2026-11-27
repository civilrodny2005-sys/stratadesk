# StrataDesk — Aplikasyon Jesyon Dosye (PHP / MySQL)

**StrataDesk** se yon aplikasyon entènèt ki pèmèt itilizatè yo kreye, jere, ak byen òganize dosye pèsonèl yo ak yon entèfas modèn **Glassmorphism**. Aplikasyon an genyen yon sistèm sekirite konplè ak yon espas administrasyon pou jere manm yo.

---

## 🚀 Fonksyonalite prensipal yo

- **Sistèm Otantifikasyon Sekirize:**
  - Enskripsyon ak pwoteksyon kont imèl ki egziste deja.
  - Hashing modpas ak `password_hash()`.
  - Kontwòl sesyon ak rejenerasyon ID sesyon (`session_regenerate_id()`).
  - Verifikasyon kont ki sispann anvan koneksyon.

- **Jesyon Dosye (CRUD konplè):**
  - Ajoute nouvo dosye ak tit, kategori, estati (`draft`, `in_progress`, `completed`), ak deskripsyon.
  - Modifye ak efase dosye yo an sekirite (itilizatè a ka jere sèlman dosye pa l).
  - Rechèch pa mo kle (tit, kategori, deskripsyon) ak filtè pa estati via `GET`.

- **Espas Administrasyon (`admin_users.php`):**
  - Kontwòl wòl (`admin` ak `member`).
  - Posiblite pou yon admin sispann oswa reaktive kont yon manm.
  - Pwoteksyon pou yon admin pa ka sispann pwòp kont pa l.

- **Dizayn UI/UX:**
  - Entèfas Glassmorphic (vè flou ak imaj fon) pou paj enskripsyon ak koneksyon yo.
  - Layout aliyen ak responsive pou tablodbò a ak tablo done yo.

---

## 🛠️ Teknoloji ki itilize

- **Back-end:** PHP 8.x, MySQL (PDO ak Prepared Statements).
- **Front-end:** HTML5, CSS3 (Glassmorphism, Flexbox, CSS Grid).
- **Tooling:** Git Bash, WampServer.

---

## ⚙️ Kijan pou w enstale pwojè a an lokal

1. Cloner repository sa a:
   ```bash
   git clone [https://github.com/civilrodny2005-sys/stratadesk.git](https://github.com/civilrodny2005-sys/stratadesk.git)
   ```
