import { Construction } from 'lucide-react'

export default function ComingSoon({ title }: { title: string }) {
  return (
    <div className="mx-auto flex max-w-6xl flex-col items-center justify-center rounded-lg border border-dashed border-border py-24 text-center">
      <Construction className="mb-3 text-muted" size={28} strokeWidth={1.5} />
      <h1 className="font-display text-xl font-medium">{title}</h1>
      <p className="mt-1 max-w-md text-sm text-muted">
        Skema data untuk modul ini sudah tersedia di database (lihat docs/ERD.md).
        UI & endpoint detail menyusul pada iterasi berikutnya sesuai roadmap PRD.
      </p>
    </div>
  )
}
