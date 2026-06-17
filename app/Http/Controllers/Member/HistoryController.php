<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class HistoryController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        // Sort by created_at (waktu diinput) DESC → data terbaru yang diinput muncul dulu
        $metrics = $user->healthMetrics()
                        ->orderBy('created_at', 'desc')
                        ->get();

        // Statistik ringkas untuk header
        $totalSessions  = $metrics->count();
        $latestMetric   = $metrics->first();  // Metric terbaru yang diinput
        $oldestMetric   = $metrics->last();   // Metric terakhir/paling lama

        $weightLoss = null;
        if ($latestMetric && $oldestMetric && $totalSessions > 1) {
            // Bandingkan berat berdasarkan checked_at (tanggal check-up)
            $newestCheckDate = $metrics->sortByDesc('checked_at')->first();
            $oldestCheckDate = $metrics->sortBy('checked_at')->first();
            if ($newestCheckDate && $oldestCheckDate) {
                $weightLoss = round($oldestCheckDate->weight - $newestCheckDate->weight, 1);
            }
        }

        return view('member.history', compact(
            'user', 'metrics',
            'totalSessions', 'latestMetric', 'oldestMetric', 'weightLoss'
        ));
    }
}