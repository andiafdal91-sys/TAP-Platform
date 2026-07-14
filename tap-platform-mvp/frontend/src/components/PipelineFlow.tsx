interface Stage {
  stage: string
  count: number
}

/**
 * Elemen signature aplikasi ini: funnel rekrutmen divisualisasikan sebagai
 * satu batang gradien teal->indigo yang menyempit mengikuti proporsi tiap
 * tahap, dipakai ulang dalam bentuk mini di kartu-kartu lain — pengganti
 * donut chart generik.
 */
export default function PipelineFlow({ stages }: { stages: Stage[] }) {
  const max = Math.max(...stages.map((s) => s.count))

  return (
    <div className="flex items-end gap-3">
      {stages.map((s, i) => {
        const heightPct = Math.max(12, (s.count / max) * 100)
        return (
          <div key={s.stage} className="flex flex-1 flex-col items-center gap-2">
            <div className="flex h-24 w-full items-end">
              <div
                className="w-full rounded-t-sm flow-gradient"
                style={{
                  height: `${heightPct}%`,
                  opacity: 0.55 + (i / (stages.length - 1)) * 0.45,
                }}
              />
            </div>
            <div className="font-mono text-sm text-ink">{s.count}</div>
            <div className="text-center text-[11px] leading-tight text-muted">{s.stage}</div>
          </div>
        )
      })}
    </div>
  )
}
