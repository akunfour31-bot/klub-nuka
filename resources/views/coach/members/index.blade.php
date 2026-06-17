@extends('layouts.dashboard')
@section('title', 'Data Member — Klub Nuka')

@section('content')

{{-- ── HEADER ──────────────────────────────────────────── --}}
<div class="flex justify-between items-start mb-8">
    <div>
        <h1 class="font-display text-[30px] font-normal text-olive">
            Data <em class="italic font-light">Member</em>
        </h1>
        <p class="text-[12.5px] text-stone font-light mt-1">
            {{ $members->count() }} member terdaftar
        </p>
    </div>
    <div class="flex gap-2.5">
        <a href="{{ route('coach.metrics.create') }}"
           class="btn-primary text-sm px-5 py-2.5 rounded-lg">
            <svg width="13" height="13" viewBox="0 0 13 13" fill="none">
                <path d="M6.5 1.5v10M1.5 6.5h10" stroke="white"
                      stroke-width="1.5" stroke-linecap="round"/>
            </svg>
            Input Data Baru
        </a>
    </div>
</div>

{{-- ── STATS CEPAT ──────────────────────────────────────── --}}
<div class="flex gap-2.5 mb-5 flex-wrap">
    @php
    $statusPills = [
        ['Semua',      $members->count(),                    'all',        true],
        ['Normal',     $members->filter(fn($m) => $m->healthMetrics->first()?->bmi_status === 'normal')->count(),     'normal',     false],
        ['Overweight', $members->filter(fn($m) => $m->healthMetrics->first()?->bmi_status === 'overweight')->count(), 'overweight', false],
        ['Obesitas',   $members->filter(fn($m) => $m->healthMetrics->first()?->bmi_status === 'obesitas')->count(),   'obesitas',   false],
        ['Belum Data', $members->filter(fn($m) => $m->healthMetrics->isEmpty())->count(),                             'no_data',    false],
        ['Overdue',    $overdueIds->count(),                 'overdue',    false],
    ];
    @endphp
    @foreach ($statusPills as [$lbl, $count, $filterVal, $isActive])
    <button onclick="filterStatus('{{ $filterVal }}', this)"
            class="pill border border-cream-deep px-4 py-2 text-xs
                   flex items-center gap-1.5
                   {{ $isActive ? 'active bg-olive text-white border-olive' : '' }}">
        {{ $lbl }}
        <span class="font-semibold">{{ $count }}</span>
    </button>
    @endforeach
</div>

