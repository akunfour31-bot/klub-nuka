@extends('layouts.dashboard')

@section('title', $user->name . ' — Klub Nuka')

@section('content')

{{-- ── BREADCRUMB + HEADER ─────────────────────────────── --}}
<div class="flex justify-between items-start mb-7">
    <div>
        <div class="flex items-center gap-2.5 mb-2 text-sm">
            <a href="{{ route('coach.dashboard') }}"
               class="text-stone hover:text-olive transition-colors">Dashboard</a>
            <span class="text-stone/50">/</span>
            <span class="text-olive font-medium">{{ $user->name }}</span>
        </div>
        <h1 class="font-display text-[30px] font-normal text-olive">
            Detail <em class="italic font-light">{{ $user->name }}</em>
        </h1>
    </div>
    <div class="flex gap-2.5">
        {{-- Tombol Edit --}}
        <a href="{{ route('coach.members.edit', $user->id) }}"
           class="btn-outline text-sm px-5 py-2.5 rounded-lg flex items-center gap-2">
            <svg width="13" height="13" viewBox="0 0 13 13" fill="none">
                <path d="M1.5 11.5h3l7-7-3-3-7 7v3z" stroke="#3D4A20" stroke-width="1.2" stroke-linejoin="round"/>
                <path d="M9.5 3.5l2-2" stroke="#3D4A20" stroke-width="1.2" stroke-linecap="round"/>
            </svg>
            Edit Data
        </a>

        {{-- Tombol Unduh Rapor PDF --}}
        <form id="downloadCoachPdfForm" method="GET" action="{{ route('coach.members.report', $user->id) }}" style="display: inline;">
            <button type="button"
                   class="btn-outline text-sm px-5 py-2.5 rounded-lg flex items-center gap-2"
                   onclick="downloadCoachPdfConfirm('{{ $user->name }}')">
                <svg width="13" height="13" viewBox="0 0 13 13" fill="none">
                    <path d="M6.5 1.5v7M4 6l2.5 2.5 2.5-2.5"
                          stroke="#3D4A20" stroke-width="1.4"
                          stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M1.5 10.5h10" stroke="#3D4A20"
                          stroke-width="1.4" stroke-linecap="round"/>
                </svg>
                Unduh Rapor PDF
            </button>
        </form>

        {{-- Tombol Input Data Baru --}}
        <a href="{{ route('coach.metrics.create', ['member_id' => $user->id]) }}"
           class="btn-primary text-sm px-5 py-2.5 rounded-lg flex items-center gap-2">
            <svg width="13" height="13" viewBox="0 0 13 13" fill="none">
                <path d="M6.5 1.5v10M1.5 6.5h10" stroke="white"
                      stroke-width="1.5" stroke-linecap="round"/>
            </svg>
            Input Data Baru
        </a>
    </div>
</div>

