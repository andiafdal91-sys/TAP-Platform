export type Role =
  | 'super_admin'
  | 'talent_acquisition'
  | 'hr_manager'
  | 'department_manager'
  | 'supervisor'
  | 'director'

export interface CurrentUser {
  id: number
  name: string
  role: Role
  department: string
}

export type Severity = 'overdue' | 'due_soon' | 'complete'

export type MonitoringType =
  | 'vacancy_sla'
  | 'interview_due'
  | 'probation_due'
  | 'kpi_due'
  | 'contract_due'
  | 'pending_approval'
  | 'outstanding_task'

export interface MonitoringItem {
  id: number
  source_type: MonitoringType
  title: string
  owner: string
  department: string
  due_date: string | null
  severity: Severity
}

export interface MonitoringSummaryRow {
  source_type: MonitoringType
  label: string
  overdue: number
  due_soon: number
  complete: number
}

export interface RecruitmentStats {
  vacancies_open: number
  candidates_joined_this_month: number
  candidates_in_pipeline: number
}
