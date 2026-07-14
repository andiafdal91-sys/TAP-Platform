import { NavLink, Outlet } from 'react-router-dom'
import {
  LayoutDashboard,
  Radar,
  Briefcase,
  Users,
  CalendarClock,
  Gauge,
  FolderKanban,
  Bell,
  Search,
  Sun,
  Moon,
} from 'lucide-react'
import { useTheme } from '../lib/useTheme'
import { mockUser } from '../mock/data'

const NAV = [
  { to: '/', label: 'Action Center', icon: LayoutDashboard, end: true },
  { to: '/monitoring', label: 'Monitoring Center', icon: Radar },
  { to: '/vacancies', label: 'Vacancy', icon: Briefcase },
  { to: '/candidates', label: 'Candidate Pipeline', icon: Users },
  { to: '/interviews', label: 'Interview', icon: CalendarClock },
  { to: '/kpi', label: 'KPI Monitoring', icon: Gauge },
  { to: '/documents', label: 'Document Center', icon: FolderKanban },
]

export default function AppLayout() {
  const { theme, toggle } = useTheme()

  return (
    <div className="flex h-screen w-full overflow-hidden bg-bg text-ink">
      <aside className="flex w-64 shrink-0 flex-col border-r border-border bg-surface">
        <div className="flex items-center gap-2 px-5 py-5">
          <div className="flex h-8 w-8 items-center justify-center rounded-md flow-gradient font-display text-sm font-bold text-white">
            T
          </div>
          <div className="font-display text-[15px] font-medium leading-tight">
            Talent Acquisition
            <div className="text-[11px] font-normal text-muted">Productivity Platform</div>
          </div>
        </div>

        <nav className="flex-1 space-y-0.5 px-3 py-2">
          {NAV.map(({ to, label, icon: Icon, end }) => (
            <NavLink
              key={to}
              to={to}
              end={end}
              className={({ isActive }) =>
                `flex items-center gap-3 rounded-md px-3 py-2 text-sm transition-colors ${
                  isActive
                    ? 'bg-surface-raised text-ink font-medium'
                    : 'text-muted hover:bg-surface-raised hover:text-ink'
                }`
              }
            >
              <Icon size={17} strokeWidth={1.8} />
              {label}
            </NavLink>
          ))}
        </nav>

        <div className="border-t border-border px-4 py-4">
          <div className="flex items-center gap-3">
            <div className="flex h-8 w-8 items-center justify-center rounded-full bg-accent/20 text-xs font-medium text-accent">
              {mockUser.name.split(' ').map((n) => n[0]).join('')}
            </div>
            <div className="min-w-0">
              <div className="truncate text-sm font-medium">{mockUser.name}</div>
              <div className="truncate text-[11px] text-muted">{mockUser.department}</div>
            </div>
          </div>
        </div>
      </aside>

      <div className="flex min-w-0 flex-1 flex-col">
        <header className="flex h-14 shrink-0 items-center justify-between border-b border-border px-6">
          <div className="flex max-w-md flex-1 items-center gap-2 rounded-md border border-border bg-surface px-3 py-1.5 text-sm text-muted">
            <Search size={15} />
            <input
              placeholder="Cari vacancy, kandidat, karyawan..."
              className="w-full bg-transparent text-ink placeholder:text-muted focus:outline-none"
            />
          </div>
          <div className="flex items-center gap-3">
            <button
              onClick={toggle}
              className="flex h-8 w-8 items-center justify-center rounded-md text-muted hover:bg-surface-raised hover:text-ink"
              aria-label="Toggle theme"
            >
              {theme === 'dark' ? <Sun size={16} /> : <Moon size={16} />}
            </button>
            <button className="relative flex h-8 w-8 items-center justify-center rounded-md text-muted hover:bg-surface-raised hover:text-ink">
              <Bell size={16} />
              <span className="absolute right-1.5 top-1.5 h-1.5 w-1.5 rounded-full bg-danger" />
            </button>
          </div>
        </header>

        <main className="flex-1 overflow-y-auto px-6 py-6">
          <Outlet />
        </main>
      </div>
    </div>
  )
}
