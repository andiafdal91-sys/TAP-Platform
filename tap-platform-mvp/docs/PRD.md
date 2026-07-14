# PRD — Talent Acquisition Productivity Platform (MVP)

## 1. Scope Keputusan
Proyek penuh (14 deliverable, 10 modul) terlalu besar untuk satu iterasi. MVP ini
dipilih agar **segera siap pakai** dan menjadi fondasi yang bisa dikembangkan
modul-per-modul:

- ✅ Auth + RBAC (6 role)
- ✅ Dashboard — Today's Action Center
- ✅ Monitoring Center (prioritas utama, sesuai permintaan)
- ✅ Struktur data inti (vacancy, candidate, interview, evaluation, KPI, contract)
  agar modul lain tinggal ditambahkan tanpa migrasi ulang skema
- ⏳ Modul lain (Vacancy CRUD penuh, Kanban pipeline, KPI form, Document Center,
  Notification Center, AI features) — scaffold data sudah ada, UI/endpoint
  detail menyusul di iterasi berikutnya

## 2. Problem Statement
TA & HR menghabiskan waktu untuk: rekap Excel manual, follow up WA manual,
tidak ada satu tempat untuk melihat "apa yang jatuh tempo hari ini". Target:
kurangi effort administratif ≥70% dengan **satu sumber kebenaran** untuk semua
item yang butuh aksi (vacancy SLA, interview, evaluasi probation, KPI, kontrak).

## 3. User Roles (RBAC)
| Role | Akses Monitoring Center | Aksi |
|---|---|---|
| Super Admin | Semua data | Full CRUD, config |
| Talent Acquisition | Vacancy, Candidate, Interview | Kelola pipeline |
| HR Manager | Semua kecuali config sistem | Approve, review |
| Department Manager | KPI departemennya | Isi & submit KPI |
| Supervisor | Evaluasi probation timnya | Isi form evaluasi |
| Director | Read-only | Lihat dashboard agregat |

## 4. Today's Action Center (Dashboard)
Widget (klik → detail, warna status merah/kuning/hijau):
Vacancy SLA breach, Interview hari ini, Interview tanpa feedback, KPI belum
diisi, Evaluasi probation jatuh tempo, Dokumen belum lengkap, Kontrak segera
habis, Reminder onboarding, Statistik rekrutmen bulan berjalan.

## 5. Monitoring Center
Satu halaman agregat lintas modul:
Vacancy Over SLA · Probation Due · KPI Due · Interview Due · Contract Due ·
Outstanding Task · Pending Approval.
Status color: 🔴 Overdue · 🟡 Due Soon (H-3) · 🟢 Complete.
Setiap baris punya deep-link ke record sumber.

## 6. Non-Functional
- Response API < 300ms untuk endpoint monitoring (agregasi query, bukan N+1)
- RBAC di level middleware + policy, bukan hanya UI hide/show
- Semua due-date dihitung server-side (cron/queue) → cache ke tabel
  `monitoring_items` agar dashboard tidak query berat tiap load

## 7. Roadmap Iterasi Berikutnya
1. Vacancy Management penuh (workflow Draft→Approval→Open→Closed)
2. Candidate Kanban pipeline + history + notifikasi
3. Interview scheduling + calendar view
4. Evaluation 30/60/90 hari (auto-generate saat status = Join)
5. Notification Center (WhatsApp API, Email, Teams)
6. Document Center + AI summarization
