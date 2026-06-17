@extends('layouts.dashboard')

@section('title', 'Dashboard — Klub Nuka')

@section('content')

{{-- ════════════════════════════════════════════════════
     TOPBAR
════════════════════════════════════════════════════ --}}
<div class="flex justify-between items-start mb-8">
    <div>
        <h1 class="font-display text-[30px] font-normal text-olive leading-tight">
            Halo, <em class="italic font-light">{{ explode(' ', $user->name)[0] }}</em>
        </h1>
        <p class="text-[12.5px] text-stone font-light mt-1">
            {{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM YYYY') }}
            &mdash; Tetap semangat hari ini!
        </p>
    </div>
</div>

{{-- ════════════════════════════════════════════════════
     STATE: BELUM ADA DATA
════════════════════════════════════════════════════ --}}
@if (! $latestMetric)
<div class="card animate-fade-in">
    <x-empty-state 
        icon="chart"
        title="Belum ada data pengecekan"
        description="Hubungi Coach Anda untuk menjadwalkan sesi timbang pertama. Data kesehatan Anda akan muncul di sini setelah pengecekan dilakukan."
    />
</div>

{{-- ════════════════════════════════════════════════════
     STATE: ADA DATA — TAMPILAN PENUH
════════════════════════════════════════════════════ --}}
@else

{{-- ── 4 METRIC CARDS ──────────────────────────────── --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3.5 mb-4 animate-stagger">

    {{-- Berat Badan (featured / dark) --}}
    <div class="bg-olive rounded-xl p-5 relative overflow-hidden transition-smooth hover-lift">
        <div class="absolute -top-8 -right-8 w-24 h-24 bg-white/[.04] rounded-full"></div>
        <div class="flex justify-between items-start mb-4">
            <div class="w-9 h-9 bg-white/[.12] rounded-[8px] flex items-center justify-center">
                <svg width="17" height="17" viewBox="0 0 17 17" fill="none">
                    <path d="M3 13h3V7H3zM7 9h3v4H7zM11 5h3v8h-3z"
                          stroke="rgba(255,255,255,.7)" stroke-width="1.2"
                          stroke-linejoin="round"/>
                </svg>
            </div>
            @if ($weightChange !== null)
                <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full
                             bg-white/[.14] text-white/80">
                    @if ($weightTrend === 'down') ↓ @elseif($weightTrend === 'up') ↑ @endif
                    {{ abs($weightChange) }} kg
                </span>
            @endif
        </div>
        <div class="text-[11px] font-medium text-white/50 mb-1.5">Berat Badan</div>
        <div class="font-display text-[34px] font-semibold text-white leading-none">
            {{ number_format($latestMetric->weight, 1) }}
            <sub class="text-sm font-normal">kg</sub>
        </div>
        <div class="text-[11.5px] text-white/40 mt-1.5 font-light">
            @if ($previousMetric)
                vs minggu lalu: {{ number_format($previousMetric->weight, 1) }} kg
            @else
                Data pengecekan pertama
            @endif
        </div>
    </div>

    {{-- BMI --}}
    <div class="metric-card transition-smooth hover-lift">
        <div class="flex justify-between items-start mb-4">
            <div class="w-9 h-9 bg-olive/[.08] rounded-[8px] flex items-center justify-center">
                <svg width="17" height="17" viewBox="0 0 17 17" fill="none">
                    <circle cx="8.5" cy="8.5" r="5.5" stroke="#3D4A20" stroke-width="1.2"/>
                    <path d="M5.5 8.5l2 2 4-4" stroke="#5C6E2E" stroke-width="1.2"
                          stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            @if ($latestMetric->bmi_status)
                <span class="chip chip-{{ $latestMetric->bmi_status === 'normal' ? 'green' : ($latestMetric->bmi_status === 'obesitas' ? 'red' : 'yellow') }}
                             text-[11px]">
                    {{ $latestMetric->bmi_status_label }}
                </span>
            @endif
        </div>
        <div class="text-[11px] font-medium text-stone mb-1.5">BMI Saat Ini</div>
        <div class="font-display text-[34px] font-semibold text-olive leading-none">
            {{ $latestMetric->bmi ?? '—' }}
        </div>
        <div class="text-[11.5px] text-stone mt-1.5 font-light">
            Kisaran sehat 18.5 – 22.9
        </div>
    </div>

    {{-- BMR --}}
    <div class="metric-card transition-smooth hover-lift">
        <div class="flex justify-between items-start mb-4">
            <div class="w-9 h-9 bg-gold/[.1] rounded-[8px] flex items-center justify-center">
                <svg width="17" height="17" viewBox="0 0 17 17" fill="none">
                    <path d="M8.5 2C8.5 2 5 7.5 5 11a3.5 3.5 0 007 0C12 7.5 8.5 2 8.5 2Z"
                          stroke="#B8966E" stroke-width="1.2" stroke-linejoin="round"/>
                </svg>
            </div>
            <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full
                         bg-stone/10 text-stone">Stabil</span>
        </div>
        <div class="text-[11px] font-medium text-stone mb-1.5">BMR Harian</div>
        <div class="font-display text-[34px] font-semibold text-olive leading-none">
            {{ $latestMetric->bmr ? number_format($latestMetric->bmr, 0, ',', '.') : '—' }}
            <sub class="text-sm font-normal">kkal</sub>
        </div>
        <div class="text-[11.5px] text-stone mt-1.5 font-light">
            Kebutuhan kalori dasar
        </div>
    </div>

    {{-- Kadar Air --}}
    <div class="metric-card transition-smooth hover-lift">
        <div class="flex justify-between items-start mb-4">
            <div class="w-9 h-9 rounded-[8px] flex items-center justify-center"
                 style="background:rgba(45,106,79,.08);">
                <svg width="17" height="17" viewBox="0 0 17 17" fill="none">
                    <path d="M8.5 3C8.5 3 5.5 7.5 5.5 10.5a3 3 0 006 0C11.5 7.5 8.5 3 8.5 3Z"
                          stroke="#2D6A4F" stroke-width="1.2"/>
                    <path d="M7 11a1.5 1.5 0 003 0"
                          stroke="#2D6A4F" stroke-width="1.1" stroke-linecap="round"/>
                </svg>
            </div>
            @if ($latestMetric->water_percentage)
                <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full
                             bg-green-900/10 text-green-800">Baik</span>
            @endif
        </div>
        <div class="text-[11px] font-medium text-stone mb-1.5">Kadar Air Tubuh</div>
        <div class="font-display text-[34px] font-semibold text-olive leading-none">
            {{ $latestMetric->water_percentage
                ? number_format($latestMetric->water_percentage, 1)
                : '—' }}
            <sub class="text-sm font-normal">%</sub>
        </div>
        <div class="text-[11.5px] text-stone mt-1.5 font-light">
            @if ($latestMetric->water_percentage)
                @if ($latestMetric->water_percentage >= 50) Terhidrasi dengan baik
                @else Perlu lebih banyak air @endif
            @else Belum ada data @endif
        </div>
    </div>

</div>

{{-- ── CHART + BMI + MOTIVASI ───────────────────────── --}}
<div class="grid grid-cols-1 xl:grid-cols-[1.7fr_1fr] gap-4 mb-4">

    {{-- Chart Panel --}}
    <div class="card">
        <div class="flex justify-between items-start mb-6">
            <div>
                <div class="text-[14.5px] font-semibold text-olive">
                    Tren Berat Badan &amp; % Lemak
                </div>
                <div class="text-[11.5px] text-stone font-light mt-0.5">
                    Seluruh riwayat pengecekan
                </div>
            </div>
            <div class="flex gap-1 bg-cream-dark p-0.5 rounded-[8px]">
                <button class="pill active" onclick="filterChart('all',this)">Semua</button>
                <button class="pill" onclick="filterChart('3',this)">3B</button>
                <button class="pill" onclick="filterChart('6',this)">6B</button>
            </div>
        </div>

        {{-- Canvas Chart.js --}}
        <div class="relative" style="height: 200px;">
            <canvas id="healthChart"></canvas>
        </div>

        {{-- Legend --}}
        <div class="flex gap-5 mt-3">
            <div class="flex items-center gap-2 text-[11.5px] text-stone font-light">
                <div class="w-5 h-[2px] rounded bg-olive"></div>
                Berat Badan (kg)
            </div>
            <div class="flex items-center gap-2 text-[11.5px] text-stone font-light">
                <div class="w-5 border-t-2 border-dashed"
                     style="border-color:#8B2635;"></div>
                % Lemak Tubuh
            </div>
        </div>
    </div>

    {{-- BMI + Motivasi --}}
    <div class="flex flex-col gap-3.5">

        {{-- BMI Status Panel --}}
        <div class="card flex-1">
            <div class="text-[14.5px] font-semibold text-olive mb-3">Status BMI</div>

            {{-- Angka besar --}}
            <div class="font-display font-semibold text-[42px] md:text-[58px] leading-none text-center mb-2"
                 style="color: {{ match($latestMetric->bmi_status) {
                     'normal'     => '#2D6A4F',
                     'kurus'      => '#2C6E9E',
                     'overweight' => '#B57A2D',
                     'obesitas'   => '#8B2635',
                     default      => '#3D4A20'
                 } }};">
                {{ $latestMetric->bmi ?? '—' }}
            </div>

            {{-- Badge status --}}
            <div class="flex justify-center mb-4">
                <span class="chip chip-{{ match($latestMetric->bmi_status) {
                    'normal'     => 'green',
                    'kurus'      => 'blue',
                    'overweight' => 'yellow',
                    'obesitas'   => 'red',
                    default      => 'yellow'
                } }} px-5 py-1 text-xs">
                    {{ $latestMetric->bmi_status_label ?? '—' }}
                </span>
            </div>

            {{-- Skala BMI --}}
            <div class="relative mb-1">
                {{-- Pointer --}}
                <div class="flex mb-1" style="padding-left: {{ $bmiPointerPct }}%;">
                    <div class="w-[1.5px] h-2 bg-olive rounded-sm"></div>
                </div>
                {{-- Bar skala --}}
                <div class="flex gap-[2px] h-[5px] rounded-full overflow-hidden">
                    <div class="flex-1 rounded-sm" style="background:#5B8DB0;"></div>
                    <div class="flex-[1.2] rounded-sm" style="background:#8A9E52;"></div>
                    <div class="flex-1 rounded-sm" style="background:#B8966E;"></div>
                    <div class="flex-[.8] rounded-sm" style="background:#C0392B;"></div>
                </div>
                {{-- Label --}}
                <div class="flex justify-between text-[9.5px] text-stone mt-1">
                    <span>Kurus</span>
                    <span>Normal</span>
                    <span>Lebih</span>
                    <span>Obese</span>
                </div>
            </div>
        </div>

        {{-- Motivasi --}}
        <div class="rounded-xl p-5 border border-olive/[.1]"
             style="background: linear-gradient(128deg, #EFF4E0 0%, #E8F0D4 100%);">
            <div class="text-[9.5px] font-bold tracking-[.1em] uppercase
                        text-olive-mid mb-2.5">
                Motivasi Hari Ini
            </div>
            <div class="font-display text-[16px] italic font-normal text-olive
                        leading-relaxed mb-2.5">
                {{ $motivationQuote }}
            </div>
            <div class="text-[11px] font-semibold tracking-wide text-olive-soft">
                &mdash; Coach Nuka
            </div>
        </div>

    </div>
