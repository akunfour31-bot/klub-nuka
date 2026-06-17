@extends('layouts.dashboard')

@section('title', 'Dashboard Coach — Klub Nuka')

@section('content')

<div class="flex justify-between items-start mb-8">
    <div>
        <h1 class="font-display text-[30px] font-normal text-olive">
            Dashboard <em class="italic font-light">Coach</em>
        </h1>
        <p class="text-[12.5px] text-stone font-light mt-1">
            Monitoring seluruh member aktif &mdash;
            {{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMMM YYYY') }}
        </p>
    </div>
</div>

{{-- Statistik cepat --}}
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-3.5 mb-6 animate-stagger">
    <div class="bg-olive rounded-xl p-5 transition-smooth hover-lift">
        <div class="text-[11px] font-medium text-white/50 mb-1.5">Total Member Aktif</div>
        <div class="font-display text-[34px] font-semibold text-white leading-none">
            {{ $totalMembers }}
        </div>
    </div>
    <div class="metric-card transition-smooth hover-lift">
        <div class="text-[11px] font-medium text-stone mb-1.5">Timbang Minggu Ini</div>
        <div class="font-display text-[34px] font-semibold text-olive leading-none">
            {{ $checkedThisWeek }}
        </div>
        <div class="text-[11.5px] text-stone mt-1 font-light">
            dari {{ $totalMembers }} member
        </div>
    </div>
    <div class="metric-card transition-smooth hover-lift">
        <div class="text-[11px] font-medium text-stone mb-1.5">Belum Timbang 7+ Hari</div>
        <div class="font-display text-[34px] font-semibold leading-none
                    {{ $overdue->count() > 0 ? 'text-red-800' : 'text-olive' }}">
            {{ $overdue->count() }}
        </div>
        @if ($overdue->count() > 0)
        <div class="text-[11.5px] text-red-700 mt-1 font-medium">Perlu follow-up</div>
        @endif
    </div>
    <div class="metric-card transition-smooth hover-lift">
        <div class="text-[11px] font-medium text-stone mb-1.5">Member Baru Bulan Ini</div>
        <div class="font-display text-[34px] font-semibold text-olive leading-none">
            —
        </div>
        <div class="text-[11.5px] text-stone mt-1 font-light">Sprint 2B</div>
    </div>
</div>

{{-- Alert member overdue --}}
@if ($overdue->count() > 0)
<div class="flex items-center gap-3.5 px-5 py-3.5 rounded-lg mb-5
            bg-red-900/[.05] border border-red-900/[.12]">
    <div class="w-2 h-2 rounded-full bg-red-600 shrink-0"></div>
    <div class="text-[13px] text-red-800 font-medium">
        {{ $overdue->count() }} member belum melakukan timbang lebih dari 7 hari
        — segera lakukan follow-up.
    </div>
    <button class="ml-auto px-4 py-1.5 bg-red-600 text-white text-xs font-semibold
                   rounded-lg hover:bg-red-700 transition">
        Lihat Semua
    </button>
</div>
@endif

{{-- Tabel Member --}}
<div class="card">
    <div class="flex justify-between items-center mb-5">
        <div>
            <div class="text-[14.5px] font-semibold text-olive">
                Monitoring Member Aktif
            </div>
            <div class="text-[11.5px] text-stone font-light mt-0.5">
                Dashboard Coach lengkap hadir di Sprint 2B
            </div>
        </div>
    </div>

    {{-- Header tabel (Ditambahkan kolom AKSI di paling kanan) --}}
    <div class="flex flex-col gap-3 px-4 py-2 bg-cream-dark rounded-lg mb-1 sm:flex-row sm:items-center">
        <div class="w-9"></div>
        <div class="w-full sm:flex-[2] text-[10px] font-bold uppercase tracking-[.08em] text-stone sm:ml-2.5">
            Nama Member
        </div>
        <div class="w-full sm:flex-1 text-left sm:text-center text-[10px] font-bold uppercase tracking-[.08em] text-stone">
            Berat Terkini
        </div>
        <div class="w-full sm:flex-1 text-left sm:text-center text-[10px] font-bold uppercase tracking-[.08em] text-stone">
            BMI
        </div>
        <div class="w-full sm:flex-1 text-left sm:text-center text-[10px] font-bold uppercase tracking-[.08em] text-stone">
            Timbang Terakhir
        </div>
        <div class="w-full sm:flex-1 text-left sm:text-center text-[10px] font-bold uppercase tracking-[.08em] text-stone">
            Status
        </div>
        <div class="w-full sm:flex-1 text-left sm:text-center text-[10px] font-bold uppercase tracking-[.08em] text-stone">
            Aksi
        </div>
    </div>

    @forelse ($members as $member)
    @php
        $lastMetric  = $member->healthMetrics->first();
        $isOverdue   = $overdue->contains('id', $member->id);
        $bgColors    = ['#5C6E2E','#3A6B8B','#8B2635','#6B4FA0','#2D6A4F','#B8966E'];
        $bgColor     = $bgColors[$loop->index % count($bgColors)];
    @endphp
    
    {{-- Baris member kembali menggunakan DIV dengan JS klik yang aman untuk layout --}}
    <div onclick="window.location='{{ route('coach.members.show', $member->id) }}'"
         class="flex flex-col gap-3 px-4 py-3 rounded-lg cursor-pointer
                transition-colors hover:bg-cream
                {{ $isOverdue ? 'bg-red-900/[.025]' : '' }} sm:flex-row sm:items-center">
                
        {{-- Avatar --}}
        <div class="w-9 h-9 rounded-full flex items-center justify-center
                    text-[11px] font-bold text-white shrink-0"
             style="background: {{ $bgColor }};">
            {{ $member->initials }}
        </div>
        
        {{-- Nama --}}
        <div class="w-full sm:flex-[2] sm:ml-2.5">
            <div class="text-[13px] font-medium text-[#1A1A14] flex flex-wrap items-center gap-2">
                {{ $member->name }}
                @if ($isOverdue)
                    <span class="flex items-center gap-1 bg-red-900/10 text-red-800
                                 text-[10px] font-bold px-2 py-0.5 rounded-full">
                        <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span>
                        Overdue
                    </span>
                @endif
            </div>
            <div class="text-[11px] text-stone font-light mt-0.5">
                {{ $member->gender_label }} &middot;
                {{ $member->age }} thn &middot;
                {{ $member->height }} cm
            </div>
        </div>
        
        {{-- Berat --}}
        <div class="w-full sm:flex-1 sm:text-center">
            <div class="text-[13px] font-medium text-[#1A1A14]">
                {{ $lastMetric ? number_format($lastMetric->weight, 1) . ' kg' : '—' }}
            </div>
        </div>
        
        {{-- BMI --}}
        <div class="w-full sm:flex-1 sm:text-center">
            <div class="text-[13px] font-medium text-[#1A1A14]">
                {{ $lastMetric?->bmi ?? '—' }}
            </div>
        </div>
        
        {{-- Timbang terakhir --}}
        <div class="w-full sm:flex-1 sm:text-center">
            <div class="text-[13px] {{ $isOverdue ? 'text-red-700 font-medium' : 'text-[#1A1A14] font-light' }}">
                {{ $lastMetric
                    ? $lastMetric->checked_at->diffForHumans()
                    : 'Belum pernah' }}
            </div>
        </div>
        
        {{-- Status --}}
        <div class="w-full sm:flex-1 sm:text-center">
            @if ($lastMetric?->bmi_status)
                <span class="chip chip-{{ $lastMetric->bmi_status_color }}">
                    {{ $lastMetric->bmi_status_label }}
                </span>
            @else
                <span class="text-stone text-xs">—</span>
            @endif
        </div>

        {{-- Kolom Tombol Input --}}
        <div class="w-full sm:flex-1 sm:text-center">
            <a href="{{ route('coach.metrics.create', ['member_id' => $member->id]) }}"
               onclick="event.stopPropagation()"
               class="btn-sm text-center inline-block select-none">
                Input
            </a>
        </div>
    </div>
    @empty
    <div class="py-8 text-center text-stone text-sm font-light">
        Belum ada member terdaftar.
    </div>
    @endforelse
</div>

@endsection