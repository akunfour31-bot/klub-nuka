<?php

namespace App\Http\Controllers\Coach;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Member\ReportController;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class PdfController extends Controller
{
    /**
     * Coach generate PDF untuk member tertentu
     */
    public function generate(User $user): Response
    {
        abort_if($user->isCoach(), 404);

        // Sort by checked_at DESC (tanggal check-up terbaru dulu)
        // Secondary sort by created_at DESC untuk maintain newest-first saat tanggal sama
        $metricsDesc = $user->healthMetrics()
                            ->reorder()
                            ->orderBy('checked_at', 'desc')
                            ->orderBy('created_at', 'desc')
                            ->get();
        $metricsAsc  = $metricsDesc->reverse()->values();

        $latestMetric = $metricsDesc->first();
        $oldestMetric = $metricsDesc->last();

        $weightChange = null;
        if ($latestMetric && $oldestMetric && $metricsDesc->count() > 1) {
            $weightChange = round($oldestMetric->weight - $latestMetric->weight, 1);
        }

        $chartData = ReportController::buildChartData($metricsAsc);

        $pdf = Pdf::loadView('pdf.member-report', [
            'user'         => $user,
            'metricsDesc'  => $metricsDesc,
            'latestMetric' => $latestMetric,
            'oldestMetric' => $oldestMetric,
            'weightChange' => $weightChange,
            'chartData'    => $chartData,
            'generatedBy'  => 'Coach',
            'coachName'    => auth()->user()->name,
        ])->setPaper('A4', 'portrait');

        $filename = 'rapor-' . \Str::slug($user->name) . '-' .
                    now()->format('d-m-Y') . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Coach generate PDF untuk semua member
     */
    public function generateAll(): Response
    {
        $members = User::where('role', 'member')
                       ->with(['healthMetrics' => fn ($q) => $q->orderBy('checked_at', 'desc')])
                       ->orderBy('name')
                       ->get();

        $reports = $members->map(function (User $user) {
            $metricsDesc = $user->healthMetrics->values();
            $metricsAsc  = $metricsDesc->reverse()->values();

            $latestMetric = $metricsDesc->first();
            $oldestMetric = $metricsDesc->last();

            $weightChange = null;
            if ($latestMetric && $oldestMetric && $metricsDesc->count() > 1) {
                $weightChange = round($oldestMetric->weight - $latestMetric->weight, 1);
            }

            return [
                'user'         => $user,
                'metricsDesc'  => $metricsDesc,
                'latestMetric' => $latestMetric,
                'oldestMetric' => $oldestMetric,
                'weightChange' => $weightChange,
                'chartData'    => ReportController::buildChartData($metricsAsc),
            ];
        });

        $pdf = Pdf::loadView('pdf.all-members-report', [
            'reports'     => $reports,
            'generatedBy' => 'Coach',
            'coachName'   => auth()->user()->name,
        ])->setPaper('A4', 'portrait');

        $filename = 'rapor-semua-member-' . now()->format('d-m-Y') . '.pdf';

        return $pdf->download($filename);
    }
}