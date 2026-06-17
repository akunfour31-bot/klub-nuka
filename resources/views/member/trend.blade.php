@extends('layouts.dashboard')
@section('title', 'Tren Kesehatan — Klub Nuka')

@section('content')

{{-- ── HEADER ──────────────────────────────────────────── --}}
<div class="flex justify-between items-start mb-8">
    <div>
        <h1 class="font-display text-[30px] font-normal text-olive">
            Tren &amp; <em class="italic font-light">Analitik</em>
        </h1>
        <p class="text-[12.5px] text-stone font-light mt-1">
            Perkembangan kesehatan Anda secara menyeluruh
        </p>
    </div>
</div>

{{-- ── NO DATA ──────────────────────────────────────────── --}}
@if ($metricsAsc->count() < 2)
<div class="card py-14 text-center">
    <div class="w-14 h-14 border-2 border-cream-deep rounded-full
                flex items-center justify-center mx-auto mb-4">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
            <path d="M3 17L8 10l5 3.5L17 6l5 3"
                  stroke="#C9BFB3" stroke-width="1.5"
                  stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </div>
    <p class="font-display text-xl font-normal text-olive mb-2">
        Data belum cukup untuk analitik
    </p>
    <p class="text-sm text-stone font-light">
        Diperlukan minimal 2 sesi pengecekan untuk menampilkan tren.
    </p>
</div>

@else

