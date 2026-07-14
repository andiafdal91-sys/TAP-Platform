export default function DemoBanner() {
  return (
    <div className="mb-5 flex items-center gap-2 rounded-md border border-accent/30 bg-accent/10 px-3 py-2 text-xs text-ink">
      <span className="h-1.5 w-1.5 rounded-full bg-accent" />
      Mode demo — backend Laravel belum terhubung, menampilkan data contoh. Jalankan{' '}
      <code className="rounded bg-surface-raised px-1 py-0.5 font-mono">docker compose up</code> untuk data nyata.
    </div>
  )
}
