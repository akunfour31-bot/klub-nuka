<?php

namespace App\Http\Controllers\Coach;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\HealthMetric;
use Carbon\Carbon;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        // Ambil semua member beserta SEMUA health metrics-nya
        // Sort by checked_at DESC (tanggal check-up terbaru dulu)
        $members = User::where('role', 'member')
                       ->with(['healthMetrics' => fn($q) => $q->orderBy('checked_at', 'desc')])
                       ->orderBy('name')
                       ->get();

        $totalMembers    = $members->count();
        $membersWithData = $members->filter(fn($m) => $m->healthMetrics->isNotEmpty());

        // ── Rata-rata metrik dari data terkini ─────────────
        $avgBmi    = null;
        $avgWeight = null;
        if ($membersWithData->count() > 0) {
            $avgBmi    = round(
                $membersWithData->avg(fn($m) => $m->healthMetrics->first()?->bmi), 1
            );
            $avgWeight = round(
                $membersWithData->avg(fn($m) => $m->healthMetrics->first()?->weight), 1
            );
        }

        // ── Distribusi status BMI ───────────────────────────
        $bmiDist = ['normal' => 0, 'overweight' => 0,
                    'obesitas' => 0, 'kurus' => 0, 'no_data' => 0];

        foreach ($members as $m) {
            $last  = $m->healthMetrics->first();  // First = most recent (DESC ordered)
            $key   = $last?->bmi_status ?? 'no_data';
            $bmiDist[$key] = ($bmiDist[$key] ?? 0) + 1;
        }

        // ── Member overdue (> 7 hari) ───────────────────────
        $overdueMembers = $members->filter(function ($m) {
            $last = $m->healthMetrics->first();  // First = most recent
            if (! $last) return true;
            return Carbon::parse($last->checked_at)->diffInDays(now()) > 7;
        });

        // ── Timbang minggu ini ──────────────────────────────
        $checkedThisWeek = $members->filter(function ($m) {
            $last = $m->healthMetrics->first();  // First = most recent
            if (! $last) return false;
            return Carbon::parse($last->checked_at)->gte(now()->startOfWeek());
        })->count();

        // ── Top Performers (penurunan BB terbesar) ──────────
        $topPerformers = $members
            ->filter(fn($m) => $m->healthMetrics->count() >= 2)
            ->map(function ($m) {
                $newest = $m->healthMetrics->first();   // Most recent (first in DESC order)
                $oldest = $m->healthMetrics->last();    // Oldest (last in DESC order)
                return [
                    'name'       => $m->name,
                    'initials'   => $m->initials,
                    'weightLoss' => round($oldest->weight - $newest->weight, 1),
                    'sessions'   => $m->healthMetrics->count(),
                    'latestBmi'  => $newest->bmi,
                    'bmiStatus'  => $newest->bmi_status_label ?? '—',
                    'bmiColor'   => $newest->bmi_status_color ?? 'chip-yellow',
                ];
            })
            ->filter(fn($d) => $d['weightLoss'] > 0)
            ->sortByDesc('weightLoss')
            ->take(5)
            ->values();

        // ── Aktivitas terbaru (10 check-in terakhir) ────────
        // Sort only by checked_at DESC to get latest check-up dates
        $recentActivity = HealthMetric::with('user')
            ->orderBy('checked_at', 'desc')
            ->take(10)
            ->get();

        return view('coach.report.index', compact(
            'members', 'totalMembers', 'membersWithData',
            'avgBmi', 'avgWeight',
            'bmiDist', 'overdueMembers', 'checkedThisWeek',
            'topPerformers', 'recentActivity'
        ));
    }
}