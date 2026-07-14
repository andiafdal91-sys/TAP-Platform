# Database ERD — MVP

Dirancang agar tabel inti sudah mencakup seluruh siklus TA, sehingga modul
lanjutan (Vacancy CRUD, Kanban, KPI form, dst) tinggal menambah endpoint tanpa
mengubah skema dasar.

```
users
 ├─ id, name, email, password, role_id, department_id, is_active

roles
 ├─ id, name (super_admin, ta, hr_manager, dept_manager, supervisor, director)

departments
 ├─ id, name, manager_user_id

vacancies
 ├─ id, title, department_id, requester_id, status
 │     (draft|approval|open|recruitment|closed)
 ├─ hiring_target, hiring_priority (low|medium|high|urgent)
 ├─ sla_days, opened_at, closed_at
 └─ created_by, approved_by

candidates
 ├─ id, vacancy_id, name, email, phone, source
 ├─ status (applied|screening|hr_interview|user_interview|offering|
 │          medical_checkup|join|rejected)
 └─ current_stage_since (dipakai hitung aging)

candidate_status_history
 ├─ id, candidate_id, from_status, to_status, changed_by, changed_at, note

interviews
 ├─ id, candidate_id, type (hr|user), scheduled_at, interviewer_id
 ├─ status (scheduled|done|no_show|cancelled)
 └─ score, result (pass|fail|hold), feedback_submitted_at

employees
 ├─ id, candidate_id (nullable, hasil Join), user_id (nullable jika punya akun)
 ├─ join_date, department_id, supervisor_id, contract_type, contract_end_date

probation_evaluations
 ├─ id, employee_id, milestone (30|60|90)
 ├─ due_date, status (pending|submitted|overdue)
 ├─ score, submitted_by, submitted_at

kpi_entries
 ├─ id, department_id, period (YYYY-MM), submitted_by
 ├─ status (not_filled|in_progress|review|approved|rejected|overdue)
 └─ reviewed_by, reviewed_at

documents
 ├─ id, employee_id, category (cv|interview_result|pkwt|pkwtt|nda|ktp|npwp|
 │                             bpjs|sertifikat|ijazah)
 ├─ file_path, version, uploaded_by

monitoring_items   (materialized/cached table untuk Monitoring Center)
 ├─ id, source_type (vacancy|interview|evaluation|kpi|contract|approval)
 ├─ source_id, title, owner_user_id, due_date
 ├─ severity (overdue|due_soon|complete)
 └─ recalculated_at

notifications
 ├─ id, user_id, channel (email|whatsapp|teams|in_app)
 ├─ type, payload, sent_at, read_at
```

## Relasi Kunci
- `vacancies (1) — (n) candidates`
- `candidates (1) — (n) candidate_status_history`
- `candidates (1) — (n) interviews`
- `candidates (1) — (0..1) employees` (saat status = join)
- `employees (1) — (n) probation_evaluations`
- `employees (1) — (n) documents`
- `departments (1) — (n) kpi_entries`
- Semua entitas dengan due-date (vacancy SLA, interview, evaluation, kpi,
  contract, approval) memiliki job terjadwal yang menulis/mengupdate baris di
  `monitoring_items` → sumber data tunggal untuk Dashboard & Monitoring Center.