{{-- ── 3 STAT CARDS ─────────────────────────────────────── --}}
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-3.5 mb-4 animate-stagger">

    {{-- Penurunan BB --}}
    @php $wlGood = $totalWeightLoss > 0; @endphp
    <div class="metric-card">
        <div class="flex justify-between items-start mb-4">
            <div class="w-9 h-9 rounded-[8px] flex items-center justify-center
                        {{ $wlGood ? 'bg-olive/[.08]' : 'bg-red-900/[.06]' }}">
                <svg width="17" height="17" viewBox="0 0 17 17" fill="none">
                    <path d="M3 12L6 8l3 2.5L12 5l4 2.5"
                          stroke="{{ $wlGood ? '#3D4A20' : '#8B2635' }}"
                          stroke-width="1.3" stroke-linecap="round"
                          stroke-linejoin="round"/>
                </svg>
            </div>
            <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full
                         {{ $wlGood ? 'bg-green-900/10 text-green-800' : 'bg-red-900/10 text-red-800' }}">
                {{ $wlGood ? 'Membaik' : 'Perlu Perhatian' }}
            </span>
        </div>
        <div class="text-[11px] text-stone font-medium mb-1.5">
            Total Penurunan BB
        </div>
        <div class="font-display text-[34px] font-semibold leading-none
                    {{ $wlGood ? 'text-olive' : 'text-red-800' }}">
            {{ $totalWeightLoss > 0 ? '−' : '+' }}{{ abs($totalWeightLoss) }}
            <sub class="text-sm font-normal">kg</sub>
        </div>
        <div class="text-[11.5px] text-stone mt-2 font-light">
            Dari {{ number_format($oldest->weight, 1) }} kg
            → {{ number_format($latest->weight, 1) }} kg
        </div>
    </div>

    {{-- Pengurangan Lemak --}}
    @php $frGood = $totalFatReduction !== null && $totalFatReduction > 0; @endphp
    <div class="metric-card">
        <div class="flex justify-between items-start mb-4">
            <div class="w-9 h-9 rounded-[8px] flex items-center justify-center
                        {{ $totalFatReduction === null ? 'bg-stone/[.08]' : ($frGood ? 'bg-olive/[.08]' : 'bg-red-900/[.06]') }}">
                <svg width="17" height="17" viewBox="0 0 17 17" fill="none">
                    <path d="M8.5 2C8.5 2 5 7 5 10.5a3.5 3.5 0 007 0C12 7 8.5 2 8.5 2Z"
                          stroke="{{ $frGood ? '#3D4A20' : '#8B2635' }}"
                          stroke-width="1.2" stroke-linejoin="round"/>
                </svg>
            </div>
            <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full
                         {{ $totalFatReduction === null
                             ? 'bg-stone/10 text-stone'
                             : ($frGood ? 'bg-green-900/10 text-green-800' : 'bg-red-900/10 text-red-800') }}">
                {{ $totalFatReduction === null ? 'Belum ada data' : ($frGood ? 'Membaik' : 'Perlu Perhatian') }}
            </span>
        </div>
        <div class="text-[11px] text-stone font-medium mb-1.5">
            Pengurangan Lemak
        </div>
        <div class="font-display text-[34px] font-semibold leading-none
                    {{ $frGood ? 'text-olive' : 'text-red-800' }}">
            @if ($totalFatReduction !== null)
                {{ $totalFatReduction > 0 ? '−' : '+' }}{{ abs($totalFatReduction) }}
                <sub class="text-sm font-normal">%</sub>
            @else
                <span class="text-stone text-2xl">—</span>
            @endif
        </div>
        <div class="text-[11.5px] text-stone mt-2 font-light">
            @if ($oldest->body_fat_percentage && $latest->body_fat_percentage)
                Dari {{ number_format($oldest->body_fat_percentage, 1) }}%
                → {{ number_format($latest->body_fat_percentage, 1) }}%
            @else
                Data % lemak belum lengkap
            @endif
        </div>
    </div>

    {{-- Peningkatan Otot --}}
    @php $mgGood = $totalMuscleGain !== null && $totalMuscleGain > 0; @endphp
    <div class="metric-card">
        <div class="flex justify-between items-start mb-4">
            <div class="w-9 h-9 rounded-[8px] flex items-center justify-center
                        {{ $totalMuscleGain === null ? 'bg-stone/[.08]' : ($mgGood ? 'bg-olive/[.08]' : 'bg-red-900/[.06]') }}">
                <svg width="17" height="17" viewBox="0 0 17 17" fill="none">
                    <path d="M3 12 L6 7 L9 9.5 L12 5 L15 7"
                          stroke="{{ $mgGood ? '#2D6A4F' : '#8B2635' }}"
                          stroke-width="1.3" stroke-linecap="round"
                          stroke-linejoin="round"/>
                </svg>
            </div>
            <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full
                         {{ $totalMuscleGain === null
                             ? 'bg-stone/10 text-stone'
                             : ($mgGood ? 'bg-green-900/10 text-green-800' : 'bg-red-900/10 text-red-800') }}">
                {{ $totalMuscleGain === null ? 'Belum ada data' : ($mgGood ? 'Membaik' : 'Perlu Perhatian') }}
            </span>
        </div>
        <div class="text-[11px] text-stone font-medium mb-1.5">
            Peningkatan Otot
        </div>
        <div class="font-display text-[34px] font-semibold leading-none
                    {{ $mgGood ? 'text-olive' : 'text-red-800' }}">
            @if ($totalMuscleGain !== null)
                {{ $totalMuscleGain >= 0 ? '+' : '−' }}{{ abs($totalMuscleGain) }}
                <sub class="text-sm font-normal">kg</sub>
            @else
                <span class="text-stone text-2xl">—</span>
            @endif
        </div>
        <div class="text-[11.5px] text-stone mt-2 font-light">
            @if ($oldest->muscle_mass && $latest->muscle_mass)
                Dari {{ number_format($oldest->muscle_mass, 1) }} kg
                → {{ number_format($latest->muscle_mass, 1) }} kg
            @else
                Data massa otot belum lengkap
            @endif
        </div>
    </div>

</div>

