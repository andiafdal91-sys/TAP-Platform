import { Link } from 'react-router-dom'
import { ChevronRight } from 'lucide-react'
import SeverityPill from './SeverityPill'
import type { MonitoringItem, MonitoringType } from '../types'

const LABELS: Record<MonitoringType, string> = {
  vacancy_sla: 'Vacancy Segera Diproses',
  interview_due: 'Interview',
  probation_due: 'Evaluasi Probation Jatuh Tempo',
  kpi_due: 'KPI Departemen Belum Diisi',
  contract_due: 'Kontrak Segera Habis',
  pending_approval: 'Pending Approval',
  outstanding_task: 'Dokumen Belum Lengkap',
}

export default function ActionWidget({ type, items }: { type: MonitoringType; items: MonitoringItem[] }) {
  if (items.length === 0) return null

  return (
    <div className="rounded-lg border border-border bg-surface">
      <div className="flex items-center justify-between border-b border-border px-4 py-3">
        <div className="text-sm font-medium">{LABELS[type]}</div>
        <Link
          to={`/monitoring?type=${type}`}
          className="flex items-center gap-0.5 text-xs text-muted hover:text-ink"
        >
          Lihat semua <ChevronRight size={13} />
        </Link>
      </div>
      <ul className="divide-y divide-border">
        {items.slice(0, 4).map((item) => (
          <li key={item.id} className="flex items-center justify-between gap-3 px-4 py-2.5">
            <div className="min-w-0">
              <div className="truncate text-sm">{item.title}</div>
              <div className="truncate text-[11px] text-muted">
                {item.owner} · {item.department}
                {item.due_date ? ` · jatuh tempo ${item.due_date}` : ''}
              </div>
            </div>
            <SeverityPill severity={item.severity} />
          </li>
        ))}
      </ul>
    </div>
  )
}