</div>

{{-- ── RIWAYAT + KOMPOSISI ──────────────────────────── --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">

    {{-- Tabel Riwayat --}}
    <div class="card overflow-x-auto">
        <div class="flex justify-between items-center mb-5">
            <div class="text-[14.5px] font-semibold text-olive">Riwayat Pengecekan</div>
            <span class="text-[11.5px] text-stone font-light">
                {{ $metricsDesc->count() }} sesi tercatat
            </span>
        </div>

        <table class="w-full min-w-[560px]">
            <thead>
                <tr>
                    <th class="text-left text-[10px] font-bold uppercase tracking-[.08em]
                               text-stone py-2 px-3 bg-cream-dark rounded-md">Tanggal</th>
                    <th class="text-left text-[10px] font-bold uppercase tracking-[.08em]
                               text-stone py-2 px-3 bg-cream-dark">Berat</th>
                    <th class="text-left text-[10px] font-bold uppercase tracking-[.08em]
                               text-stone py-2 px-3 bg-cream-dark">Lemak %</th>
                    <th class="text-left text-[10px] font-bold uppercase tracking-[.08em]
                               text-stone py-2 px-3 bg-cream-dark rounded-md">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($metricsDesc->take(6) as $metric)
                <tr class="border-t border-cream-deep">
                    <td class="py-3 px-3 text-[13px] font-light
                               @if($loop->first) font-medium text-olive @endif">
                        {{ $metric->checked_at->format('d M Y') }}
                    </td>
                    <td class="py-3 px-3 text-[13px] font-light">
                        {{ number_format($metric->weight, 1) }} kg
                    </td>
                    <td class="py-3 px-3 text-[13px] font-light">
                        {{ $metric->body_fat_percentage
                            ? number_format($metric->body_fat_percentage, 1) . '%'
                            : '—' }}
                    </td>
                    <td class="py-3 px-3">
                        @if ($metric->bmi_status)
                            <span class="chip chip-{{ $metric->bmi_status_color }}">
                                {{ $metric->bmi_status_label }}
                            </span>
                        @else
                            <span class="text-stone text-xs">—</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="py-6 text-center text-stone text-sm font-light">
                        Belum ada data
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Komposisi Tubuh --}}
    <div class="card">
        <div class="flex justify-between items-center mb-5">
            <div class="text-[14.5px] font-semibold text-olive">Komposisi Tubuh</div>
            <span class="text-[11.5px] text-stone font-light">
                {{ $latestMetric->checked_at->format('d M Y') }}
            </span>
        </div>

        @php
        $compositions = [
            [
                'label'   => 'Massa Otot',
                'value'   => $latestMetric->muscle_mass,
                'unit'    => 'kg',
                'pct'     => $latestMetric->muscle_mass
                                ? min(($latestMetric->muscle_mass / 60) * 100, 100)
                                : 0,
                'color'   => '#3D4A20',
            ],
            [
                'label'   => '% Lemak Tubuh',
                'value'   => $latestMetric->body_fat_percentage,
                'unit'    => '%',
                'pct'     => $latestMetric->body_fat_percentage
                                ? min($latestMetric->body_fat_percentage * 2, 100)
                                : 0,
                'color'   => '#8B2635',
            ],
            [
                'label'   => 'Kadar Air',
                'value'   => $latestMetric->water_percentage,
                'unit'    => '%',
                'pct'     => $latestMetric->water_percentage
                                ? min($latestMetric->water_percentage, 100)
                                : 0,
                'color'   => '#2D6A4F',
            ],
            [
                'label'   => 'Massa Tulang',
                'value'   => $latestMetric->bone_mass,
                'unit'    => 'kg',
                'pct'     => $latestMetric->bone_mass
                                ? min(($latestMetric->bone_mass / 5) * 100, 100)
                                : 0,
                'color'   => '#B8966E',
            ],
            [
                'label'   => 'Lemak Visceral',
                'value'   => $latestMetric->visceral_fat
                                ? 'Level ' . $latestMetric->visceral_fat
                                : null,
                'unit'    => '',
                'pct'     => $latestMetric->visceral_fat
                                ? ($latestMetric->visceral_fat / 12) * 100
                                : 0,
                'color'   => '#6B4FA0',
            ],
            [
                'label'   => 'Usia Metabolisme',
                'value'   => $latestMetric->metabolic_age,
                'unit'    => 'thn',
                'pct'     => $latestMetric->metabolic_age
                                ? min(($latestMetric->metabolic_age / 70) * 100, 100)
                                : 0,
                'color'   => '#5C6E2E',
            ],
        ];
        @endphp

        <div class="space-y-3.5">
            @foreach ($compositions as $comp)
            <div class="flex items-center gap-3">
                {{-- Label --}}
                <div class="text-[12.5px] text-muted font-light w-32 shrink-0">
                    {{ $comp['label'] }}
                </div>
                {{-- Bar --}}
                <div class="flex-1 h-[3px] bg-cream-deep rounded-full overflow-hidden">
                    <div class="h-full rounded-full transition-all duration-500"
                         style="width: {{ number_format($comp['pct'], 1) }}%;
                                background: {{ $comp['color'] }};"></div>
                </div>
                {{-- Nilai --}}
                <div class="text-[13px] font-semibold text-olive w-16 text-right shrink-0">
                    @if ($comp['value'] !== null)
                        {{ is_string($comp['value'])
                            ? $comp['value']
                            : number_format($comp['value'], 1) . ' ' . $comp['unit'] }}
                    @else
                        <span class="text-stone font-normal">—</span>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>

