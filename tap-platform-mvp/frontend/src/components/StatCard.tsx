interface Props {
  label: string
  value: string | number
  hint?: string
}

export default function StatCard({ label, value, hint }: Props) {
  return (
    <div className="rounded-lg border border-border bg-surface p-4">
      <div className="text-xs text-muted">{label}</div>
      <div className="mt-1.5 font-display text-2xl font-medium">{value}</div>
      {hint && <div className="mt-1 text-[11px] text-muted">{hint}</div>}
    </div>
  )
}
