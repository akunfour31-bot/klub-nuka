<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        // ── Ambil data metrics (terbaru dulu) ──────────────────
        $metricsDesc = $user->healthMetrics()
                            ->get()
                            ->values();

        $latestMetric   = $metricsDesc->first();
        $previousMetric = $metricsDesc->get(1);

        // ── Perubahan berat badan ─────────────────────────────
        $weightChange = null;
        $weightTrend  = null;
        if ($latestMetric && $previousMetric) {
            $weightChange = round($latestMetric->weight - $previousMetric->weight, 1);
            $weightTrend  = match(true) {
                $weightChange < 0 => 'down',
                $weightChange > 0 => 'up',
                default           => 'same',
            };
        }

        // ── Posisi indikator BMI pada skala (0–100%) ──────────
        $bmiPointerPct = 0;
        if ($latestMetric?->bmi) {
            $bmi = (float) $latestMetric->bmi;
            $bmiPointerPct = match(true) {
                $bmi <= 18.5 => ($bmi / 18.5) * 25,
                $bmi <= 22.9 => 25 + (($bmi - 18.5) / 4.4) * 25,
                $bmi <= 27.4 => 50 + (($bmi - 22.9) / 4.5) * 25,
                default      => min(75 + (($bmi - 27.4) / 10) * 25, 97),
            };
        }

        // ── Data untuk Chart.js (diurutkan berdasarkan checked_at oldest→newest) ──
        // Sort by checked_at (tanggal check-up) untuk visualisasi timeline yang tepat
        // Secondary sort by created_at ASC untuk maintain timeline saat tanggal sama
        $metricsForChart = $metricsDesc->sort(function($a, $b) {
            $dateCompare = $a->checked_at->timestamp <=> $b->checked_at->timestamp;
            return $dateCompare !== 0 
                ? $dateCompare 
                : $a->created_at->timestamp <=> $b->created_at->timestamp;
        })->values();
        
        $chartLabels = $metricsForChart
            ->map(fn($m) => $m->checked_at->format('d M'))
            ->values()->toArray();

        $weightData = $metricsForChart
            ->map(fn($m) => (float) $m->weight)
            ->values()->toArray();

        $fatData = $metricsForChart
            ->map(fn($m) => $m->body_fat_percentage
                ? (float) $m->body_fat_percentage
                : null)
            ->values()->toArray();

        // ── Motivasi harian berdasarkan hari ──────────────────
        $quotes = [
            '"Setiap langkah kecil adalah kemajuan besar dalam perjalanan sehat Anda."',
            '"Tubuh sehat dimulai dari keputusan kecil yang konsisten setiap hari."',
            '"Anda lebih kuat dari yang Anda pikirkan. Teruslah bergerak!"',
            '"Progress, bukan perfection. Fokus pada perbaikan kecil setiap minggu."',
            '"Kesehatan terbaik Anda sedang menunggu di ujung perjalanan ini."',
            '"Setiap sesi timbang adalah bukti komitmen Anda pada diri sendiri."',
            '"Jaga tubuh Anda — satu-satunya tempat di mana Anda harus hidup."',
        ];
        $motivationQuote = $quotes[now()->dayOfWeek];

        return view('member.dashboard', compact(
            'user',
            'latestMetric',
            'previousMetric',
            'metricsDesc',
            'weightChange',
            'weightTrend',
            'bmiPointerPct',
            'chartLabels',
            'weightData',
            'fatData',
            'motivationQuote'
        ));
    }
}