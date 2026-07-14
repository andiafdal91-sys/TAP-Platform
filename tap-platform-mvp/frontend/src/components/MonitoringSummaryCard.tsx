import type { MonitoringSummaryRow, MonitoringType } from '../types'

export default function MonitoringSummaryCard({
  row,
  active,
  onClick,
}: {
  row: MonitoringSummaryRow
  active: boolean
  onClick: (type: MonitoringType) => void
}) {
  return (
    <button
      onClick={() => onClick(row.source_type)}
      className={`rounded-lg border p-4 text-left transition-colors ${
        active ? 'border-accent bg-accent/10' : 'border-border bg-surface hover:border-accent/40'
      }`}
    >
      <div className="mb-3 text-sm font-medium">{row.label}</div>
      <div className="flex items-end gap-4">
        <div>
          <div className="font-display text-xl font-medium text-danger">{row.overdue}</div>
          <div className="text-[10px] uppercase tracking-wide text-muted">Overdue</div>
        </div>
        <div>
          <div className="font-display text-xl font-medium text-warning">{row.due_soon}</div>
          <div className="text-[10px] uppercase tracking-wide text-muted">Due Soon</div>
        </div>
        <div>
          <div className="font-display text-xl font-medium text-success">{row.complete}</div>
          <div className="text-[10px] uppercase tracking-wide text-muted">Complete</div>
        </div>
      </div>
    </button>
  )
}
