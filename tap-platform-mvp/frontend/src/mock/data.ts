import type { MonitoringItem, MonitoringSummaryRow, RecruitmentStats, CurrentUser } from '../types'

export const mockUser: CurrentUser = {
  id: 1,
  name: 'Dinda Pramesti',
  role: 'talent_acquisition',
  department: 'Talent Acquisition',
}

export const mockMonitoringItems: MonitoringItem[] = [
  { id: 1, source_type: 'vacancy_sla', title: 'Vacancy "Backend Engineer" — SLA 30 hari', owner: 'Dinda Pramesti', department: 'Engineering', due_date: '2026-07-08', severity: 'overdue' },
  { id: 2, source_type: 'vacancy_sla', title: 'Vacancy "Sales Executive" — SLA 21 hari', owner: 'Rangga Wibawa', department: 'Sales', due_date: '2026-07-16', severity: 'due_soon' },
  { id: 3, source_type: 'interview_due', title: 'Feedback interview belum diisi — Putri Ayu', owner: 'Bimo Saputra', department: 'Engineering', due_date: '2026-07-13', severity: 'overdue' },
  { id: 4, source_type: 'interview_due', title: 'Interview terjadwal — Farhan Nugroho', owner: 'Dinda Pramesti', department: 'Product', due_date: '2026-07-15', severity: 'due_soon' },
  { id: 5, source_type: 'probation_due', title: 'Evaluasi probation 30 hari — Alya Ramadhani', owner: 'Sinta Wulandari', department: 'Marketing', due_date: '2026-07-12', severity: 'overdue' },
  { id: 6, source_type: 'probation_due', title: 'Evaluasi probation 60 hari — Fajar Ramadhan', owner: 'Teguh Iman', department: 'Finance', due_date: '2026-07-17', severity: 'due_soon' },
  { id: 7, source_type: 'kpi_due', title: 'KPI Engineering — periode 2026-07', owner: 'Bimo Saputra', department: 'Engineering', due_date: '2026-07-05', severity: 'overdue' },
  { id: 8, source_type: 'kpi_due', title: 'KPI Marketing — periode 2026-07', owner: 'Sinta Wulandari', department: 'Marketing', due_date: '2026-07-05', severity: 'overdue' },
  { id: 9, source_type: 'contract_due', title: 'Kontrak PKWT segera habis — Made Wirawan', owner: 'Teguh Iman', department: 'Finance', due_date: '2026-07-20', severity: 'due_soon' },
  { id: 10, source_type: 'pending_approval', title: 'Approval vacancy "UI Designer" menunggu HR Manager', owner: 'Nadia Kusuma', department: 'Product', due_date: '2026-07-14', severity: 'due_soon' },
  { id: 11, source_type: 'outstanding_task', title: 'Dokumen NDA belum lengkap — Rian Saputra', owner: 'Dinda Pramesti', department: 'Engineering', due_date: '2026-07-14', severity: 'due_soon' },
]

export const mockSummary: MonitoringSummaryRow[] = [
  { source_type: 'vacancy_sla', label: 'Vacancy Over SLA', overdue: 3, due_soon: 2, complete: 8 },
  { source_type: 'interview_due', label: 'Interview Due', overdue: 2, due_soon: 5, complete: 14 },
  { source_type: 'probation_due', label: 'Probation Due', overdue: 1, due_soon: 3, complete: 9 },
  { source_type: 'kpi_due', label: 'KPI Due', overdue: 4, due_soon: 1, complete: 6 },
  { source_type: 'contract_due', label: 'Contract Due', overdue: 0, due_soon: 2, complete: 21 },
  { source_type: 'pending_approval', label: 'Pending Approval', overdue: 0, due_soon: 3, complete: 0 },
  { source_type: 'outstanding_task', label: 'Outstanding Task', overdue: 1, due_soon: 4, complete: 0 },
]

export const mockRecruitmentStats: RecruitmentStats = {
  vacancies_open: 14,
  candidates_joined_this_month: 6,
  candidates_in_pipeline: 47,
}

export const mockPipelineFunnel = [
  { stage: 'Applied', count: 132 },
  { stage: 'Screening', count: 84 },
  { stage: 'HR Interview', count: 51 },
  { stage: 'User Interview', count: 33 },
  { stage: 'Offering', count: 19 },
  { stage: 'Join', count: 12 },
]
