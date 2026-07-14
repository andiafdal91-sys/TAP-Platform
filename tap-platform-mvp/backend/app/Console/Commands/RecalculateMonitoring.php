<?php

namespace App\Console\Commands;

use App\Services\MonitoringRecalculationService;
use Illuminate\Console\Command;

class RecalculateMonitoring extends Command
{
    protected $signature = 'monitoring:recalculate';

    protected $description = 'Recompute monitoring_items (vacancy SLA, interview, probation, KPI, contract due dates)';

    public function handle(MonitoringRecalculationService $service): int
    {
        $count = $service->recalculateAll();
        $this->info("Recalculated {$count} monitoring items.");

        return self::SUCCESS;
    }
}
