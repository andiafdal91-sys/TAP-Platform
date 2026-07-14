<?php

use Illuminate\Support\Facades\Schedule;

// Refresh Monitoring Center / Dashboard data. 15 menit cukup responsif tanpa
// membebani DB; ubah ke `->everyMinute()` untuk demo jika perlu near-real-time.
Schedule::command('monitoring:recalculate')->everyFifteenMinutes();