</div>
{{-- ── END: ADA DATA ────────────────────────────────── --}}
@endif

@endsection

{{-- ════════════════════════════════════════════════════
     CUSTOM COMPONENT STYLES
════════════════════════════════════════════════════ --}}
@push('styles')
<style>
@layer components {
  .pill {
    @apply px-3 py-1 rounded-[6px] text-xs font-medium border-none bg-transparent
           text-stone cursor-pointer font-body transition-all duration-150;
  }
  .pill.active {
    @apply bg-white text-olive shadow-sm;
  }
}
</style>
@endpush

{{-- ════════════════════════════════════════════════════
     CHART.JS INITIALIZATION
════════════════════════════════════════════════════ --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ── Data dari PHP ────────────────────────────────────
    const labels     = @json($chartLabels);
    const weights    = @json($weightData);
    const fatPcts    = @json($fatData);

    // ── Warna ────────────────────────────────────────────
    const oliveColor     = '#3D4A20';
    const dangerColor    = '#8B2635';
    const oliveAreaColor = 'rgba(61,74,32,0.07)';

    // ── Inisialisasi Chart ────────────────────────────────
    const ctx = document.getElementById('healthChart');
    if (!ctx) return;

    const healthChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Berat Badan (kg)',
                    data: weights,
                    borderColor: oliveColor,
                    backgroundColor: oliveAreaColor,
                    borderWidth: 2,
                    pointBackgroundColor: oliveColor,
                    pointBorderColor: '#FAF7F2',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    fill: true,
                    tension: 0.35,
                    yAxisID: 'yWeight',
                },
                {
                    label: '% Lemak Tubuh',
                    data: fatPcts,
                    borderColor: dangerColor,
                    backgroundColor: 'transparent',
                    borderWidth: 1.8,
                    borderDash: [5, 4],
                    pointBackgroundColor: dangerColor,
                    pointBorderColor: '#FAF7F2',
                    pointBorderWidth: 2,
                    pointRadius: 3,
                    pointHoverRadius: 5,
                    fill: false,
                    tension: 0.35,
                    yAxisID: 'yFat',
                    spanGaps: true,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#FAF7F2',
                    titleColor: '#3D4A20',
                    bodyColor: '#6B6B5A',
                    borderColor: '#E3DBD0',
                    borderWidth: 1,
                    padding: 12,
                    titleFont: { family: 'Outfit', weight: '600', size: 12 },
                    bodyFont:  { family: 'Outfit', weight: '300', size: 11 },
                    callbacks: {
                        label: function(ctx) {
                            if (ctx.dataset.label.includes('Berat')) {
                                return ' Berat: ' + ctx.parsed.y.toFixed(1) + ' kg';
                            }
                            return ctx.parsed.y !== null
                                ? ' Lemak: ' + ctx.parsed.y.toFixed(1) + '%'
                                : null;
                        },
                    },
                },
            },
            scales: {
                x: {
                    grid: { color: '#E3DBD0', drawBorder: false },
                    ticks: {
                        font: { family: 'Outfit', size: 10 },
                        color: '#9E9E8C',
                        maxRotation: 0,
                    },
                    border: { display: false },
                },
                yWeight: {
                    position: 'left',
                    grid: { color: '#E3DBD0', drawBorder: false },
                    ticks: {
                        font: { family: 'Outfit', size: 10 },
                        color: '#9E9E8C',
                        callback: v => v + ' kg',
                    },
                    border: { display: false },
                },
                yFat: {
                    position: 'right',
                    grid: { drawOnChartArea: false },
                    ticks: {
                        font: { family: 'Outfit', size: 10 },
                        color: '#9E9E8C',
                        callback: v => v + '%',
                    },
                    border: { display: false },
                },
            },
        },
    });

    // ── Filter chart berdasarkan rentang bulan ────────────
    window.filterChart = function(range, btn) {
        // Update tombol aktif
        document.querySelectorAll('.pill').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        if (range === 'all') {
            healthChart.data.labels   = labels;
            healthChart.data.datasets[0].data = weights;
            healthChart.data.datasets[1].data = fatPcts;
        } else {
            const months = parseInt(range);
            const cutoff = new Date();
            cutoff.setMonth(cutoff.getMonth() - months);

            // Filter hanya data dalam rentang bulan
            const filtered = labels.map((l, i) => ({ label: l, w: weights[i], f: fatPcts[i] }));
            const sliced   = filtered.slice(-months * 4); // ~4 sesi per bulan

            healthChart.data.labels   = sliced.map(d => d.label);
            healthChart.data.datasets[0].data = sliced.map(d => d.w);
            healthChart.data.datasets[1].data = sliced.map(d => d.f);
        }

        healthChart.update('active');
    };

});
</script>
@endpush