{{-- ── LAYOUT DUA KOLOM ────────────────────────────────── --}}
<div class="grid grid-cols-1 xl:grid-cols-[276px_1fr] gap-5 items-start">

    {{-- ════ KOLOM KIRI — Profil ════════════════════════ --}}
    <div class="space-y-4">

        {{-- Profile Card --}}
        <div class="bg-olive rounded-xl p-7">
            {{-- Avatar --}}
            <div class="w-16 h-16 rounded-full bg-white/15 flex items-center
                        justify-center text-2xl font-bold text-white mx-auto mb-4">
                {{ $user->initials }}
            </div>
            <div class="text-center mb-5">
                <div class="font-display text-[22px] font-normal text-white mb-1">
                    {{ $user->name }}
                </div>
                <div class="text-[12px] text-white/40 font-light">
                    Member sejak {{ $user->created_at->format('M Y') }}
                </div>
                <div class="mt-2.5">
                    <span class="text-[11px] font-semibold bg-white/10 text-white/70
                                 px-3 py-1 rounded-full">
                        Aktif
                    </span>
                </div>
            </div>

            {{-- Info rows --}}
            <div class="border-t border-white/[.08] pt-5 space-y-2.5">
                @foreach ([
                    ['Email',        $user->email],
                    ['No. HP',       $user->phone    ?? '—'],
                    ['Tanggal Lahir',
                        $user->birth_date
                            ? $user->birth_date->format('d M Y')
                            : '—'],
                    ['Jenis Kelamin', $user->gender_label],
                    ['Tinggi Badan',  $user->height ? $user->height . ' cm' : '—'],
                    ['Total Sesi',
                        $metricsDesc->count() . ' pengecekan'],
                ] as [$key, $val])
                <div class="flex justify-between items-start gap-3">
                    <span class="text-[11.5px] text-white/40">{{ $key }}</span>
                    <span class="text-[12px] text-white/75 font-medium text-right
                                 truncate max-w-[150px]">{{ $val }}</span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Quick Stats --}}
        @if ($latestMetric)
        <div class="card space-y-3.5">
            <div class="text-[10.5px] font-bold uppercase tracking-[.09em] text-stone">
                Komposisi Terkini
            </div>
            @php
            $comps = [
                ['Massa Otot',       $latestMetric->muscle_mass,           'kg',  60,  '#3D4A20'],
                ['% Lemak',          $latestMetric->body_fat_percentage,   '%',   50,  '#8B2635'],
                ['Kadar Air',        $latestMetric->water_percentage,      '%',   100, '#2D6A4F'],
                ['Massa Tulang',     $latestMetric->bone_mass,             'kg',  5,   '#B8966E'],
            ];
            @endphp
            @foreach ($comps as [$lbl, $val, $unit, $max, $clr])
            <div class="flex items-center gap-2.5">
                <div class="text-[12px] text-muted font-light w-24 shrink-0">{{ $lbl }}</div>
                <div class="flex-1 h-[3px] bg-cream-deep rounded-full overflow-hidden">
                    @if ($val)
                    <div class="h-full rounded-full"
                         style="width:{{ min(($val/$max)*100,100) }}%;
                                background:{{ $clr }};"></div>
                    @endif
                </div>
                <div class="text-[12px] font-semibold text-olive w-14 text-right shrink-0">
                    {{ $val ? number_format($val,1).' '.$unit : '—' }}
                </div>
            </div>
            @endforeach
        </div>
        @endif

    </div>

    {{-- ════ KOLOM KANAN ════════════════════════════════ --}}
    <div class="space-y-4">

        {{-- Stat Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
            <div class="bg-olive rounded-xl p-5">
                <div class="text-[11px] text-white/50 mb-1.5">Berat Terkini</div>
                <div class="font-display text-[30px] font-semibold text-white leading-none">
                    {{ $latestMetric
                        ? number_format($latestMetric->weight, 1)
                        : '—' }}
                    <sub class="text-sm font-normal">kg</sub>
                </div>
                @if ($weightChange !== null)
                <div class="text-[11.5px] mt-1.5
                            {{ $weightTrend === 'down' ? 'text-green-300' : 'text-red-300' }}">
                    {{ $weightTrend === 'down' ? '↓' : '↑' }}
                    {{ abs($weightChange) }} kg dari sesi lalu
                </div>
                @endif
            </div>

            <div class="metric-card">
                <div class="text-[11px] text-stone mb-1.5">BMI Terkini</div>
                <div class="font-display text-[30px] font-semibold text-olive leading-none">
                    {{ $latestMetric?->bmi ?? '—' }}
                </div>
                @if ($latestMetric?->bmi_status)
                <div class="mt-1.5">
                    <span class="chip chip-{{ $latestMetric->bmi_status_color }} text-xs">
                        {{ $latestMetric->bmi_status_label }}
                    </span>
                </div>
                @endif
            </div>

            <div class="metric-card">
                <div class="text-[11px] text-stone mb-1.5">Total Sesi</div>
                <div class="font-display text-[30px] font-semibold text-olive leading-none">
                    {{ $metricsDesc->count() }}
                </div>
                <div class="text-[11.5px] text-stone mt-1.5 font-light">
                    pengecekan tercatat
                </div>
            </div>
        </div>

        {{-- Chart Tren --}}
        <div class="card">
            <div class="flex justify-between items-center mb-5">
                <div>
                    <div class="text-[14.5px] font-semibold text-olive">
                        Tren Berat Badan
                    </div>
                    <div class="text-[11.5px] text-stone font-light mt-0.5">
                        Seluruh riwayat pengecekan
                    </div>
                </div>
                @if ($metricsDesc->count() > 0)
                <span class="chip chip-{{ $latestMetric->bmi_status_color ?? 'yellow' }}">
                    {{ $latestMetric?->bmi_status_label ?? 'Belum ada data' }}
                </span>
                @endif
            </div>
            <div style="height: 170px;">
                <canvas id="memberChart"></canvas>
            </div>
        </div>

        {{-- Tabel Riwayat --}}
        <div class="card">
            <div class="flex justify-between items-center mb-5">
                <div class="text-[14.5px] font-semibold text-olive">
                    Riwayat Lengkap
                </div>
                <span class="text-[11.5px] text-stone font-light">
                    {{ $metricsDesc->count() }} sesi
                </span>
            </div>

            @if ($metricsDesc->isEmpty())
                <div class="py-8 text-center text-stone text-sm font-light">
                    Belum ada data pengecekan untuk member ini.
                </div>
            @else
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr>
                            @foreach (['Tanggal','Berat','BMI','Lemak %','Otot','Air %','Visceral','Usia Meta.','BMR','Status',''] as $h)
                            <th class="text-left text-[9.5px] font-bold uppercase
                                       tracking-[.09em] text-stone px-2.5 py-2
                                       bg-cream-dark whitespace-nowrap
                                       first:rounded-l-lg last:rounded-r-lg">
                                {{ $h }}
                            </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($metricsDesc as $metric)
                        <tr class="border-t border-cream-deep group">
                            <td class="px-2.5 py-3 text-[12.5px]
                                       @if($loop->first) font-medium text-olive
                                       @else font-light @endif whitespace-nowrap">
                                {{ $metric->checked_at->format('d M Y') }}
                            </td>
                            <td class="px-2.5 py-3 text-[12.5px] font-light">
                                {{ number_format($metric->weight, 1) }} kg
                            </td>
                            <td class="px-2.5 py-3 text-[12.5px] font-light">
                                {{ $metric->bmi ?? '—' }}
                            </td>
                            <td class="px-2.5 py-3 text-[12.5px] font-light">
                                {{ $metric->body_fat_percentage
                                    ? number_format($metric->body_fat_percentage, 1) . '%'
                                    : '—' }}
                            </td>
                            <td class="px-2.5 py-3 text-[12.5px] font-light">
                                {{ $metric->muscle_mass
                                    ? number_format($metric->muscle_mass, 1) . ' kg'
                                    : '—' }}
                            </td>
                            <td class="px-2.5 py-3 text-[12.5px] font-light">
                                {{ $metric->water_percentage
                                    ? number_format($metric->water_percentage, 1) . '%'
                                    : '—' }}
                            </td>
                            <td class="px-2.5 py-3 text-[12.5px] font-light text-center">
                                {{ $metric->visceral_fat ? 'Lv. ' . $metric->visceral_fat : '—' }}
                            </td>
                            <td class="px-2.5 py-3 text-[12.5px] font-light text-center">
                                {{ $metric->metabolic_age ? $metric->metabolic_age . ' thn' : '—' }}
                            </td>
                            <td class="px-2.5 py-3 text-[12.5px] font-light whitespace-nowrap">
                                {{ $metric->bmr
                                    ? number_format($metric->bmr, 0, ',', '.') . ' kkal'
                                    : '—' }}
                            </td>
                            <td class="px-2.5 py-3">
                                @if ($metric->bmi_status)
                                    <span class="chip chip-{{ $metric->bmi_status_color }}
                                                 text-[11px] whitespace-nowrap">
                                        {{ $metric->bmi_status_label }}
                                    </span>
                                @else
                                    <span class="text-stone text-xs">—</span>
                                @endif
                            </td>
                            <td class="px-2.5 py-3">
                                <form method="POST"
                                      action="{{ route('coach.metrics.destroy', $metric->id) }}"
                                      onsubmit="return confirm('Hapus data pengecekan ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                            class="text-[11px] text-stone hover:text-red-700
                                                   transition-colors font-medium opacity-0
                                                   group-hover:opacity-100">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>
function downloadCoachPdfConfirm(memberName) {
    if (confirm('Anda yakin ingin mengunduh rapor PDF untuk ' + memberName + '?')) {
        document.getElementById('downloadCoachPdfForm').submit();
    }
}

document.addEventListener('DOMContentLoaded', function () {

    const labels  = @json($chartLabels);
    const weights = @json($weightData);
    const fats    = @json($fatData);

    const ctx = document.getElementById('memberChart');
    if (!ctx || !labels.length) return;

    new Chart(ctx, {
        type: 'line',
        data: {
            labels,
            datasets: [
                {
                    label: 'Berat (kg)',
                    data: weights,
                    borderColor: '#3D4A20',
                    backgroundColor: 'rgba(61,74,32,0.07)',
                    borderWidth: 2,
                    pointBackgroundColor: '#3D4A20',
                    pointBorderColor: '#FAF7F2',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    fill: true,
                    tension: 0.35,
                    yAxisID: 'yW',
                },
                {
                    label: '% Lemak',
                    data: fats,
                    borderColor: '#8B2635',
                    backgroundColor: 'transparent',
                    borderWidth: 1.8,
                    borderDash: [5, 4],
                    pointBackgroundColor: '#8B2635',
                    pointBorderColor: '#FAF7F2',
                    pointBorderWidth: 2,
                    pointRadius: 3,
                    fill: false,
                    tension: 0.35,
                    spanGaps: true,
                    yAxisID: 'yF',
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#FAF7F2',
                    titleColor: '#3D4A20',
                    bodyColor: '#6B6B5A',
                    borderColor: '#E3DBD0',
                    borderWidth: 1,
                    padding: 10,
                    titleFont: { family: 'Outfit', weight: '600', size: 11 },
                    bodyFont:  { family: 'Outfit', weight: '300', size: 11 },
                },
            },
            scales: {
                x: {
                    grid: { color: '#E3DBD0' },
                    ticks: { font: { family: 'Outfit', size: 10 }, color: '#9E9E8C' },
                    border: { display: false },
                },
                yW: {
                    position: 'left',
                    grid: { color: '#E3DBD0' },
                    ticks: {
                        font: { family: 'Outfit', size: 10 },
                        color: '#9E9E8C',
                        callback: v => v + ' kg',
                    },
                    border: { display: false },
                },
                yF: {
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
});
</script>
@endpush