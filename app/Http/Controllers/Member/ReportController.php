<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Halaman daftar rapor (view biasa)
     */
    public function index(): View
    {
        $user    = auth()->user();
        $metrics = $user->healthMetrics()
                        ->orderBy('checked_at', 'desc')
                        ->get();

        return view('member.report', compact('user', 'metrics'));
    }

    /**
     * Generate & download PDF rapor
     */
    public function generate(): Response
    {
        $user        = auth()->user();
        $metricsDesc = $user->healthMetrics()
                            ->orderBy('checked_at', 'desc')
                            ->get();
        $metricsAsc  = $metricsDesc->reverse()->values();

        $latestMetric  = $metricsDesc->first();
        $oldestMetric  = $metricsDesc->last();

        $weightChange = null;
        if ($latestMetric && $oldestMetric && $metricsDesc->count() > 1) {
            $weightChange = round($oldestMetric->weight - $latestMetric->weight, 1);
        }

        $chartData = $this->buildChartData($metricsAsc);

        $pdf = Pdf::loadView('pdf.member-report', [
            'user'          => $user,
            'metricsDesc'   => $metricsDesc,
            'latestMetric'  => $latestMetric,
            'oldestMetric'  => $oldestMetric,
            'weightChange'  => $weightChange,
            'chartData'     => $chartData,
            'generatedBy'   => 'Member',
        ])->setPaper('A4', 'portrait');

        $filename = 'rapor-' . \Str::slug($user->name) . '-' .
                    now()->format('d-m-Y') . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Bangun data koordinat SVG untuk grafik berat badan
     */
    public static function buildChartData($metricsAsc): array
    {
        if ($metricsAsc->isEmpty()) {
            return [
                'points'    => [],
                'linePath'  => '',
                'areaPath'  => '',
                'gridLines' => [],
                'chartW'    => 500,
                'chartH'    => 130,
                'plotB'     => 100,
            ];
        }

        // Dimensi area chart
        $chartW  = 500;
        $chartH  = 130; // total SVG height
        $pLeft   = 40;  // padding left (untuk Y label)
        $pRight  = 10;
        $pTop    = 12;
        $plotB   = 100; // Y koordinat garis bawah plot

        $plotW   = $chartW - $pLeft - $pRight;
        $plotHt  = $plotB - $pTop;

        // Rentang weight dengan padding atas/bawah
        $weights = $metricsAsc->map(fn($m) => (float)$m->weight);
        $rawMax  = $weights->max();
        $rawMin  = $weights->min();
        $pad     = max(($rawMax - $rawMin) * 0.15, 1.5);
        $maxW    = ceil($rawMax + $pad);
        $minW    = max(floor($rawMin - $pad), 0);
        $yRange  = max($maxW - $minW, 1);

        $count  = $metricsAsc->count();

        $points = $metricsAsc->map(function ($m, $i) use (
            $count, $pLeft, $chartW, $pRight, $pTop, $plotB, $minW, $yRange
        ) {
            $x = $count > 1
                ? $pLeft + ($i / ($count - 1)) * ($chartW - $pLeft - $pRight)
                : ($chartW / 2);
            $y = $plotB - (((float)$m->weight - $minW) / $yRange) * ($plotB - $pTop);
            return [
                'x'     => round($x, 1),
                'y'     => round($y, 1),
                'label' => number_format($m->weight, 1),
                'date'  => $m->checked_at->format('d M'),
            ];
        })->values()->toArray();

        // SVG path: garis & area fill
        $linePath = '';
        foreach ($points as $i => $p) {
            $linePath .= ($i === 0 ? "M {$p['x']},{$p['y']}" : " L {$p['x']},{$p['y']}");
        }

        $first    = $points[0];
        $last     = end($points);
        $areaPath = "M {$first['x']},{$plotB} {$linePath} L {$last['x']},{$plotB} Z";

        // Grid lines horizontal (4 garis)
        $gridLines = [];
        for ($i = 0; $i <= 4; $i++) {
            $w     = $minW + ($yRange * $i / 4);
            $yPos  = $plotB - ($plotHt * $i / 4);
            $gridLines[] = [
                'y'     => round($yPos, 1),
                'label' => number_format($w, 0),
            ];
        }

        return compact(
            'points', 'linePath', 'areaPath',
            'gridLines', 'chartW', 'chartH', 'plotB',
            'pLeft', 'maxW', 'minW'
        );
    }
}