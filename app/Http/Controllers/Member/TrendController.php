<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class TrendController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        // Ambil semua metrics (relasi sudah sort by created_at DESC)
        $metrics = $user->healthMetrics()->get();
        
        // Untuk view & chart, urutkan berdasarkan checked_at ASC (tanggal check-up)
        // Secondary sort by created_at ASC untuk maintain timeline saat tanggal sama
        $metricsAsc = $metrics->sort(function($a, $b) {
            $dateCompare = $a->checked_at->timestamp <=> $b->checked_at->timestamp;
            return $dateCompare !== 0 
                ? $dateCompare 
                : $a->created_at->timestamp <=> $b->created_at->timestamp;
        })->values();
        $metricsDesc = $metricsAsc->reverse()->values();

        // latest = newest checked_at, oldest = oldest checked_at
        $latest = $metricsDesc->first();
        $oldest = $metricsAsc->first();

        // ── Statistik keseluruhan (dari awal bergabung) ───────
        $totalWeightLoss   = null;
        $totalFatReduction = null;
        $totalMuscleGain   = null;
        $totalSessions     = $metrics->count();

        if ($latest && $oldest && $totalSessions > 1) {
            $totalWeightLoss = round($oldest->weight - $latest->weight, 1);

            if ($oldest->body_fat_percentage && $latest->body_fat_percentage) {
                $totalFatReduction = round(
                    $oldest->body_fat_percentage - $latest->body_fat_percentage, 1
                );
            }
            if ($oldest->muscle_mass && $latest->muscle_mass) {
                $totalMuscleGain = round(
                    $latest->muscle_mass - $oldest->muscle_mass, 1
                );
            }
        }

        // ── Data untuk Chart.js (sorted by checked_at ASC untuk timeline) ──
        $chartLabels = $metricsAsc
            ->map(fn($m) => $m->checked_at->format('d M'))
            ->values()->toArray();

        $weightData = $metricsAsc
            ->map(fn($m) => (float) $m->weight)
            ->values()->toArray();

        $fatData = $metricsAsc
            ->map(fn($m) => $m->body_fat_percentage
                ? (float) $m->body_fat_percentage : null)
            ->values()->toArray();

        $muscleData = $metricsAsc
            ->map(fn($m) => $m->muscle_mass
                ? (float) $m->muscle_mass : null)
            ->values()->toArray();

        $waterData = $metricsAsc
            ->map(fn($m) => $m->water_percentage
                ? (float) $m->water_percentage : null)
            ->values()->toArray();

        return view('member.trend', compact(
            'user', 'metricsAsc', 'metricsDesc',
            'latest', 'oldest', 'totalSessions',
            'totalWeightLoss', 'totalFatReduction', 'totalMuscleGain',
            'chartLabels', 'weightData', 'fatData', 'muscleData', 'waterData'
        ));
    }
}