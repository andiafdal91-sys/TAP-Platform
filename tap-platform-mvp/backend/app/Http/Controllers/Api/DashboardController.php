<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use App\Models\MonitoringItem;
use Illuminate\Http\Request;

/**
 * Dashboard Home — "Today's Action Center".
 * Menggabungkan monitoring_items (untuk widget bertipe "due/overdue") dengan
 * statistik ringan (recruitment bulan berjalan) yang aman di-query langsung.
 */
class DashboardController extends Controller
{
    public function actionCenter(Request $request)
    {
        $user = $request->user();

        $mine = MonitoringItem::query()
            ->where(function ($q) use ($user) {
                $q->where('owner_user_id', $user->id)
                    ->orWhere('department_id', $user->department_id);
            })
            ->whereIn('severity', ['overdue', 'due_soon'])
            ->orderByRaw("CASE severity WHEN 'overdue' THEN 0 ELSE 1 END")
            ->orderBy('due_date')
            ->limit(50)
            ->get()
            ->groupBy('source_type');

        $monthStart = now()->startOfMonth();
        $recruitmentStats = [
            'vacancies_open' => \App\Models\Vacancy::where('status', 'open')->count(),
            'candidates_joined_this_month' => Candidate::where('status', 'join')
                ->where('updated_at', '>=', $monthStart)->count(),
            'candidates_in_pipeline' => Candidate::whereNotIn('status', ['join', 'rejected'])->count(),
        ];

        return response()->json([
            'widgets' => $mine,
            'recruitment_stats' => $recruitmentStats,
            'generated_at' => now()->toIso8601String(),
        ]);
    }
}
