import { useEffect, useState } from 'react'
import { fetchMonitoringItems, fetchRecruitmentStats } from '../lib/api'
import { mockPipelineFunnel } from '../mock/data'
import type { MonitoringItem, MonitoringType, RecruitmentStats } from '../types'
import DemoBanner from '../components/DemoBanner'
import StatCard from '../components/StatCard'
import ActionWidget from '../components/ActionWidget'
import PipelineFlow from '../components/PipelineFlow'

const ORDER: MonitoringType[] = [
  'vacancy_sla',
  'interview_due',
  'probation_due',
  'kpi_due',
  'contract_due',
  'pending_approval',
  'outstanding_task',
]

export default function Dashboard() {
  const [items, setItems] = useState<MonitoringItem[]>([])
  const [stats, setStats] = useState<RecruitmentStats | null>(null)
  const [demo, setDemo] = useState(false)

  useEffect(() => {
    fetchMonitoringItems().then((r) => {
      setItems(r.data.filter((i) => i.severity !== 'complete'))
      setDemo(r.demo)
    })
    fetchRecruitmentStats().then((r) => setStats(r.data))
  }, [])

  const grouped = ORDER.map((type) => ({
    type,
    items: items.filter((i) => i.source_type === type),
  })).filter((g) => g.items.length > 0)

  return (
    <div className="mx-auto max-w-6xl">
      <div className="mb-6">
        <h1 className="font-display text-2xl font-medium">Today's Action Center</h1>
        <p className="text-sm text-muted">Semua yang butuh perhatianmu hari ini, di satu tempat.</p>
      </div>

      {demo && <DemoBanner />}

      <div className="mb-6 grid grid-cols-2 gap-3 md:grid-cols-4">
        <StatCard label="Vacancy Open" value={stats?.vacancies_open ?? '—'} />
        <StatCard label="Kandidat dalam Pipeline" value={stats?.candidates_in_pipeline ?? '—'} />
        <StatCard label="Join Bulan Ini" value={stats?.candidates_joined_this_month ?? '—'} />
        <StatCard label="Item Butuh Aksi" value={items.length} hint="overdue + due soon" />
      </div>

      <div className="mb-6 rounded-lg border border-border bg-surface p-5">
        <div className="mb-4 flex items-center justify-between">
          <h2 className="font-display text-base font-medium">Recruitment Pipeline Bulan Ini</h2>
          <span className="text-xs text-muted">real-time</span>
        </div>
        <PipelineFlow stages={mockPipelineFunnel} />
      </div>

      {grouped.length === 0 ? (
        <div className="rounded-lg border border-dashed border-border p-10 text-center text-sm text-muted">
          Tidak ada item yang jatuh tempo atau overdue. Semua terkendali. 🎉
        </div>
      ) : (
        <div className="grid grid-cols-1 gap-4 lg:grid-cols-2">
          {grouped.map((g) => (
            <ActionWidget key={g.type} type={g.type} items={g.items} />
          ))}
        </div>
      )}
    </div>
  )
}
