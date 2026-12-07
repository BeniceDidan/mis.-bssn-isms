# BSSN ISMS — Project Context for Claude

## Read this first if you're a new Claude Code session

The user just moved from a Windows laptop to a MacBook (Apple Silicon,
M1) and cloned this repo there. **You are very likely starting this
conversation with zero memory of anything below** — a previous Claude
Code session (on the old Windows machine) built this entire project
collaboratively with the user over one very long session, and that
conversation history does not transfer across machines. This file is
the bridge: it's what that previous session would tell you if it could
talk to you directly.

Read this whole file before touching anything. Then set up the local
dev environment (see "First-time setup on a new machine" below) — the
user's stated goal for the move is to **keep developing the app
locally with Claude Code's help, same as before**, not just view it.
Do the installs yourself via the terminal; don't ask the user to run
commands unless something genuinely needs their manual action (like
creating accounts on third-party services).

The user is not a professional developer — they've been directing
this project's *what* and *why* in plain language, not writing code
themselves. Explain what you're doing in simple terms as you go, the
same way you would to someone who isn't going to read code, but keep
actually doing the technical work yourself.

## What this project is

**BSSN ISMS** — an Information Security Management System built for
Badan Siber dan Sandi Negara (BSSN), covering 8 integrated management
areas: SDM (HR), Pengetahuan (Knowledge), Aset (Assets), Keamanan
Informasi (Information Security), Risiko (Risk), Perubahan (Change),
Layanan (Service), and Data & Informasi. It replaces what used to be
8 separate Excel spreadsheets with one system where the modules
actually reference each other.

**Stack:** Laravel 11 (PHP 8.3), Livewire 3, PostgreSQL, Tailwind
CSS v4, Vite. No frontend framework beyond Livewire/Alpine — server-
rendered Blade + Livewire components throughout.

**Two directories exist historically** — on the old Windows machine
there was a `kominfo-isms` "prototype" dir and a `kominfo-isms-app`
"runnable" dir, kept in sync by copying files between them (an
artifact of how the project started, not a deliberate architecture).
**On this fresh clone, there's only one directory — this one.** Don't
recreate that two-directory split; it added confusion, not value.

## The integration model (why this project exists)

Two independent linking mechanisms hold the 8 modules together —
important to understand before touching any of the cross-module code:

1. **Kode Aset (Asset Code)** — Aset is the real hub. Risiko,
   Perubahan, Layanan, Keamanan Informasi, Data & Informasi, and
   Pengetahuan (its "Aset Pengetahuan" part) all carry a nullable
   `asset_id` FK back to `assets`. Layanan↔Aset is many-to-many (one
   service can span multiple assets) via a `service_assets` pivot;
   everything else is a plain nullable FK.
2. **Kode Personil (Personnel Code)** — a separate, cross-cutting
   `personnel_ref` string column that exists on ~10 tables (assets,
   risks, changes, data_informations, services, security_programs,
   hr_risks, knowledge_activities, knowledge_risks, knowledge_experts,
   knowledge_assets). It links *people*, not assets, and is generated
   automatically (`PSN-XXXXXX`) when left blank on save — see
   `app/Livewire/Concerns/GeneratesPersonnelRef.php`. **Linking is
   always exact-string-match, never fuzzy/guessed-by-name** — this was
   an explicit, repeated instruction from the user this whole build:
   never auto-match records by similar-looking names.
3. **SDM is deliberately standalone** — `hr_risks` has no `asset_id`
   at all. It only connects to other modules if someone manually sets
   the same `personnel_ref` on both records.
