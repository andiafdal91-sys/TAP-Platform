import { mockMonitoringItems, mockRecruitmentStats, mockSummary } from '../mock/data'
import type { MonitoringItem, MonitoringSummaryRow, RecruitmentStats } from '../types'

const BASE_URL = import.meta.env.VITE_API_BASE_URL || 'http://localhost:8000/api'

function getToken(): string | null {
  return localStorage.getItem('tap_token')
}

async function apiFetch<T>(path: string): Promise<T | null> {
  try {
    const token = getToken()
    const res = await fetch(`${BASE_URL}${path}`, {
      headers: token ? { Authorization: `Bearer ${token}` } : {},
      signal: AbortSignal.timeout(2500),
    })
    if (!res.ok) return null
    return (await res.json()) as T
  } catch {
    return null // backend belum jalan -> UI tetap tampil pakai mock (mode demo)
  }
}

export async function fetchMonitoringItems(): Promise<{ data: MonitoringItem[]; demo: boolean }> {
  const real = await apiFetch<{ data: MonitoringItem[] }>('/monitoring-center')
  if (real) return { data: real.data, demo: false }
  return { data: mockMonitoringItems, demo: true }
}

export async function fetchMonitoringSummary(): Promise<{ data: MonitoringSummaryRow[]; demo: boolean }> {
  const real = await apiFetch<MonitoringSummaryRow[]>('/monitoring-center/summary')
  if (real) return { data: real, demo: false }
  return { data: mockSummary, demo: true }
}

export async function fetchRecruitmentStats(): Promise<{ data: RecruitmentStats; demo: boolean }> {
  const real = await apiFetch<{ recruitment_stats: RecruitmentStats }>('/dashboard/action-center')
  if (real) return { data: real.recruitment_stats, demo: false }
  return { data: mockRecruitmentStats, demo: true }
}