{{-- ── PANEL TABEL ─────────────────────────────────────── --}}
<div class="card">
    <div class="flex justify-between items-center mb-5">
        <div class="text-[14.5px] font-semibold text-olive">
            Daftar Member
        </div>
        {{-- Search --}}
        <div class="relative">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"
                 width="13" height="13" viewBox="0 0 13 13" fill="none">
                <circle cx="5.5" cy="5.5" r="3.5"
                        stroke="#9E9E8C" stroke-width="1.2"/>
                <path d="M8 8l2.5 2.5" stroke="#9E9E8C"
                      stroke-width="1.2" stroke-linecap="round"/>
            </svg>
            <input id="memberSearch" type="text"
                   placeholder="Cari nama, email, atau HP..."
                   class="pl-8 pr-4 py-2 text-[12.5px] font-light border
                          border-cream-deep rounded-lg bg-cream-dark
                          focus:outline-none focus:border-olive focus:bg-cream
                          transition-all w-56">
        </div>
    </div>

    {{-- Header tabel --}}
    <div class="hidden sm:flex items-center gap-2 px-3 py-2.5 bg-cream-dark
                rounded-lg mb-1 text-[9.5px] font-bold uppercase
                tracking-[.09em] text-stone">
        <div class="w-9 shrink-0"></div>
        <div class="flex-[2.5] ml-2">Nama Member</div>
        <div class="flex-1 text-center">Berat</div>
        <div class="flex-1 text-center">BMI</div>
        <div class="flex-1 text-center">Lemak %</div>
        <div class="flex-1 text-center">Timbang Terakhir</div>
        <div class="flex-1 text-center">Status</div>
        <div class="w-20 text-center">Aksi</div>
    </div>

    @php
    $avatarColors = [
        '#5C6E2E','#3A6B8B','#2D6A4F','#6B4FA0',
        '#B8966E','#8B2635','#3D4A20','#5B8DB0',
    ];
    @endphp

    @forelse ($members as $idx => $member)
    @php
        $lastMetric  = $member->healthMetrics->first();
        $isOverdue   = $overdueIds->contains($member->id);
        $color       = $avatarColors[$idx % count($avatarColors)];

        $daysAgo = null;
        if ($lastMetric) {
            $daysAgo = \Carbon\Carbon::parse($lastMetric->checked_at)->diffInDays(now());
        }
    @endphp
    <div class="member-row flex flex-col sm:flex-row items-start sm:items-center gap-2 px-3 py-3.5 rounded-lg
                transition-colors cursor-pointer border border-transparent
                hover:bg-cream hover:border-cream-deep mb-0.5
                {{ $isOverdue ? 'bg-red-900/[.02]' : '' }}"
         data-name="{{ strtolower($member->name) }}"
         data-email="{{ strtolower($member->email) }}"
         data-phone="{{ strtolower($member->phone ?? '') }}"
         data-status="{{ $lastMetric?->bmi_status ?? 'no_data' }}"
         data-overdue="{{ $isOverdue ? 'true' : 'false' }}"
         onclick="window.location='{{ route('coach.members.show', $member->id) }}'">

        {{-- Avatar --}}
        <div class="w-9 h-9 rounded-full flex items-center justify-center
                    text-[11px] font-bold text-white shrink-0"
             style="background: {{ $color }};">
            {{ $member->initials }}
        </div>

        {{-- Nama --}}
        <div class="flex-[2.5] ml-2">
            <div class="text-[13px] font-medium text-[#1A1A14]
                        flex items-center gap-2">
                {{ $member->name }}
                @if ($isOverdue)
                <span class="flex items-center gap-1 bg-red-900/10 text-red-800
                             text-[9.5px] font-bold px-2 py-0.5 rounded-full
                             shrink-0">
                    <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span>
                    Overdue
                </span>
                @endif
            </div>
            <div class="text-[11px] text-stone font-light mt-0.5">
                {{ $member->email }}
                &middot; {{ $member->gender_label }}
                &middot; {{ $member->age }} thn
            </div>
        </div>

        {{-- Berat --}}
        <div class="w-full sm:flex-1 text-left sm:text-center mt-3 sm:mt-0">
            <div class="text-[13px] font-medium">
                {{ $lastMetric ? number_format($lastMetric->weight, 1) . ' kg' : '—' }}
            </div>
        </div>

        {{-- BMI --}}
        <div class="w-full sm:flex-1 text-left sm:text-center mt-3 sm:mt-0">
            <div class="text-[13px] font-medium">
                {{ $lastMetric?->bmi ?? '—' }}
            </div>
        </div>

        {{-- Lemak % --}}
        <div class="w-full sm:flex-1 text-left sm:text-center mt-3 sm:mt-0">
            <div class="text-[13px] font-light">
                {{ $lastMetric?->body_fat_percentage
                    ? number_format($lastMetric->body_fat_percentage, 1) . '%'
                    : '—' }}
            </div>
        </div>

        {{-- Timbang Terakhir --}}
        <div class="w-full sm:flex-1 text-left sm:text-center mt-3 sm:mt-0">
            <div class="text-[13px] font-light
                        {{ $isOverdue ? 'text-red-700 font-medium' : '' }}">
                @if ($lastMetric)
                    @if ($daysAgo === 0) Hari ini
                    @elseif ($daysAgo === 1) Kemarin
                    @else {{ $daysAgo }} hari lalu
                    @endif
                @else
                    Belum pernah
                @endif
            </div>
        </div>

        {{-- Status --}}
        <div class="w-full sm:flex-1 text-left sm:text-center mt-3 sm:mt-0">
            @if ($lastMetric?->bmi_status)
                <span class="chip chip-{{ $lastMetric->bmi_status_color }} text-[11px]">
                    {{ $lastMetric->bmi_status_label }}
                </span>
            @else
                <span class="text-stone text-xs">Belum ada</span>
            @endif
        </div>

        {{-- Aksi --}}
        <div class="w-full sm:w-28 flex flex-wrap sm:flex-nowrap gap-1.5 justify-start sm:justify-center mt-3 sm:mt-0"
             onclick="event.stopPropagation()">
            <a href="{{ route('coach.members.edit', $member->id) }}"
               class="text-[11.5px] font-semibold text-white bg-olive
                      px-2.5 py-1.5 rounded-[6px] hover:bg-olive-mid transition-colors
                      whitespace-nowrap">
                Edit
            </a>
            <form method="POST" action="{{ route('coach.members.destroy', $member->id) }}"
                  onsubmit="return confirm('Yakin ingin menghapus member ini?')"
                  class="inline">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="text-[11.5px] font-semibold text-red-700 bg-red-100
                               px-2 py-1.5 rounded-[6px] hover:bg-red-200 transition-colors
                               whitespace-nowrap">
                    Hapus
                </button>
            </form>
        </div>

    </div>
    @empty
    <div class="py-10 text-center text-stone text-sm font-light">
        Belum ada member terdaftar.
    </div>
    @endforelse

    {{-- Footer count --}}
    <div class="mt-4 pt-3 border-t border-cream-deep flex justify-between
                items-center text-[12px] text-stone font-light">
        <span id="memberCount">
            Menampilkan {{ $members->count() }} member
        </span>
        <a href="{{ route('coach.report') }}"
           class="text-olive text-[12px] font-medium hover:text-olive-mid
                  transition-colors">
            Lihat laporan global &rarr;
        </a>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput  = document.getElementById('memberSearch');
    const rows         = document.querySelectorAll('.member-row');
    const countEl      = document.getElementById('memberCount');
    let   activeStatus = 'all';

    function applyFilter () {
        const q = searchInput.value.toLowerCase().trim();
        let visible = 0;

        rows.forEach(row => {
            const matchQ = !q ||
                row.dataset.name.includes(q)  ||
                row.dataset.email.includes(q) ||
                row.dataset.phone.includes(q);

            let matchS = true;
            if (activeStatus === 'overdue')  matchS = row.dataset.overdue === 'true';
            else if (activeStatus !== 'all') matchS = row.dataset.status === activeStatus;

            const show = matchQ && matchS;
            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        if (countEl) countEl.textContent = `Menampilkan ${visible} member`;
    }

    searchInput.addEventListener('input', applyFilter);

    window.filterStatus = function (status, btn) {
        activeStatus = status;
        document.querySelectorAll('.pill').forEach(b => {
            b.classList.remove('active', 'bg-olive', 'text-white', 'border-olive');
        });
        btn.classList.add('active', 'bg-olive', 'text-white', 'border-olive');
        applyFilter();
    };
});
</script>
@endpush