import { useEffect, useMemo, useState } from 'react'
import { useSearchParams } from 'react-router-dom'
import { fetchMonitoringItems, fetchMonitoringSummary } from '../lib/api'
import type { MonitoringItem, MonitoringSummaryRow, MonitoringType, Severity } from '../types'
import DemoBanner from '../components/DemoBanner'
import MonitoringSummaryCard from '../components/MonitoringSummaryCard'
import SeverityPill from '../components/SeverityPill'

const SEVERITY_TABS: { key: Severity | 'all'; label: string }[] = [
  { key: 'all', label: 'Semua' },
  { key: 'overdue', label: 'Overdue' },
  { key: 'due_soon', label: 'Due Soon' },
  { key: 'complete', label: 'Complete' },
]

export default function MonitoringCenter() {
  const [params, setParams] = useSearchParams()
  const activeType = (params.get('type') as MonitoringType) || null
  const activeSeverity = (params.get('severity') as Severity | 'all') || 'all'

  const [items, setItems] = useState<MonitoringItem[]>([])
  const [summary, setSummary] = useState<MonitoringSummaryRow[]>([])
  const [demo, setDemo] = useState(false)

  useEffect(() => {
    fetchMonitoringItems().then((r) => {
      setItems(r.data)
      setDemo(r.demo)
    })
    fetchMonitoringSummary().then((r) => setSummary(r.data))
  }, [])

  const filtered = useMemo(() => {
    return items.filter((i) => {
      if (activeType && i.source_type !== activeType) return false
      if (activeSeverity !== 'all' && i.severity !== activeSeverity) return false
      return true
    })
  }, [items, activeType, activeSeverity])

  function setType(type: MonitoringType) {
    const next = new URLSearchParams(params)
    if (activeType === type) next.delete('type')
    else next.set('type', type)
    setParams(next)
  }

  function setSeverity(sev: Severity | 'all') {
    const next = new URLSearchParams(params)
    if (sev === 'all') next.delete('severity')
    else next.set('severity', sev)
    setParams(next)
  }

  return (
    <div className="mx-auto max-w-6xl">
      <div className="mb-6">
        <h1 className="font-display text-2xl font-medium">Monitoring Center</h1>
        <p className="text-sm text-muted">Satu halaman untuk semua yang jatuh tempo lintas modul.</p>
      </div>

      {demo && <DemoBanner />}

      <div className="mb-6 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        {summary.map((row) => (
          <MonitoringSummaryCard
            key={row.source_type}
            row={row}
            active={activeType === row.source_type}
            onClick={setType}
          />
        ))}
      </div>

      <div className="mb-4 flex items-center gap-1 border-b border-border">
        {SEVERITY_TABS.map((t) => (
          <button
            key={t.key}
            onClick={() => setSeverity(t.key)}
            className={`border-b-2 px-3 py-2 text-sm transition-colors ${
              activeSeverity === t.key
                ? 'border-accent font-medium text-ink'
                : 'border-transparent text-muted hover:text-ink'
            }`}
          >
            {t.label}
          </button>
        ))}
      </div>

      <div className="overflow-hidden rounded-lg border border-border bg-surface">
        <table className="w-full text-sm">
          <thead>
            <tr className="border-b border-border text-left text-xs uppercase tracking-wide text-muted">
              <th className="px-4 py-3 font-normal">Item</th>
              <th className="px-4 py-3 font-normal">Owner</th>
              <th className="px-4 py-3 font-normal">Departemen</th>
              <th className="px-4 py-3 font-normal">Jatuh Tempo</th>
              <th className="px-4 py-3 font-normal">Status</th>
            </tr>
          </thead>
          <tbody className="divide-y divide-border">
            {filtered.map((item) => (
              <tr key={item.id} className="hover:bg-surface-raised">
                <td className="max-w-sm px-4 py-3">{item.title}</td>
                <td className="px-4 py-3 text-muted">{item.owner}</td>
                <td className="px-4 py-3 text-muted">{item.department}</td>
                <td className="px-4 py-3 font-mono text-xs text-muted">{item.due_date ?? '—'}</td>
                <td className="px-4 py-3">
                  <SeverityPill severity={item.severity} />
                </td>
              </tr>
            ))}
            {filtered.length === 0 && (
              <tr>
                <td colSpan={5} className="px-4 py-10 text-center text-muted">
                  Tidak ada item untuk filter ini.
                </td>
              </tr>
            )}
          </tbody>
        </table>
      </div>
    </div>
  )
}
