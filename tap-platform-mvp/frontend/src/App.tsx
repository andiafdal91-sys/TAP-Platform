import { BrowserRouter, Routes, Route } from 'react-router-dom'
import AppLayout from './layouts/AppLayout'
import Dashboard from './pages/Dashboard'
import MonitoringCenter from './pages/MonitoringCenter'
import ComingSoon from './pages/ComingSoon'

export default function App() {
  return (
    <BrowserRouter>
      <Routes>
        <Route element={<AppLayout />}>
          <Route index element={<Dashboard />} />
          <Route path="monitoring" element={<MonitoringCenter />} />
          <Route path="vacancies" element={<ComingSoon title="Vacancy Management" />} />
          <Route path="candidates" element={<ComingSoon title="Candidate Pipeline" />} />
          <Route path="interviews" element={<ComingSoon title="Interview Management" />} />
          <Route path="kpi" element={<ComingSoon title="KPI Monitoring" />} />
          <Route path="documents" element={<ComingSoon title="Document Center" />} />
        </Route>
      </Routes>
    </BrowserRouter>
  )
}