4. **Risk escalation automation** — when a Risk's `risk_level` becomes
   `tinggi` or `kritis`, `App\Services\RiskEscalationResponseService`
   (fired from `Risk::booted()`'s `saved` hook) auto-creates follow-up
   records in SecurityProgram, Change, DataInformation (and
   ServiceTicket if the linked asset has services), each tagged
   `dynamic_data->auto_generated_from_risk = risk_code` for dedup.
5. **Verification workflow** — only two roles exist, `admin` and
   `user` (see `app/Models/User.php`). Both can write; the only
   difference is `verification_status`. Non-admin saves start as
   `menunggu_verifikasi`. **Admins are scoped to exactly one of the 8
   modules each via `admin_module`** (added after this file's original
   writing — see migration `2026_08_03_000001_add_admin_module_to_users_table`
   and `App\Support\AdminModules`) — "gaada super admin yang menyetujui
   semua", so an admin save is only immediately `tervalidasi` when
   `User::canAutoVerify($moduleKey)` is true, i.e. `admin_module`
   matches the module being saved (`app/Models/User.php`). A save by an
   admin scoped to a *different* module still starts as
   `menunggu_verifikasi`, same as a plain user. **There is no standalone
   `/verifikasi` route** (despite what an earlier version of this file
   said) — the verification queue (`AdminVerificationQueue`) is a
   Livewire component embedded directly inside each of the 8 module
   index pages (see e.g. `resources/views/assets/index.blade.php`),
   scoped via `AdminModules::modelsFor($admin->admin_module)` so it only
   ever shows that admin's own module, never all 8 at once. Enforced server-side via
   `App\Livewire\Concerns\GuardsWriteAccess` (`ensureCanWrite()`), not
   just hidden UI — don't ever gate a save purely in the Blade view.

There's a `/panduan` (guide) page in the app itself with a fuller
plain-language walkthrough of this model — read it live if you want
the user-facing version of the above.

## Known gotchas (learned the hard way — don't re-discover these)

- **`wasChanged()` is never true inside `performInsert()`** — only
  populated on updates. Any `Model::booted()` hook that needs to react
  to both creates *and* updates must check
  `$model->wasRecentlyCreated || $model->wasChanged('field')`, not
  `wasChanged()` alone. This bit the risk-escalation trigger badly —
  it silently never fired on fresh Excel imports until this was fixed.
- **Never trust an echoed local PHP variable as proof a DB write
  succeeded** — always re-query with `->fresh()` or a separate query
  before believing a save worked.
- **Mermaid diagrams break on a literal `&` inside a quoted node
  label** (e.g. `"Data & Informasi"`) even when written as `&amp;` in
  the source — the browser HTML-decodes `&amp;` back to `&` before
  mermaid.js ever parses the text, so the escape doesn't help. Write
  `"Data dan Informasi"` instead, or restructure to avoid the
  ampersand entirely, in any Artifact you publish with a diagram.
- **Postgres self-managed on Windows was extremely fragile** — it
  crashed on nearly every turn of the old session, requiring manual
  `rm postmaster.pid` + relaunch every time, and the actual data
  directory (`~/pgdata`) was *not* the default install location,
  which caused real confusion more than once. **This should mostly be
  a non-issue on macOS** if Postgres is installed via Homebrew as a
  proper background service (`brew services start postgresql@16` or
  similar) instead of launched manually — prefer that approach here
  rather than replicating the manual-launch pattern from Windows.
- **A stray `npm run dev` process left running in the background will
  regenerate `public/hot`**, which breaks Vite asset loading (pages
  render completely unstyled) because Laravel's `@vite()` directive
  then tries to load from a dev server that isn't actually reachable.
  If styling ever looks broken, check for a stray node/vite process
  before anything else.
- **Laravel behind Railway's HTTPS-terminating proxy generated
  `http://` asset URLs on an `https://` page**, which browsers
  silently block as mixed content (page renders totally unstyled,
  no console error). Fixed via `$middleware->trustProxies(at: '*')`
  in `bootstrap/app.php` — already in place, don't remove it. This
  class of bug (proxy doesn't forward scheme info) is common to most
  PaaS hosts, not Railway-specific, so keep it if this ever moves
  hosts again.

## Deployment (already live, don't need to redo this)

- **GitHub:** `github.com/BeniceDidan/mis.-bssn-isms`, branch `main`.
- **Hosting:** Railway project `wonderful-upliftment`, two services —
  `mis.-bssn-isms` (the app, deployed via the `Dockerfile` in this
  repo) and `Postgres` (managed database, separate from whatever
  local Postgres you set up here).
- **Live URL:** `https://mis-bssn-isms-production.up.railway.app` —
  login `admin`/`admin123` (admin_module: `aset`) or `user`/`user123`
  for the basic pair. There are also 7 more per-module admin logins
  seeded (`admin.sdm`, `admin.pengetahuan`, `admin.keamanan`,
  `admin.risiko`, `admin.perubahan`, `admin.layanan`, `admin.data` —
  same `admin123` password), one per `admin_module` scope, so testing
  the verification queue for a module other than Aset needs the
  matching per-module login, not the plain `admin` one.
- **To ship a change:** commit, then `git push`. Railway auto-builds
  and redeploys from the Dockerfile on every push to `main` — no
  manual deploy step. **Always ask the user before pushing** — it's a
  visible, shared-state action per standing operating rules, not
  something to do silently even mid-task.
- The Railway Postgres database already has the same demo dataset as
  local (26 assets etc.) — copied over via `pg_dump`/`psql` once.
  Local edits to data don't sync to Railway automatically; only code
  changes do (via git push). If the user wants local data changes
  reflected on the live site too, that's a manual data copy, same as
  code needs a manual push.

## First-time setup on a new machine (do this now if the repo is freshly cloned and nothing runs yet)

Written for macOS with Homebrew, since that's the target machine.
Adjust if it turns out to be something else.

1. **Homebrew** — check with `brew --version`; install from
   brew.sh if missing.
2. **PHP 8.3 + extensions:** `brew install php@8.3` — this app needs
   `pdo_pgsql`, `gd`, `mbstring`, `zip`, `bcmath` (the `gd` extension
   specifically trips people up — `maatwebsite/excel` needs it for
   Excel import/export; Homebrew's default PHP build usually includes
   it, but verify with `php -m | grep gd`).
3. **Composer:** `brew install composer`.
4. **Node.js:** `brew install node` (need a reasonably current LTS —
   check `package.json` engines field if one exists, otherwise latest
   LTS is fine).
5. **PostgreSQL:** `brew install postgresql@16` (or whatever's
   current), then `brew services start postgresql@16` — let Homebrew
   manage it as a background service rather than launching manually;
   this avoids the exact fragility that plagued the Windows setup.
6. **Clone (if not already done):**
   `git clone https://github.com/BeniceDidan/mis.-bssn-isms.git`
7. **Install deps:** `composer install` and `npm install` in the
   project root.
8. **Database:** create a local Postgres database and user, e.g.
   `createdb kominfo_isms`.
9. **Environment:** `cp .env.example .env`, then fill in `DB_*` to
   point at the local database from step 8, then
   `php artisan key:generate`.
10. **Schema:** `php artisan migrate`.
11. **Demo data (optional but recommended):** ask the user whether
    they want a copy of the real demo dataset from Railway's
    production database, or want to start empty and re-import from
    the original Excel files (there are `php artisan import:*`
    commands in `app/Console/Commands/` for that — check
    `app/Imports/` for what each one expects). Pulling from Railway is
    the faster path: `pg_dump` from the Railway public connection
    (get the connection string via `railway variable list --service
    Postgres --kv` if the Railway CLI is set up) into the fresh local
    database.
12. **Build assets:** `npm run build` (or `npm run dev` for local
    development with hot reload — just remember to stop it cleanly
    when done, per the stray-process gotcha above).
13. **Run it:** `php artisan serve`, confirm `http://localhost:8000`
    loads and login works.
14. **Verify nothing is different from before:** log in as both
    `admin` and `user`, open a couple of modules, confirm dark mode
    toggle works, confirm the global search returns results. The goal
    is this feels identical to how the app worked on the old Windows
    machine — if anything looks or behaves differently, that's a bug
    to fix, not an acceptable platform difference.

## Working style notes (from the user, this whole build)

- The user directs *what* and *why* in plain conversational Indonesian
  and expects the assistant to figure out *how* — they are not going
  to read code or debug it themselves.
- When something breaks in a way that's happened before (Postgres
  down, stray process, etc.), just fix it the established way without
  re-explaining the whole diagnosis every time — but do mention
  briefly what was wrong and that it's fixed.
- Prefers being asked before risky/visible actions (git push, hosting
  account creation, anything touching a shared/external system) but
  wants everything *else* handled proactively without checking in at
  every step.
- Appreciates concrete, verified proof of a fix (a live screenshot, a
  measured pixel offset, an actual query result) over a claim that
  something is fixed.


## Setup aktual di PC Windows (benic) — 2026-09-08

Bagian "First-time setup on a new machine" di atas ditulis untuk macOS +
Homebrew. Pindahnya ternyata tidak ke MacBook: proyek ini sekarang berjalan di
PC Windows (pengguna `benic`, ASRock B760M / i5-13400F). Yang di bawah ini
adalah keadaan sebenarnya di mesin itu — ikuti ini, bukan langkah Homebrew.

**Tidak ada hak admin di mesin ini.** Semua dipasang portabel di folder
pengguna, pola yang sama dengan Node dan Postgres yang sudah ada di sana.

| Perkakas | Jalur |
|---|---|
| PHP 8.4.25 (NTS x64) | `C:\Users\benic\AppData\Local\Programs\php-8.4` |
| Composer 2.10.3 | `C:\Users\benic\AppData\Local\Programs\composer\composer.phar` |
| Node 22.14.0 | `C:\Users\benic\AppData\Local\Programs\nodejs-22.14.0` |
| PostgreSQL 16 | `C:\Users\benic\AppData\Local\Programs\pgsql-16`, data di `AppData\Local\pgsql-16-data` |
| Proyek | `C:\Users\benic\mis-bssn-isms` |

Ekstensi PHP yang diaktifkan di `php.ini`: `pdo_pgsql`, `pgsql`, `mbstring`,
`openssl`, `fileinfo`, `zip`, `curl`, `gd`, `intl`. `extension_dir` disetel ke
jalur mutlak — tanpa itu PHP mencari `ext/` di folder kerja saat ini.

**JANGAN percaya `DB_CONNECTION=sqlite` di `.env.example`.** Itu bawaan Laravel
yang tidak pernah diedit, dan aplikasinya TIDAK jalan di SQLite: migrasi
`2026_07_14_000002_create_assets_table` membuat
`CREATE INDEX ... USING GIN (dynamic_data)`, dan `USING GIN` khas PostgreSQL —
SQLite gagal dengan `near "USING": syntax error`. Bagian "Stack" di atas benar;
berkas contohnya yang menyesatkan.

Database lokalnya `bssn_isms`, satu cluster dengan `bakoel`, `bioverse`, dan
`englishify` di port 5432. Cluster itu **dipakai bersama proyek lain** — jangan
matikan atau reset servernya demi proyek ini saja.

Postgres di sini bukan layanan Windows; dinyalakan lewat pintasan di folder
Startup yang memanggil `C:\Users\benic\bioverse bajol\start-bioverse-pg.cmd`.
Skrip itu sudah menangani `postmaster.pid` basi — masalah yang disebut di
catatan gotcha di atas, dan di mesin ini terulang pada 19 Agustus dan
8 September.

Menjalankan aplikasinya: klik dua kali `start-dev-benic.cmd` di akar proyek.
`start-dev.bat` yang asli dibiarkan apa adanya sebagai catatan sejarah —
jalurnya menunjuk ke `C:\Users\user\...` dan PostgreSQL port 5433, keduanya
tidak ada di mesin ini.

**Akun login dibuat ulang secara lokal.** `DatabaseSeeder` di repo ini hanya
berisi factory bawaan Laravel; sembilan akun yang disebut di bagian Deployment
tidak ada di dalamnya, hanya ada di database Railway. Yang lokal dibuat manual
dengan kata sandi yang sama seperti yang didokumentasikan.

**Railway sudah mati** (per 10 November 2026 URL-nya membalas "Application
not found"), jadi dataset 26 aset di sana tidak bisa diambil lagi. Sebagai
gantinya ada data demo fiktif:

```
php artisan migrate --force
php artisan db:seed --class=DemoDataSeeder --force
php artisan pengetahuan:indeks
php artisan storage:link
```

`.env` di PC ini berisi `APP_ENV=production`, jadi perintah artisan yang
mengubah database butuh `--force`. `APP_URL` menunjuk ke alamat Tailscale
(https) sehingga URL yang dibuat Laravel ikut https; untuk mencoba di
localhost, jalankan server dengan `APP_URL=http://localhost:8001` di
lingkungan prosesnya (lihat `D:\kominfo\.claude\launch.json`, config
`bssn-isms`).

Tes otomatis memakai database `kominfo_isms_test` di cluster yang sama;
host/user/kata sandi diambil dari `.env` (tidak lagi ditulis di
`phpunit.xml`). Jalankan `php artisan test`.

## Fitur AI (cabang `fitur-ai`, dibangun 10 November 2026)

Permintaan mentor Kominfo: (1) AI Assessor bukti dukung, (2) Manajemen
Pengetahuan jadi pencarian semantik + RAG + tag otomatis, (3) triase tiket
Helpdesk. Ketiganya:

- jalan **lokal lewat Ollama** (`config/ai.php`: `llama3.2` untuk teks,
  `bge-m3` untuk embedding) — tidak ada data yang dikirim ke layanan awan;
- punya **jalur cadangan tanpa AI** (mesin aturan / pencarian kata kunci
  Postgres berbahasa Indonesia), sehingga aplikasi tidak pernah macet karena
  model mati; tes otomatis selalu memakai jalur ini (`AI_PROVIDER=none`);
- menandai keluaran sebagai draf dan mencatat setiap keluaran di tabel
  `ai_logs` (mesin apa yang dipakai, masukan, keluaran, durasi).

| Fitur | Di mana | Kode inti | Data yang bisa diedit |
|---|---|---|---|
| Evaluasi Bukti Dukung | menu samping "Evaluasi Bukti Dukung" (`/bukti-dukung`) | `App\Services\Ai\EvidenceAssessor`, `PdfReader` | `config/bukti_dukung.php` (rubrik, **DRAF**) |
| Tanya Dokumen + tag | Manajemen Pengetahuan → tab "Tanya Dokumen" | `KnowledgeIndexer`, `KnowledgeSearch`, job `IndexKnowledgeDocument`, perintah `pengetahuan:indeks` | kosakata tag di `KnowledgeIndexer::VOCABULARY` |
| Triase Helpdesk | Manajemen Layanan → tab "Tiket Helpdesk"; tombol "Analisis AI" di form tiket | `TicketTriage` | `config/helpdesk.php` (kategori, matriks prioritas, target waktu — DRAF) |
| Asisten (chatbot) | tombol "Asisten" di pojok kanan bawah semua halaman | `AppAssistant`, `App\Support\AppHelp`, `App\Livewire\Assistant` | teks panduan di `AppHelp` (label tombol disalin persis) |

Aturan yang sengaja dipegang:

- **Skor/level bukti dukung dan prioritas tiket hanya dari mesin aturan.**
  LLM hanya memberi catatan, memilih kategori bila kata kunci lemah (dampak &
  urgensi lalu dihitung ulang dari aturan kategori itu), dan menulis kalimat
  pembuka draf balasan. LLM tidak lagi boleh menaikkan dampak/urgensi: pada uji
  13 November 2026 permintaan API dan permintaan data biasa naik ke P2 tanpa
  alasan yang masuk akal. Alasannya: hasil harus bisa dijelaskan dan diaudit.
- Kata kunci triase (`TicketTriage::contains`) boleh diselingi sampai dua kata
  ("akun saya terkunci" cocok dengan "akun terkunci").
- Tanya Dokumen hanya memakai potongan yang skornya paling banyak 0,08 di bawah
  potongan terbaik (`KnowledgeSearch::RELEVANCE_MARGIN`), bukan lagi maksimal
  2 potongan per dokumen; nomor halaman tidak dikirim ke model, dan kebiasaan
  format model kecil dirapikan di `KnowledgeSearch::tidy()`.
- **Kapasitas Tanya Dokumen.** Vektor disimpan sebagai jsonb (pgvector tidak
  terpasang di Postgres portabel PC ini); memindai semua potongan butuh
  ±0,25 ms per potongan (uji 17 Nov 2026: 25.000 potongan ≈ 6 detik). Di atas
  `ai.full_scan_limit` (3.000 potongan) pencarian jadi dua tahap: dokumen
  kandidat dipilih dari `knowledge_assets.doc_embedding` (rata-rata vektor
  potongan, diisi `KnowledgeIndexer`) + kata kunci, baru potongannya diperiksa.
  Untuk server produksi Linux, pgvector + indeks HNSW tetap pilihan terbaik.
- Banyak PDF sekaligus: `php artisan pengetahuan:impor <folder> [--kategori=]
  [--unit=] [--akses=Internal]` (subfolder ikut, berkas yang nama aslinya sudah
  ada dilewati).
- Bukti dukung disimpan di disk privat (`storage/app/private/bukti-dukung`),
  dibuka lewat route ber-login `evidence.file`. Keputusan asesor hanya oleh
  admin modul yang bersangkutan (`canAutoVerify`).
- Cap basah tidak terbaca dari teks PDF; yang dideteksi: tanda tangan digital
  tertanam (`/Sig` + `/ByteRange`), blok NIP, keterangan TTE, dan gambar di
  halaman terakhir.
- Riset dasar (PermenPANRB 8/2026 menggantikan 59/2020, pemetaan modul ke
  indikator, matriks prioritas) ada di `docs/riset/` dan **belum ditinjau
  pengguna** — jangan anggap rubrik itu final.
- `docs/riset/04-rujukan-per-modul.md` memetakan setiap aturan aplikasi ke
  peraturan (Perpres 95/2018 Pasal 46–54, PermenPANRB 5/2020, BSSN 4/2021,
  Permen PPN 16/2020, **Permenkomdigi 12/2026** pedoman aset TIK & layanan,
  BRIN 2/2024) dan mencatat yang perlu disesuaikan — terutama prioritas
  helpdesk (pedoman resmi: Pk/Pe/Pn dari klasifikasi layanan × Mayor/Minor,
  bukan P1–P4) dan register risiko (16 kategori, area dampak, selera risiko).
  Belum ada kode yang diubah berdasarkan temuan itu; tunggu keputusan pengguna.
- Panduan AI: pop-out `<x-ai-guide feature="bukti|tanya|triase">` (isi di
  `App\Support\AiGuide`). Tombol "Mulai tutorial" di dalamnya menjalankan
  tutorial interaktif `resources/js/ai-tour.js` (driver.js, terpisah dari tur
  modul `tour.js`): menekan tombol aslinya, mengisi contoh bila isian kosong
  (PDF contoh dari route `evidence.sample`), dan menunggu permintaan Livewire
  selesai sebelum menjelaskan hasil AI. Elemen yang disorot ditandai
  `data-tour="..."`; kalau mengubah tampilan tiga fitur AI, pertahankan
  atribut itu (dijaga `test_ai_pages_carry_the_tutorial_markers`).
- **Asal skor bukti dukung** tampil di panel detail (permintaan Kominfo 18 Nov
  2026, "skor 86 itu dari mana?"): `EvidenceDocument::scoreBreakdown()` →
  "6 dari 7 unsur", bagian "Asal nilai" menulis rumusnya, kriteria
  tiap level, kata yang ditemukan + halamannya, dan kata kunci yang tidak
  ditemukan (`keywordsFor()`). Skor = unsur Level 1 s.d. level klaim yang
  ditemukan ÷ semua unsur Level 1 s.d. level klaim × 100.
- **Angka utama bukti dukung = Nilai Level 1–5** (19 Nov 2026, pilihan 1 di
  `docs/riset/05-dasar-angka-penilaian.md`): persen kelengkapan tidak punya
  dasar resmi; PermenPANRB 8/2026 menilai tiap indikator dengan tingkat
  kematangan 1–5. Kartu/kolom: Klaim · Nilai (`valueLabel()` + nama level
  `levelName()`) · Unsur (`unsurLabel()` → "6 dari 7"). PDF hasil
  scan/tidak terbaca → "—" (`pdfUnreadable()`). Kolom `score` di basis data
  tetap dihitung dan dicatat di ai_logs, tetapi tidak ditampilkan.
- **Panel hasil bukti dukung** (19 Nov 2026, keluhan "teks AI slop"): kartu
  Klaim/Nilai/Unsur, chip "Belum ada" dan "Keabsahan", gelembung
  "Ringkasan AI", rincian per level dalam kartu berlabel Lengkap/Kurang N.
  Dari catatan LLM hanya ringkasan satu kalimat + kekurangan yang belum
  disebut aturan yang tampil (`EvidenceDocument::aiHighlights()`); bagian
  "Catatan" tidak lagi diminta dari LLM karena hanya mengulang hasil aturan.
- **Titik integrasi AI ke modul lain.** `TicketTriage::related()` menampilkan
  aset layanan (Manajemen Aset), risiko terbuka pada aset itu (Manajemen
  Risiko), dan SOP terdekat (Manajemen Pengetahuan, lewat
  `KnowledgeSearch::retrieve`, ambang `SOP_MIN_SCORE` 0,45) di form tiket
  ("Terkait di modul lain"); risiko teratas mengisi "Risiko TIK Terkait" bila
  kosong. Pop-out "Titik Integrasi" tiap modul memuat alur AI dari
  `IntegrationMap::AI_FLOWS` + `SHARED_AI_FLOWS`.
- **Asisten** (`AppAssistant`). Bahan jawaban dikumpulkan kode dari panduan
  aplikasi (`AppHelp`, ditambah otomatis dari `AiGuide` dan `IntegrationMap`),
  data 11 jenis catatan modul, riwayat (`activity_logs`), admin modul, berkas
  (PDF pengetahuan + bukti dukung), dan potongan isi dokumen. Pertanyaan
  dinormalkan dulu (`normalize()`: bahasa santai "brp/yg/blm kelar" dan
  bahasa Inggris dasar → baku). Saringan yang dikenali: level, prioritas
  P1–P4, terbuka, status per modul (nilai diambil dari basis data),
  keputusan bukti dukung, verifikasi, waktu ("minggu ini", "bulan November",
  WIB), dan relasi (risiko pada aset X, layanan yang bergantung pada aset X,
  tiket untuk layanan X, aset yang menopang layanan X; jangkar harus cocok
  ≥60% kata). Aturan yang dipegang, semuanya dari uji 29 pertanyaan
  18 Nov 2026 dengan llama3.2 (sebelum perbaikan: separuh salah/mengarang):
  - data, hitungan, relasi, riwayat, dan admin dijawab langsung dari basis
    data dengan kalimat templat (model sempat mengarang kode risiko dan nama
    layanan);
  - pertanyaan cara pakai dijawab dengan teks panduan apa adanya (model
    sempat memparafrasekan rumus skor jadi salah);
  - permintaan berkas dijawab daftar berkas, tanpa LLM;
  - LLM hanya untuk isi dokumen: diberi potongan teratas saja (selisih
    ≤0,04), jawabannya dibuang bila menyebut kode/angka yang tidak ada di
    bahan (`invents()`), dicoba sekali lagi bila menyerah padahal potongannya
    sangat cocok (≥0,6), dan selalu disertai kutipan kalimat asli dokumen
    (`quote()`, dipilih dengan bge-m3) — model sempat membaca SOP backup
    "penuh harian + inkremental tiap 4 jam" sebagai "2 kali sehari";
  - pertanyaan tanpa bahan sama sekali (mis. cuaca) ditolak tanpa LLM.
  Uji ulang 29 pertanyaan: semua benar. Batasan: model 3B masih bisa salah
  baca dokumen, makanya kutipan wajib tampil. Vektor panduan disimpan di
  cache (`ai.apphelp.vectors.*`). Percakapan disimpan di sesi (20 pesan),
  dibatasi 20 pertanyaan/menit/pengguna, tercatat di `ai_logs` (fitur
  `asisten`). Tombol disembunyikan lewat CSS `body:has(...)` selama modal
  terbuka. Bila mengubah label tombol atau alur, perbarui `AppHelp` juga.
  Tampilan (permintaan pengguna 18 Nov 2026, kurangi "AI slop"): tanpa label
  mesin, tanpa "periksa kembali", tanpa kalimat pembuka; jawaban teks polos,
  kutipan dokumen sebagai blok bergaris tepi (`quote` dikembalikan terpisah),
  tautan dalam satu daftar ringkas (4 teratas + "N lainnya"), kalimat baku
  singkat `AppAssistant::NOT_FOUND` / `OUT_OF_SCOPE`. Mesin tetap tercatat di
  `ai_logs`.
  Satu-satunya penanda AI: "Dirangkum AI dari dokumen/panduan" (kunci `ai` di
  hasil), hanya pada jawaban yang disusun LLM; jawaban dari basis data dan
  teks panduan apa adanya tidak diberi label.
- **Asisten: titik integrasi** (`Concerns\AnswersConnections`, tanpa LLM;
  uji 18 Nov 2026 llama3.2 menjawab "SDM terhubung ke Asisten").
  - "File yang barusan saya unggah nyambung ke mana?" → unggahan terakhir
    milik penanya: bukti dukung (`uploaded_by`), PDF pengetahuan (jejak
    `activity_logs` dengan `document_path`), atau impor Excel (`import_logs`,
    dicatat trait `Livewire\Concerns\RecordsImports` di 7 importer; data yang
    masuk = log aktivitas pengguna itu antara `started_at`..`finished_at`).
    Jawaban menyebut yang sudah tersambung **dan** yang belum (aset kosong,
    isi PDF belum terbaca, Kode Personil kosong). "Kalau saya unggah …" =
    skenario, bukan unggahan sendiri.
  - Data tertentu (kode atau nama aset/layanan ≥60% cocok): daftar catatan
    tertaut, termasuk tindak lanjut otomatis risiko
    (`dynamic_data->auto_generated_from_risk`) dan Kode Personil yang sama.
  - Modul: alur dari `IntegrationMap` apa adanya (sama dengan pop-out),
    disaring untuk skenario (kritis/tinggi → alur otomatis; arsip →
    peringatan; impor; unggah PDF). Ubah `IntegrationMap`, jawaban ikut.
- **Asisten: riset rujukan** (`Concerns\AnswersFromResearch` +
  `App\Support\ResearchLibrary`). Membaca `docs/riset/README.md` dan
  `NN-*.md` (bukan `referensi-simantik.md`): tabel sumber berkode jadi daftar
  rujukan (judul, status, tautan), baris tabel/butir/paragraf jadi potongan
  yang dicari dengan bge-m3 (vektor di cache `ai.riset.vectors.*`). Kode
  sumber diganti nama pendek per berkas ("P2" → "PermenPANRB 5/2020"; "P1–P4"
  prioritas tiket tidak ikut diganti). Jawaban diambil apa adanya, tanpa
  LLM (uji: model menjawab "dasar aturan manajemen risiko" dengan karangan).
  Jenis jawaban: daftar semua sumber; rujukan per modul/topik + ringkasan
  status audit; status peraturan ("Perpres 95/2018 masih berlaku?");
  potongan paling cocok untuk "kenapa …". Selama judul berkas memuat "DRAF"
  jawaban diberi label kecil "Riset draf, belum ditinjau" (kunci `draft`);
  ganti judulnya jadi "… — DITINJAU" setelah ditinjau. Tautan sumber
  (`kind` `web`) dibuka di tab baru. Rujukan hanya muncul bila ditanya di
  Asisten, tidak ditempel di halaman lain.
- Pencarian Tiket Helpdesk kini mengenali nomor tiket tampilan `TKT-000123`
  (id), dipakai tautan Asisten.
- **Asisten: percakapan dan penunjuk jalan** (`Concerns\GuidesConversation`,
  `App\Support\AppFaq`, `resources/js/point.js`; masukan 26 Nov 2026). Tanpa
  LLM: sapaan/terima kasih/"kamu bisa apa"; "semuanya" / "iya kasih ke aku"
  mengulang pokok bahasan terakhir dengan semua hasil (`topic` disimpan
  komponen sebagai riwayat, 4 tanya-jawab terakhir); "bawa saya ke …"
  mengembalikan `go` (panel pindah halaman setelah 0,9 detik); "cara menambah
  X", "lapor gangguan", "dokumen di Manajemen X" (PDF pengetahuan lewat aset
  modul itu + bukti dukung modul itu); penjelasan baku `AppFaq::ENTRIES` (alur,
  SPBE, modul, urutan isi, AI, keamanan, P1–P4, level 1–5, arsip, dll.) dan
  `AppFaq::MODULES` (teks sama dengan slide presentasi). Jawaban boleh membawa
  `actions` (tombol); `?tunjuk=<data-tour>` di alamat tujuan menyorot tombol
  itu sekali (daftar yang dikenal di `point.js`). `invents()` juga menolak
  nama tombol dalam tanda kutip yang tidak ada di bahan.
- **Tampilan modul** (26 Nov 2026): `<x-module-flow>` di bawah judul tiap
  modul menampilkan titik integrasi dari `IntegrationMap` (datang dari →
  modul → dikirim ke, petir = otomatis, kotak bisa diklik). Aktivitas terbaru
  hanya 3 baris + "N lainnya". Pesan validasi berbahasa Indonesia
  (`lang/id/validation.php`, `APP_LOCALE=id`).

**Dua Ollama di PC ini.** Port 11434 dilayani Ollama di **WSL** (`llama3.2`
dan `bge-m3`, yang terakhir terpasang 10 Nov). Ollama Windows
(`AppData\Local\Programs\Ollama`, model di `~\.ollama\models`: bge-m3,
qwen2.5, qwen3.5, gemma2, sahabatai-9b, nomic-embed-text) tidak bisa
memakai port yang sama.

**Sejak 29 Nov 2026 percakapan memakai `sahabatai-9b`** (9,2B Q4_K_M, dilatih
bahasa Indonesia) di Ollama Windows **port 11435** (kartu grafis RTX 4070),
`.env`: `AI_OLLAMA_URL=http://127.0.0.1:11435`, `AI_CHAT_MODEL=sahabatai-9b`,
`AI_EMBED_URL=http://127.0.0.1:11434` (bge-m3 tetap di WSL supaya vektor
dokumen yang tersimpan tetap cocok). Peluncur `D:\kominfo\demo-ai\Nyalakan
Demo AI.cmd` menyalakan Ollama Windows (`OLLAMA_HOST=127.0.0.1:11435`,
`OLLAMA_KEEP_ALIVE=24h`) dan memanaskan modelnya. Uji 4 model pada tugas
aplikasi: sahabatai-9b ±1 dtk/jawaban dan paling lengkap; gemma2:9b sama
cepat tapi melewatkan butir; Gemma-SEA-LION-v3-9B F16 (18,5 GB) tidak muat
di 12 GB VRAM → 12–25 dtk; qwen3.5:4b (berpikir) 25–54 dtk. `phpunit.xml`
mengunci `AI_CHAT_MODEL`/URL supaya tes tidak ikut `.env`.

**Asisten bertindak** (`Concerns\GuidesConversation::actionAnswer`,
`incidentAnswer`, `guessIntent`; `resources/js/point.js::prefillFromUrl`):
"catat/tambahkan/buatkan/laporkan …" menyiapkan formulir yang sudah terisi
lewat `?create=…&isi[kolom]=nilai` (judul dirapikan LLM, aset/layanan
dicocokkan dari nama, pemilik dari "untuk Bidang …"); tiket memakai
`?create=tiket` di halaman Layanan. Kejadian tanpa panduan ("ruang server
bocor, harus ngapain?") ditawari tombol "Laporkan sebagai tiket" / "Catat
sebagai risiko". Pertanyaan yang tidak tertangkap aturan ditebak maksudnya
oleh LLM (JSON dengan contoh), lalu dijawab jalur kode yang sudah ada. Tidak
ada yang tersimpan sebelum pengguna klik Simpan.

`actionAnswer` berjalan **sebelum** jawaban FAQ/dasar hukum. Dengan AI menyala,
LLM bisa memberi judul untuk pertanyaan biasa ("Manajemen Risiko buat apa?"
sempat membuka formulir Risiko, temuan rekaman video Des 2026). Karena itu
pertanyaan fungsi/arti/dasar hukum/kenapa (`buat apa`, `fungsi`, `arti`,
`dasar hukum`, `kenapa`, …) dikembalikan `null` di sana dan dijawab penjelasan
baku. Uji: `AssistantPlainAnswersTest::test_purpose_questions_do_not_open_a_form_when_ai_is_on`
(memalsukan Ollama dengan `Http::fake`). Setiap aturan baru di `actionAnswer`
perlu diuji juga dengan AI menyala, bukan hanya `AI_PROVIDER=none`.

## Gaya tampilan (diubah 10 November 2026 atas permintaan pengguna)

Pengguna meminta gaya **situs pemerintahan profesional berwarna biru tua**:
satu warna dominan, tidak transparan, tanpa hiasan "AI slop". Tata letak
tidak diubah. Aturannya:

- **Satu warna aksen** `brand-*` (biru tua, didefinisikan di `@theme` pada
  `resources/css/app.css`). Warna per modul (amber, teal, emerald, ungu,
  rose, dst.) sudah dihapus — jangan dikembalikan. Merah hanya untuk galat,
  tombol hapus, dan level Kritis.
- **Tanpa transparansi/kaca:** `.glass-panel` sekarang putih solid bergaris
  tipis (nama kelas dipertahankan). Jangan pakai `bg-white/NN`,
  `backdrop-blur`, gradien (`bg-gradient-*`), atau bayangan berwarna.
  Sidebar dan toast biru tua solid (`.glass-panel-dark`).
- **Notifikasi tidak berwarna-warni:** kotak info/peringatan memakai biru
  netral; hanya bahaya yang merah.
- **Tingkat Rendah→Kritis** memakai tangga biru (abu-biru, biru sedang,
  biru tua) dan merah untuk Kritis — lihat `Level::accentHex()` dan
  `config/helpdesk.php`.
- Gumpalan warna latar per modul dan ilustrasi `module-ornament` dihapus.
- Konversi massal dilakukan dengan skrip regex (bukan disimpan di repo);
  view baru cukup memakai kelas `brand-*`, `slate-*`, `gray-*`, `red-*`.
- **Unslop (1 Desember 2026, skill unslop dari @heydamir):**
  - Gerak: satu lengkung tanpa pantulan. `--ease-spring` sekarang
    `cubic-bezier(0.22, 1, 0.36, 1)`; namanya dipertahankan.
  - Hover cukup berupa perubahan warna, 150 ms. Jangan pakai `transition-all`,
    `hover:scale`, atau `hover:-translate`. Tekan memakai `active:scale-[0.98]`.
  - Modal dan menu muncul dengan memudar sambil naik 8 px dalam 200 ms
    (laci samping 300 ms), tanpa skala atau putar.
  - Riak klik (`x-ripple`), latar partikel, kartu miring, ikon melayang, dan
    radar di halaman login sudah dihapus. Jangan dikembalikan.
  - Bentuk: tombol, pilihan, dan isian bersudut 8 px (`rounded-lg`).
    Gelembung status atau label (`span`) tetap bulat sesuai permintaan
    pengguna. Titik dan avatar tetap bulat.
  - Ikon memakai warna teks redup, tanpa kotak berwarna. Ikon dashboard
    jenis garis (`o-`).
  - Sidebar: kelompok "Manajemen" dan "Penilaian" dengan nama pendek. Menu
    aktif cukup ditandai latar `bg-white/10`.
  - Ciri khas: kode register (AST-…, RSK-…, CHG-…, MDI-…, SDM-…) memakai
    `font-mono` (IBM Plex Mono, dimuat lewat `bunny()` di
    `vite.config.js`) dan tampil di bawah judul pada tabel modul.
  - Halaman modul: angka modul ada di satu panel register bergaris tipis
    (`*-stats.blade.php`) di samping aktivitas. Gelembung level memakai
    `Level::chipClasses()`, warnanya lembut, dan merah hanya untuk Kritis.
    Baris tabel tanpa garis samping berwarna. Bilah filter tanpa kotak.
    Tombol kepala halaman hanya dua gaya: utama (biru tua) dan pendamping
    (putih bergaris).
  - Dashboard: panel register 8 manajemen, masing-masing dengan ikon garis
    abu, ditambah daftar "Perlu tindakan" (`x-perlu-tindakan`).
  - Alur di halaman modul (`components/module-flow`) berupa dua baris
    berlabel, "Datang dari" dan "Dikirim ke", dan hanya memuat 8 modul.
    Panah dan rantai dihapus karena dianggap membingungkan.
  - Pop-out Alur Data dimulai dari "Datang dari modul lain". Tiap baris
    menampilkan kalimat pertama saja, dengan teks lengkap di `title` dan
    label "Otomatis" atau "Bila diisi". Judul kelompok jangan diganti
    karena dipakai DataFlowTest.
  - Kata-kata diringkas: isi `AiGuide`, sapaan Asisten (tanpa "!"),
    kotak verifikasi yang tampil satu baris bila kosong, dan tabel Panduan
    yang hanya menampilkan kalimat pertama. Pertanyaan tanya jawab AiGuide
    tetap utuh karena dipakai Asisten.
  - Tebal huruf judul cukup `font-medium` dan teks minimal `text-xs`.
    Jangan pakai `text-[10px]`/`text-[11px]` atau judul `font-bold`.

## Alur data dan bahasa tampilan (19 November 2026)

Permintaan pengguna: kata-kata di 8 modul lebih manusiawi, alur antarmodul
"ini ke mana, habis ini ke mana" sangat jelas, semua bisa ditanyakan ke
Asisten, tampilan rapi tanpa teks pengisi, dan **setiap hal punya dasar
resmi**. Dasarnya di `docs/riset/06-alur-dan-bahasa.md` (DRAF): Permenkomdigi
6/2025 Pasal 9 ayat (5) (rancang bangun memuat alur proses, keterhubungan
fungsi, antarmuka, kendali validasi, integrasi), Pasal 17 (helpdesk + FAQ),
Pasal 19 (manual pengguna); Perpres 63/2019 Pasal 2, 25, 28 (bahasa
Indonesia di sistem informasi pelayanan); Perpres 95/2018 Pasal 2, 47–54.

- **Satu sumber alur: `App\Support\IntegrationMap`.** `MAP[modul]['flows']`
  punya `dir` (`out` dikirim ke / `in` datang dari) dan `type` (`auto` /
  `manual` = "Bila kolomnya diisi"); `EVENTS` = tabel "Setelah Anda
  menyimpan, datanya ke mana". Dipakai pop-out **Alur Data**
  (`components/integration-map`, dulu "Titik Integrasi"), halaman Panduan
  (`guide/index`, ditulis ulang), `AppHelp` (entri "Setelah …" ditandai
  `event` dan hanya ikut dicari bila pertanyaan menyebut setelah/alur/ke
  mana), dan `AnswersConnections`. Ubah perilaku → ubah kalimat di sini.
- **Pesan setelah simpan** (`App\Support\SaveNotice`) di 8 form utama:
  status verifikasi, aset tujuan, dan tindak lanjut yang **benar-benar**
  dibuat pada penyimpanan itu (dicek di DB sejak `SaveNotice::since()`).
  Toast kini `max-w-sm rounded-2xl`, lama tampil mengikuti panjang pesan.
- **Tampilan bersama:** kotak isian diberi garis lewat `@layer base` di
  `app.css` (view memakai `border-gray-300` tanpa lebar garis, jadi dulu
  tak bergaris); kartu angka putih polos; daftar aktivitas lewat
  `x-activity-feed` (menulis "dari Manajemen …" untuk kejadian lintas
  modul); waktu relatif Bahasa Indonesia (`Carbon::setLocale('id')` di
  AppServiceProvider); huruf kapital semua, subjudul modul, label AKTIF,
  dan efek tombol membesar/berputar dihapus.
- **Istilah:** Kemungkinan, Dampak, Unit Pemilik, Pengelola Layanan,
  Tingkat Risiko Sisa, Target Ketersediaan, Ketersediaan Tercapai, Rata-rata
  Waktu Pemulihan, Penanggung Jawab, Kode Lama, Kolom Tambahan (dulu Data
  Dinamis), Mayor/Minor, "Manajemen Data & Informasi". Nama kolom DB tidak
  berubah.
- **Asisten:** pertanyaan "X itu apa?" dijawab teks panduan apa adanya
  (`definitionAnswer`, juga mencocokkan frasa yang semuanya kata umum
  seperti "riwayat terkait"); "habis simpan X ke mana" dijawab dari
  `EVENTS`; "dasar resmi …" ke riset, bukan ke peta alur; "riwayat
  terkait" bukan pertanyaan riwayat aktivitas. Teks modul di `AppHelp`
  memuat tujuan resmi Perpres 95/2018. Tes: `tests/Feature/DataFlowTest.php`.

## Evaluasi ulang (7 Desember 2026, commit 221d88a)

- **Tindak lanjut terlihat di layar.** `Risk::followUps()` mengumpulkan
  data bertanda `dynamic_data->auto_generated_from_risk = risk_code` di
  Keamanan, Perubahan, Data & Informasi, dan tiket Layanan (modul, kode,
  status, tautan pencarian). Detail risiko menampilkan daftar "Tindak
  lanjut otomatis". Tes: `tests/Feature/RiskFollowUpsTest.php`.
- **`x-extra-fields`** (`components/extra-fields`) menggantikan 8 blok
  `dynamic_data` di panel detail. Kunci `auto_generated_from_risk` tampil
  sebagai kalimat "Dibuat otomatis karena risiko <kode>"; kunci berawalan
  `auto_`/`_` tidak ditampilkan mentah.
- **Esc menutup** 22 form modal (`$wire.close()`) dan 11 panel detail
  (`$wire.closeDetail()`). Dulu modal bisa bertumpuk.
- **Antrean verifikasi:** terbuka sendiri bila ada yang menunggu, judul
  `line-clamp-2`, kolom Bagian hanya bila modulnya lebih dari satu, tanda
  "Otomatis dari risiko <kode>".
- **Asisten:** FAQ baru `manfaat`, `impor`, `terpenting`, `ai_fitur`,
  `hak_user`; `AppAssistant::OFF_TOPIC` menolak cuaca, resep, hitung-
  hitungan, dsb. Pola `verifikasi` hanya "cara verifikasi"/"tugas admin",
  supaya "peran admin dan user" tetap dijawab AppHelp.
- **Uji tanpa menyentuh DB demo:** salinan `bssn_isms_uji` (pg_dump lalu
  pg_restore; di Windows nama DB harus argumen terakhir) dan konfigurasi
  preview `bssn-isms-uji` di port 8002 (`DB_DATABASE=bssn_isms_uji`,
  `AI_PROVIDER=none`) di `D:\kominfo\.claude\launch.json`. Puppeteer untuk
  login berganti akun butuh `browser.createBrowserContext()` per akun.
- Penjelasan untuk pengguna dan rencana presentasi 15 menit:
  https://claude.ai/artifact/8YLtypNSco1d2z3TkKtSgk (sumber
  `D:\kominfo\demo-ai\memahami-bssn-isms.html`).

### Penyederhanaan 8 Des 2026 (masukan: "web bersih, setiap manajemen langsung jelas buat apa")

Menggantikan catatan lama soal `x-module-flow`, `x-activity-feed`, dan
"Aktivitas terbaru" di atas; komponen itu sudah dihapus.

- **Halaman modul:** satu kalimat "buat apa" di bawah judul
  (`<x-module-purpose module="…">`, teks di `App\Support\ModulePurpose`,
  sumbernya slide modul PPT). Baris Datang dari / Dikirim ke dan panel
  Aktivitas terbaru dihapus; alur data tetap di tombol Alur Data
  (pop-out `integration-map`). Kotak verifikasi admin hanya muncul bila ada
  yang menunggu (root `contents` supaya toast tetap jalan). Tautan "Cara
  kerjanya?" dihapus.
- **Bilah atas:** tanpa Mulai Tutorial dan Buat Baru. Tur 8 modul lewat
  tombol Tutorial di Dashboard; tiap modul punya tombol Tutorial sendiri.
- **Panduan** (`guide/index`): satu tabel dari `ModulePurpose::MODULES`
  (Modul, Buat apa, Siapa mengisi, Siapa memeriksa). `id="alur"` tetap
  karena ditaut tombol Alur Data dan Asisten.
- **Formulir:** teks kecil dihapus ("Kosongkan untuk dibuat otomatis",
  "(opsional)", kalimat kotak CIA, kalimat panjang level risiko). Contoh di
  placeholder sengaja **dipertahankan** (user: "poin 2 nggausa"). Pesan
  error merah tetap. Formulir risiko hanya menampilkan badge "Level Risiko"
  (`RiskFormModal::previewLevel()`, rumus sama dengan yang disimpan).
  Penggeser "Isian lain" bernama "Isian lain".
- **Pegawai, bukan Kode Personil:** `<x-personnel-select>` di 11 formulir
  memilih orang lewat nama (`App\Support\Personnel::options()`: Subjek SDM,
  ditimpa nama Peta Keahlian). Kode yang tidak ada di daftar tetap jadi
  pilihan pertama supaya simpan ulang tidak menggantinya. Formulir SDM dan
  Peta Keahlian memakai pilihan kosong "Orang baru" (kode dibuat
  `GeneratesPersonnelRef`). Di pilihan aset, nama tampil sebelum kode.
- **Tabel:** tanpa kotak gulir dalam (`max-h-[..vh] overflow-auto` jadi
  `overflow-x-auto`), nama panjang membungkus (tanpa `truncate` /
  `line-clamp`), kolom Terhubung di Aset berupa satu angka. Potongan
  URL/nama berkas tetap dipotong.
- **Asisten:** jawaban tetap dicek di `GuidesConversation::faqAnswer()`
  sebelum FAQ umum: `AppCodes` (arti awalan AST, RSK, KIN, CHG, MDI, LYN,
  TKT, SDM, KNW, PKP, KLB, RKM, BKT, PSN; kode lengkap seperti
  RSK-2026-0001 tetap dicari di data) dan `AppBasis` (dasar hukum per modul
  dan per isian dari slide PPT, format kutipan + "Artinya"; "rujukan",
  "sumber", "masih berlaku" tetap ke riset). FAQ baru `admin_alasan`
  (kenapa admin hanya memeriksa) dan `pemohon`. Nama peraturan hanya
  muncul bila ditanya dasar hukumnya. Uji 54 pertanyaan:
  `tests/Feature/AssistantPlainAnswersTest.php`; halaman modul dibuka
  dengan data di `ModulePagesRenderTest` (halaman Aset sempat rusak tanpa
  ketahuan karena tidak ada tes yang membukanya).
- Tangkapan layar PPT dan video demo dibuat sebelum perubahan ini.

## Konteks lintas proyek

Ada di vault Obsidian di `C:\Users\benic\Documents\Obsidian Vault`. Mulai dari `MOC - Memori Bos Didan.md`; catatan repo ini di `02-Projects/Lainnya/BSSN ISMS.md`.

Yang relevan:

- `02-Projects/Sekolah-Rakyat-Nganjuk/Anggaran Internal Eduriens.md` berisi satu temuan pengerasan server yang berlaku di sini juga: **Docker menembus ufw**. Menjalankan `docker run -p 5432:5432` setelah memasang firewall membuat Docker menulis langsung ke iptables dan melewati aturan ufw. `ufw status` tetap bilang port itu tertutup padahal terbuka ke seluruh internet. Untuk aplikasi ISMS, itu kelas risiko yang jelas tidak boleh terjadi.

Vault adalah potret 22 September 2026. Kuat pada *kenapa*, menua pada *apa*. Verifikasi hal yang menentukan ke kode.