{{-- ── CHART UTAMA (Weight + Fat %) ─────────────────────── --}}
<div class="card mb-4">
    <div class="flex flex-col gap-3 sm:flex-row sm:justify-between sm:items-center mb-6">
        <div>
            <div class="text-[14.5px] font-semibold text-olive">
                Riwayat Berat Badan &amp; % Lemak
            </div>
            <div class="text-[11.5px] text-stone font-light mt-0.5">
                {{ $metricsAsc->count() }} sesi pengecekan tercatat
            </div>
        </div>
        <div class="flex flex-wrap gap-3">
            <div class="flex items-center gap-2 text-[11.5px] text-stone font-light">
                <div class="w-5 h-[2px] bg-olive rounded"></div> Berat (kg)
            </div>
            <div class="flex items-center gap-2 text-[11.5px] text-stone font-light">
                <div class="w-5 border-t-[1.8px] border-dashed"
                     style="border-color:#8B2635"></div> % Lemak
            </div>
        </div>
    </div>
    <div style="height:220px;">
        <canvas id="mainChart"></canvas>
    </div>
</div>

{{-- ── DUA MINI CHART ───────────────────────────────────── --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">

    <div class="card">
        <div class="text-[14px] font-semibold text-olive mb-1">
            Tren % Lemak Tubuh
        </div>
        <div class="text-[11.5px] text-stone font-light mb-4">
            Semakin turun semakin baik
        </div>
        <div style="height:140px;">
            <canvas id="fatChart"></canvas>
        </div>
    </div>

    <div class="card">
        <div class="text-[14px] font-semibold text-olive mb-1">
            Tren Massa Otot
        </div>
        <div class="text-[11.5px] text-stone font-light mb-4">
            Semakin naik semakin baik
        </div>
        <div style="height:140px;">
            <canvas id="muscleChart"></canvas>
        </div>
    </div>

</div>

{{-- ── RINGKASAN SESI ───────────────────────────────────── --}}
<div class="card">
    <div class="text-[14.5px] font-semibold text-olive mb-5">
        Ringkasan Per Sesi
    </div>
    <div class="responsive-table overflow-x-auto">
        <table class="w-full min-w-full">
        <thead>
            <tr>
                @foreach (['Sesi', 'Tanggal', 'Berat (kg)', 'Perubahan', 'BMI', 'Status'] as $h)
                <th class="text-left text-[9.5px] font-bold uppercase
                           tracking-[.09em] text-stone px-3 py-2
                           bg-cream-dark first:rounded-l-lg last:rounded-r-lg">
                    {{ $h }}
                </th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($metricsDesc as $i => $metric)
            @php
                $next = $metricsDesc->get($i + 1);
                $diff = $next ? round($metric->weight - $next->weight, 1) : null;
            @endphp
            <tr class="border-t border-cream-deep">
                <td data-title="Sesi" class="px-3 py-3 text-[12.5px] text-stone font-light">
                    #{{ $metricsDesc->count() - $i }}
                </td>
                <td data-title="Tanggal" class="px-3 py-3 text-[12.5px]
                           {{ $i === 0 ? 'font-medium text-olive' : 'font-light' }}">
                    {{ $metric->checked_at->format('d M Y') }}
                </td>
                <td data-title="Berat" class="px-3 py-3 text-[12.5px] font-medium">
                    {{ number_format($metric->weight, 1) }}
                </td>
                <td data-title="Perubahan" class="px-3 py-3 text-[12.5px] font-semibold">
                    @if ($diff !== null)
                        <span class="{{ $diff <= 0 ? 'text-green-700' : 'text-red-700' }}">
                            {{ $diff <= 0 ? '↓' : '↑' }} {{ abs($diff) }} kg
                        </span>
                    @else
                        <span class="text-stone font-light">Sesi pertama</span>
                    @endif
                </td>
                <td data-title="BMI" class="px-3 py-3 text-[12.5px] font-light">
                    {{ $metric->bmi ?? '—' }}
                </td>
                <td data-title="Status" class="px-3 py-3">
                    @if ($metric->bmi_status)
                        <span class="chip chip-{{ $metric->bmi_status_color }} text-[11px]">
                            {{ $metric->bmi_status_label }}
                        </span>
                    @else
                        <span class="text-stone text-xs">—</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endif {{-- end ada data --}}

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const labels     = @json($chartLabels);
    const weights    = @json($weightData);
    const fats       = @json($fatData);
    const muscles    = @json($muscleData);

    // ── Shared config ─────────────────────────────────────
    const baseScaleX = {
        grid:   { color: '#E3DBD0' },
        ticks:  { font: { family: 'Outfit', size: 10 }, color: '#9E9E8C' },
        border: { display: false },
    };
    const baseTooltip = {
        backgroundColor: '#FAF7F2',
        titleColor: '#3D4A20',
        bodyColor:  '#6B6B5A',
        borderColor: '#E3DBD0',
        borderWidth: 1,
        padding: 10,
        titleFont: { family: 'Outfit', weight: '600', size: 11 },
        bodyFont:  { family: 'Outfit', weight: '300', size: 11 },
    };

    // ── Helper: buat line dataset ─────────────────────────
    function lineDS(data, color, dashed = false, yId = 'y') {
        return {
            data,
            borderColor: color,
            backgroundColor: dashed ? 'transparent' : color + '12',
            borderWidth: dashed ? 1.8 : 2,
            borderDash: dashed ? [5, 4] : [],
            pointBackgroundColor: color,
            pointBorderColor: '#FAF7F2',
            pointBorderWidth: 2,
            pointRadius: 3.5,
            fill: !dashed,
            tension: 0.35,
            spanGaps: true,
            yAxisID: yId,
        };
    }

    // ── Chart Utama (Weight + Fat) ─────────────────────────
    const mainCtx = document.getElementById('mainChart');
    let mainChart;
    if (mainCtx) {
        mainChart = new Chart(mainCtx, {
            type: 'line',
            data: {
                labels,
                datasets: [
                    { ...lineDS(weights, '#3D4A20', false, 'yW'), label: 'Berat (kg)' },
                    { ...lineDS(fats, '#8B2635', true, 'yF'),     label: '% Lemak' },
                ],
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false }, tooltip: baseTooltip },
                scales: {
                    x:  { ...baseScaleX },
                    yW: {
                        position: 'left',
                        grid: { color: '#E3DBD0' },
                        ticks: { ...baseScaleX.ticks, callback: v => v + ' kg' },
                        border: { display: false },
                    },
                    yF: {
                        position: 'right',
                        grid: { drawOnChartArea: false },
                        ticks: { ...baseScaleX.ticks, callback: v => v + '%' },
                        border: { display: false },
                    },
                },
            },
        });
    }

    // ── Mini Chart: Lemak ─────────────────────────────────
    const fatCtx = document.getElementById('fatChart');
    if (fatCtx) {
        new Chart(fatCtx, {
            type: 'line',
            data: {
                labels,
                datasets: [{ ...lineDS(fats, '#8B2635', false), label: '% Lemak' }],
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false }, tooltip: baseTooltip },
                scales: {
                    x:  { ...baseScaleX },
                    y:  {
                        grid: { color: '#E3DBD0' },
                        ticks: { ...baseScaleX.ticks, callback: v => v + '%' },
                        border: { display: false },
                    },
                },
            },
        });
    }

    // ── Mini Chart: Otot ──────────────────────────────────
    const muscleCtx = document.getElementById('muscleChart');
    if (muscleCtx) {
        new Chart(muscleCtx, {
            type: 'line',
            data: {
                labels,
                datasets: [{ ...lineDS(muscles, '#2D6A4F', false), label: 'Massa Otot' }],
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false }, tooltip: baseTooltip },
                scales: {
                    x:  { ...baseScaleX },
                    y:  {
                        grid: { color: '#E3DBD0' },
                        ticks: { ...baseScaleX.ticks, callback: v => v + ' kg' },
                        border: { display: false },
                    },
                },
            },
        });
    }

    // ── Filter periode ────────────────────────────────────
    const allLabels  = [...labels];
    const allWeights = [...weights];
    const allFats    = [...fats];
});
</script>
@endpush