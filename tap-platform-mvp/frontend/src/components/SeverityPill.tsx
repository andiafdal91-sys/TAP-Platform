import type { Severity } from '../types'

const CONFIG: Record<Severity, { label: string; dot: string; text: string; bg: string }> = {
  overdue: { label: 'Overdue', dot: 'bg-danger', text: 'text-danger', bg: 'bg-danger/10' },
  due_soon: { label: 'Due Soon', dot: 'bg-warning', text: 'text-warning', bg: 'bg-warning/10' },
  complete: { label: 'Complete', dot: 'bg-success', text: 'text-success', bg: 'bg-success/10' },
}

export default function SeverityPill({ severity }: { severity: Severity }) {
  const c = CONFIG[severity]
  return (
    <span className={`inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium ${c.bg} ${c.text}`}>
      <span className={`h-1.5 w-1.5 rounded-full ${c.dot}`} />
      {c.label}
    </span>
  )
}
