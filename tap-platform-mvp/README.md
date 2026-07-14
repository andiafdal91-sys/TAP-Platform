# Talent Acquisition Productivity Platform — MVP Scaffold

Prioritas yang diminta: **efisien & segera siap pakai**, mulai dari
**Monitoring Center + Dashboard**. Dokumen lengkap ada di `docs/PRD.md` dan
`docs/ERD.md`.

## Yang sudah jadi (bisa langsung dipakai)

- **Frontend** (`/frontend`) — React + TypeScript + Tailwind, **sudah
  ter-build dan berjalan tanpa backend** (mode demo, data contoh otomatis
  tampil jika API belum terhubung):
  - Sidebar navigation gaya Linear/Notion/ClickUp, dark & light mode
  - Dashboard "Today's Action Center" — widget per kategori, klik untuk detail
  - Monitoring Center — kartu ringkasan 7 kategori (merah=overdue,
    kuning=due soon, hijau=complete) + tabel filterable
  - Signature visual: "pipeline flow" bar (gradien teal→indigo) untuk funnel
    rekrutmen, dipakai ulang sebagai identitas visual aplikasi
- **Backend** (`/backend`) — struktur Laravel 12 API lengkap:
  - Migration untuk seluruh entitas inti (vacancy → candidate → interview →
    employee → probation → kpi → document → **monitoring_items**)
  - `MonitoringRecalculationService` — mesin di balik Monitoring Center,
    menghitung SLA vacancy, interview due, probation due, KPI due, contract
    due, lalu menulis ke tabel `monitoring_items` (dipanggil scheduler tiap 15
    menit via `monitoring:recalculate`)
  - `MonitoringCenterController` & `DashboardController` — endpoint agregat,
    baca dari `monitoring_items` (bukan join langsung) supaya tetap cepat
  - Auth JWT + RBAC middleware (6 role sesuai PRD §3)
- **Docker Compose** — Postgres, backend (php-fpm + nginx), queue worker,
  scheduler, frontend — satu perintah untuk menjalankan semuanya

## Menjalankan cepat (frontend saja, tanpa Docker)

```bash
cd frontend
npm install
npm run dev
# buka http://localhost:5173 — langsung jalan dengan data contoh
```

## Menjalankan full stack

```bash
cp backend/.env.example backend/.env
docker compose up --build
```

> Catatan jaringan: proses build image `backend` menjalankan `composer
> install` yang butuh akses ke `repo.packagist.org` / `getcomposer.org`. Jika
> environment kamu membatasi domain tersebut, jalankan build di mesin dengan
> akses internet penuh, atau ganti ke image PHP yang sudah menyertakan vendor.
> Setelah container `backend` naik, jalankan sekali:
> `docker compose exec backend php artisan key:generate`
> `docker compose exec backend php artisan jwt:secret`
> `docker compose exec backend php artisan migrate`

Frontend otomatis mendeteksi apakah `VITE_API_BASE_URL` bisa dihubungi; jika
tidak, ia tetap menampilkan UI dengan data contoh (mode demo) — jadi kamu bisa
mereview desain & alur sebelum backend selesai di-provision.

## Struktur folder

```
tap-platform/
├── docs/               PRD.md, ERD.md
├── docker-compose.yml
├── docker/nginx.conf
├── backend/            Laravel 12 API (migrations, models, services, routes)
└── frontend/           React + TS + Tailwind (Vite)
```

## Roadmap iterasi berikutnya (lihat docs/PRD.md §7)

1. Vacancy Management penuh (workflow Draft→Approval→Open→Closed) + UI CRUD
2. Candidate Kanban pipeline (drag-and-drop) + notifikasi otomatis
3. Interview scheduling + calendar view
4. Form evaluasi probation 30/60/90 hari untuk Supervisor
5. Notification Center (WhatsApp API, Email, Microsoft Teams)
6. Document Center (upload, versioning, full-text search) + AI summarization

Skema database untuk semua modul di atas **sudah dibuat** di
`backend/database/migrations` — iterasi berikutnya tinggal menambah
controller/route/UI, tanpa migrasi ulang.
