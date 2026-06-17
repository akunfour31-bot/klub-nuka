@extends('layouts.dashboard')
@section('title', 'Laporan Global — Klub Nuka')

@section('content')

{{-- ── HEADER ──────────────────────────────────────────── --}}
<div class="flex justify-between items-start mb-8">
    <div>
        <h1 class="font-display text-[30px] font-normal text-olive">
            Laporan <em class="italic font-light">Global</em>
        </h1>
        <p class="text-[12.5px] text-stone font-light mt-1">
            Ringkasan kesehatan seluruh member Klub Nuka
            &mdash; {{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMMM YYYY') }}
        </p>
    </div>
    <div class="flex gap-2.5">
        <a href="{{ route('coach.members.index') }}"
           class="btn-outline text-sm px-5 py-2.5 rounded-lg">
            Lihat Semua Member
        </a>
    </div>
</div>

{{-- ── 4 STAT CARDS ─────────────────────────────────────── --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3.5 mb-5">

    {{-- Total Member --}}
    <div class="bg-olive rounded-xl p-5 relative overflow-hidden">
        <div class="absolute -top-8 -right-8 w-24 h-24 bg-white/[.04] rounded-full"></div>
        <div class="w-9 h-9 bg-white/[.12] rounded-[8px] flex items-center
                    justify-center mb-4">
            <svg width="17" height="17" viewBox="0 0 17 17" fill="none">
                <circle cx="6" cy="5" r="2.5"
                        stroke="rgba(255,255,255,.7)" stroke-width="1.2"/>
                <path d="M1.5 13.5c0-2.5 2.5-4 4.5-4"
                      stroke="rgba(255,255,255,.7)" stroke-width="1.2"
                      stroke-linecap="round"/>
                <circle cx="11.5" cy="6.5" r="2"
                        stroke="rgba(255,255,255,.45)" stroke-width="1.2"/>
                <path d="M9.5 13.5c0-2 1.5-3.5 4-3.5"
                      stroke="rgba(255,255,255,.45)" stroke-width="1.2"
                      stroke-linecap="round"/>
            </svg>
        </div>
        <div class="text-[11px] text-white/50 mb-1.5">Total Member</div>
        <div class="font-display text-[34px] font-semibold text-white leading-none">
            {{ $totalMembers }}
        </div>
        <div class="text-[11.5px] text-white/40 mt-1.5 font-light">
            {{ $membersWithData->count() }} memiliki data
        </div>
    </div>

    {{-- Rata-rata BMI --}}
    <div class="metric-card">
        <div class="flex justify-between items-start mb-4">
            <div class="w-9 h-9 bg-olive/[.08] rounded-[8px]
                        flex items-center justify-center">
                <svg width="17" height="17" viewBox="0 0 17 17" fill="none">
                    <circle cx="8.5" cy="8.5" r="5.5"
                            stroke="#3D4A20" stroke-width="1.2"/>
                    <path d="M5.5 8.5l2 2 4-4"
                          stroke="#5C6E2E" stroke-width="1.2"
                          stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
        </div>
        <div class="text-[11px] text-stone mb-1.5">Rata-rata BMI</div>
        <div class="font-display text-[34px] font-semibold text-olive leading-none">
            {{ $avgBmi ?? '—' }}
        </div>
        <div class="text-[11.5px] text-stone mt-1.5 font-light">
            Dari {{ $membersWithData->count() }} member
        </div>
    </div>

    {{-- Timbang Minggu Ini --}}
    <div class="metric-card">
        <div class="flex justify-between items-start mb-4">
            <div class="w-9 h-9 rounded-[8px] flex items-center justify-center"
                 style="background:rgba(45,106,79,.08);">
                <svg width="17" height="17" viewBox="0 0 17 17" fill="none">
                    <rect x="2.5" y="3" width="12" height="11" rx="2"
                          stroke="#2D6A4F" stroke-width="1.2"/>
                    <path d="M5.5 1.5v3M11.5 1.5v3M2.5 7h12"
                          stroke="#2D6A4F" stroke-width="1.2"
                          stroke-linecap="round"/>
                    <path d="M5.5 10l1.5 1.5 3.5-3"
                          stroke="#2D6A4F" stroke-width="1.2"
                          stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full
                         bg-green-900/10 text-green-800">
                Minggu ini
            </span>
        </div>
        <div class="text-[11px] text-stone mb-1.5">Timbang Minggu Ini</div>
        <div class="font-display text-[34px] font-semibold text-olive leading-none">
            {{ $checkedThisWeek }}
        </div>
        <div class="text-[11.5px] text-stone mt-1.5 font-light">
            dari {{ $totalMembers }} member aktif
        </div>
    </div>

    {{-- Overdue --}}
    <div class="metric-card">
        <div class="flex justify-between items-start mb-4">
            <div class="w-9 h-9 rounded-[8px] flex items-center justify-center"
                 style="background:rgba(139,38,53,.07);">
                <svg width="17" height="17" viewBox="0 0 17 17" fill="none">
                    <circle cx="8.5" cy="8.5" r="5.5"
                            stroke="#8B2635" stroke-width="1.2"/>
                    <path d="M8.5 5.5v3.5M8.5 11.5v.5"
                          stroke="#8B2635" stroke-width="1.3"
                          stroke-linecap="round"/>
                </svg>
            </div>
            @if ($overdueMembers->count() > 0)
            <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full
                         bg-red-900/10 text-red-800">
                Perlu tindakan
            </span>
            @endif
        </div>
        <div class="text-[11px] text-stone mb-1.5">Belum Timbang 7+ Hari</div>
        <div class="font-display text-[34px] font-semibold leading-none
                    {{ $overdueMembers->count() > 0 ? 'text-red-800' : 'text-olive' }}">
            {{ $overdueMembers->count() }}
        </div>
        <div class="text-[11.5px] mt-1.5 font-light
                    {{ $overdueMembers->count() > 0 ? 'text-red-700' : 'text-stone' }}">
            {{ $overdueMembers->count() > 0 ? 'Perlu follow-up segera' : 'Semua member aktif' }}
        </div>
    </div>

</div>

{{-- ── CHART + AKTIVITAS ─────────────────────────────────── --}}
<div class="grid grid-cols-1 xl:grid-cols-2 gap-4 mb-5">

    {{-- Donut Chart Distribusi BMI --}}
    <div class="card">
        <div class="text-[14.5px] font-semibold text-olive mb-1">
            Distribusi Status BMI
        </div>
        <div class="text-[11.5px] text-stone font-light mb-5">
            Berdasarkan data pengecekan terkini
        </div>

        <div class="flex items-center gap-6">
            {{-- Donut --}}
            <div class="shrink-0" style="width:140px; height:140px;">
                <canvas id="bmiDonut"></canvas>
            </div>

            {{-- Legend --}}
            <div class="flex-1 space-y-2.5">
                @php
                $legendItems = [
                    ['Normal',         $bmiDist['normal'],     '#8A9E52', 'chip-green'],
                    ['Overweight',     $bmiDist['overweight'], '#B8966E', 'chip-yellow'],
                    ['Obesitas',       $bmiDist['obesitas'],   '#8B2635', 'chip-red'],
                    ['Kurus',          $bmiDist['kurus'],      '#5B8DB0', 'chip-blue'],
                    ['Belum Ada Data', $bmiDist['no_data'],    '#C9BFB3', ''],
                ];
                @endphp
                @foreach ($legendItems as [$lbl, $count, $color, $chip])
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <div class="w-2.5 h-2.5 rounded-full shrink-0"
                             style="background:{{ $color }}"></div>
                        <span class="text-[12.5px] text-muted font-light">{{ $lbl }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="font-display text-[18px] font-semibold text-olive
                                     leading-none">{{ $count }}</span>
                        @if ($totalMembers > 0)
                        <span class="text-[10px] text-stone">
                            ({{ round(($count / $totalMembers) * 100) }}%)
                        </span>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Aktivitas Terbaru --}}
    <div class="card">
        <div class="text-[14.5px] font-semibold text-olive mb-1">
            Aktivitas Terbaru
        </div>
        <div class="text-[11.5px] text-stone font-light mb-4">
            10 pengecekan terakhir di semua member
        </div>

        @if ($recentActivity->isEmpty())
            <div class="py-6 text-center text-stone text-sm font-light">
                Belum ada aktivitas.
            </div>
        @else
        <div class="space-y-0">
            @foreach ($recentActivity as $activity)
            <a href="{{ route('coach.members.show', $activity->user_id) }}"
               class="flex items-center gap-3 py-3 border-b border-cream-deep
                      hover:bg-cream-dark -mx-6 px-6 transition-colors last:border-0">
                <div class="w-8 h-8 rounded-full flex items-center justify-center
                            text-[11px] font-bold text-white shrink-0"
                     style="background: hsl({{ ($activity->user_id * 47) % 360 }}, 35%, 40%);">
                    {{ $activity->user?->initials ?? '?' }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-[13px] font-medium text-[#1A1A14] truncate">
                        {{ $activity->user?->name ?? 'Unknown' }}
                    </div>
                    <div class="text-[11px] text-stone font-light">
                        {{ $activity->checked_at->format('d M Y') }}
                        &middot; {{ $activity->weight }} kg
                        &middot; BMI {{ $activity->bmi ?? '—' }}
                    </div>
                </div>
                @if ($activity->bmi_status)
                <span class="chip chip-{{ $activity->bmi_status_color }}
                             text-[10.5px] shrink-0">
                    {{ $activity->bmi_status_label }}
                </span>
                @endif
            </a>
            @endforeach
        </div>
        @endif
    </div>

</div>

{{-- ── TOP PERFORMERS + MEMBER OVERDUE ─────────────────── --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">

    {{-- Top Performers --}}
    <div class="card">
        <div class="text-[14.5px] font-semibold text-olive mb-1">
            Top Performers
        </div>
        <div class="text-[11.5px] text-stone font-light mb-5">
            Penurunan berat badan terbesar sejak bergabung
        </div>

        @if ($topPerformers->isEmpty())
            <div class="py-8 text-center text-stone text-sm font-light">
                Belum ada data yang cukup untuk menampilkan top performers.
            </div>
        @else
        <div class="space-y-0">
            @foreach ($topPerformers as $i => $perf)
            <div class="flex items-center gap-3 py-3 border-b border-cream-deep
                        last:border-0">
                {{-- Ranking --}}
                <div class="w-6 font-display text-[18px] font-semibold text-stone
                            shrink-0 text-center">
                    {{ $i + 1 }}
                </div>
                {{-- Avatar --}}
                <div class="w-8 h-8 rounded-full flex items-center justify-center
                            text-[11px] font-bold text-white shrink-0"
                     style="background: hsl({{ ($i * 60 + 90) % 360 }}, 35%, 40%);">
                    {{ $perf['initials'] }}
                </div>
                {{-- Nama + sesi --}}
                <div class="flex-1 min-w-0">
                    <div class="text-[13px] font-medium text-[#1A1A14] truncate">
                        {{ $perf['name'] }}
                    </div>
                    <div class="text-[11px] text-stone font-light">
                        {{ $perf['sessions'] }} sesi
                        &middot; BMI terkini: {{ $perf['latestBmi'] ?? '—' }}
                    </div>
                </div>
                {{-- Penurunan --}}
                <div class="text-right shrink-0">
                    <div class="font-display text-[20px] font-semibold text-green-800
                                leading-none">
                        &minus;{{ $perf['weightLoss'] }} kg
                    </div>
                    <span class="chip chip-{{ $perf['bmiColor'] }} text-[10.5px] mt-1">
                        {{ $perf['bmiStatus'] }}
                    </span>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>

    {{-- Member Butuh Perhatian --}}
    <div class="card">
        <div class="flex items-center gap-3 mb-1">
            <div class="text-[14.5px] font-semibold text-olive">
                Perlu Follow-up
            </div>
            @if ($overdueMembers->count() > 0)
            <span class="chip chip-red text-[11px]">
                {{ $overdueMembers->count() }} member
            </span>
            @endif
        </div>
        <div class="text-[11.5px] text-stone font-light mb-5">
            Member yang belum timbang lebih dari 7 hari
        </div>

        @if ($overdueMembers->isEmpty())
            <div class="py-8 text-center">
                <div class="w-12 h-12 border-2 border-cream-deep rounded-full
                            flex items-center justify-center mx-auto mb-3">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M4 10l4 4 8-8" stroke="#C9BFB3"
                              stroke-width="1.5" stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>
                </div>
                <p class="text-[13px] text-stone font-light">
                    Semua member aktif timbang minggu ini
                </p>
            </div>
        @else
        <div class="space-y-0">
            @foreach ($overdueMembers->take(6) as $m)
            @php
                $lastMetric = $m->healthMetrics->last();
                $daysAgo    = $lastMetric
                    ? \Carbon\Carbon::parse($lastMetric->checked_at)->diffInDays(now())
                    : null;
            @endphp
            <div class="flex items-center gap-3 py-3 border-b border-cream-deep
                        last:border-0">
                <div class="w-8 h-8 rounded-full flex items-center justify-center
                            text-[11px] font-bold text-white shrink-0 bg-red-800">
                    {{ $m->initials }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-[13px] font-medium text-[#1A1A14] truncate">
                        {{ $m->name }}
                    </div>
                    <div class="text-[11px] font-light
                                {{ $daysAgo && $daysAgo > 14 ? 'text-red-700' : 'text-stone' }}">
                        @if ($daysAgo)
                            {{ $daysAgo }} hari yang lalu
                        @else
                            Belum pernah timbang
                        @endif
                    </div>
                </div>
                <a href="{{ route('coach.metrics.create', ['member_id' => $m->id]) }}"
                   class="text-[11.5px] font-semibold text-olive hover:text-olive-mid
                          transition-colors shrink-0">
                    Input &rarr;
                </a>
            </div>
            @endforeach
        </div>
        @endif
    </div>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const ctx = document.getElementById('bmiDonut');
    if (!ctx) return;

    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Normal', 'Overweight', 'Obesitas', 'Kurus', 'Belum Ada Data'],
            datasets: [{
                data: [
                    {{ $bmiDist['normal']     }},
                    {{ $bmiDist['overweight'] }},
                    {{ $bmiDist['obesitas']   }},
                    {{ $bmiDist['kurus']      }},
                    {{ $bmiDist['no_data']    }},
                ],
                backgroundColor: [
                    '#8A9E52', '#B8966E', '#8B2635', '#5B8DB0', '#C9BFB3'
                ],
                borderWidth: 2.5,
                borderColor: '#FAF7F2',
                hoverBorderWidth: 3,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '68%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#FAF7F2',
                    titleColor: '#3D4A20',
                    bodyColor:  '#6B6B5A',
                    borderColor: '#E3DBD0',
                    borderWidth: 1,
                    padding: 10,
                    titleFont: { family: 'Outfit', weight: '600', size: 11 },
                    bodyFont:  { family: 'Outfit', weight: '300', size: 11 },
                    callbacks: {
                        label: ctx => ` ${ctx.label}: ${ctx.parsed} member`,
                    },
                },
            },
        },
    });
});
</script>
@endpush