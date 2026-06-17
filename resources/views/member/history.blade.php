@extends('layouts.dashboard')
@section('title', 'Riwayat Data — Klub Nuka')

@section('content')

{{-- ── HEADER ──────────────────────────────────────────── --}}
<div class="flex justify-between items-start mb-8">
    <div>
        <h1 class="font-display text-[30px] font-normal text-olive">
            Riwayat <em class="italic font-light">Data Lengkap</em>
        </h1>
        <p class="text-[12.5px] text-stone font-light mt-1">
            Semua sesi pengecekan sejak bergabung
        </p>
    </div>
    <div class="flex flex-col gap-2.5 sm:flex-row sm:items-center">
         {{-- Tombol Unduh PDF --}}
         <button type="button" 
                class="flex items-center gap-2 px-5 py-2.5 bg-olive text-white
                    text-[12.5px] font-semibold rounded-lg hover:bg-olive-mid
                    transition-colors"
                title="Unduh Rapor PDF"
                onclick="openDownloadConfirmModal()">
            <svg width="13" height="13" viewBox="0 0 13 13" fill="none">
                <path d="M6.5 1.5v7M4 6l2.5 2.5L9 6" stroke="white"
                      stroke-width="1.4" stroke-linecap="round"
                      stroke-linejoin="round"/>
                <path d="M1.5 10.5h10" stroke="white"
                      stroke-width="1.4" stroke-linecap="round"/>
            </svg>
            Unduh PDF
        </button>
    </div>

</div>

{{-- ── STATISTIK CEPAT ──────────────────────────────────── --}}
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-3 mb-5 animate-stagger">
    @php
    $pills = [
        ['Total Sesi',       $totalSessions . ' pengecekan',             'bg-olive text-white'],
        ['Berat Awal',       $oldestMetric ? number_format($oldestMetric->weight,1).' kg' : '—', 'card'],
        ['Berat Terkini',    $latestMetric ? number_format($latestMetric->weight,1).' kg' : '—', 'card'],
        ['Total Perubahan',
            $weightLoss !== null
                ? ($weightLoss >= 0 ? '−' : '+') . abs($weightLoss) . ' kg'
                : '—',
            $weightLoss > 0 ? 'bg-green-900/10 border border-green-800/20 text-green-800'
                            : 'card'],
    ];
    @endphp
    @foreach ($pills as [$lbl, $val, $cls])
    <div class="{{ str_contains($cls,'card') ? 'card' : $cls }}
                rounded-xl p-4 transition-smooth hover-lift
                {{ str_contains($cls,'card') ? 'hover:shadow-md' : 'hover:shadow-lg' }}">
        <div class="text-[11px] font-medium mb-1.5
                    {{ str_contains($cls,'text-white') ? 'text-white/60' : 'text-stone' }}">
            {{ $lbl }}
        </div>
        <div class="font-display text-[26px] font-semibold leading-none
                    {{ str_contains($cls,'text-white') ? 'text-white' : 'text-olive' }}
                    {{ str_contains($cls,'text-green') ? 'text-green-800' : '' }}">
            {{ $val }}
        </div>
    </div>
    @endforeach
</div>

{{-- ── PANEL TABEL ─────────────────────────────────────── --}}
<div class="card">

    {{-- Toolbar filter --}}
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-5">
        <div class="text-[14.5px] font-semibold text-olive">
            Semua Sesi Pengecekan
        </div>
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
            {{-- Search --}}
            <div class="relative">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"
                     width="13" height="13" viewBox="0 0 13 13" fill="none">
                    <circle cx="5.5" cy="5.5" r="3.5" stroke="#9E9E8C" stroke-width="1.2"/>
                    <path d="M8 8l2.5 2.5" stroke="#9E9E8C"
                          stroke-width="1.2" stroke-linecap="round"/>
                </svg>
                <input id="searchInput"
                       type="text"
                       placeholder="Cari tanggal..."
                       class="pl-8 pr-4 py-2 text-[12.5px] font-light
                              border border-cream-deep rounded-lg bg-cream-dark
                              focus:outline-none focus:border-olive focus:bg-cream
                              transition-all w-full sm:w-44">
            </div>
            {{-- Filter Status --}}
            <select id="statusFilter"
                    class="px-3 py-2 text-[12.5px] font-light
                           border border-cream-deep rounded-lg bg-cream-dark
                           focus:outline-none focus:border-olive appearance-none
                           cursor-pointer pr-8 w-full sm:w-auto">
                <option value="">Semua Status</option>
                <option value="normal">Normal</option>
                <option value="overweight">Overweight</option>
                <option value="obesitas">Obesitas</option>
                <option value="kurus">Kurus</option>
            </select>
        </div>
    </div>

    @if ($metrics->isEmpty())
    <div class="py-12 text-center text-stone text-sm font-light">
        Belum ada data pengecekan.
    </div>
    @else

    {{-- Tabel --}}
    <div class="responsive-table overflow-x-auto">
        <table class="w-full" id="historyTable">
            <thead>
                <tr>
                    @foreach ([
                        '#', 'Tanggal', 'Berat', 'BMI', 'Lemak %', 'Otot',
                        'Air %', 'Visceral', 'Usia Meta.', 'BMR (kkal)',
                        'Physical', 'Status'
                    ] as $h)
                    <th class="text-left text-[9.5px] font-bold uppercase
                               tracking-[.09em] text-stone px-2.5 py-2.5
                               bg-cream-dark whitespace-nowrap
                               first:rounded-l-lg last:rounded-r-lg">
                        {{ $h }}
                    </th>
                    @endforeach
                </tr>
            </thead>
            <tbody id="historyBody">
                @foreach ($metrics as $i => $m)
                <tr class="metric-row border-t border-cream-deep"
                    data-status="{{ $m->bmi_status ?? '' }}"
                    data-search="{{ strtolower($m->checked_at->format('d M Y')) }}">

                    <td data-title="#" class="px-2.5 py-3 text-[12px] text-stone font-light">
                        {{ $metrics->count() - $i }}
                    </td>
                    <td data-title="Tanggal" class="px-2.5 py-3 text-[12.5px] whitespace-nowrap
                               {{ $i === 0 ? 'font-semibold text-olive' : 'font-light' }}">
                        {{ $m->checked_at->format('d M Y') }}
                    </td>
                    <td data-title="Berat" class="px-2.5 py-3 text-[12.5px] font-medium">
                        {{ number_format($m->weight, 1) }} kg
                    </td>
                    <td data-title="BMI" class="px-2.5 py-3 text-[12.5px] font-light">
                        {{ $m->bmi ?? '—' }}
                    </td>
                    <td data-title="Lemak %" class="px-2.5 py-3 text-[12.5px] font-light">
                        {{ $m->body_fat_percentage
                            ? number_format($m->body_fat_percentage, 1) . '%' : '—' }}
                    </td>
                    <td data-title="Otot" class="px-2.5 py-3 text-[12.5px] font-light whitespace-nowrap">
                        {{ $m->muscle_mass
                            ? number_format($m->muscle_mass, 1) . ' kg' : '—' }}
                    </td>
                    <td data-title="Air %" class="px-2.5 py-3 text-[12.5px] font-light">
                        {{ $m->water_percentage
                            ? number_format($m->water_percentage, 1) . '%' : '—' }}
                    </td>
                    <td data-title="Visceral" class="px-2.5 py-3 text-[12.5px] font-light text-center">
                        {{ $m->visceral_fat ? 'Lv. ' . $m->visceral_fat : '—' }}
                    </td>
                    <td data-title="Usia Meta." class="px-2.5 py-3 text-[12.5px] font-light text-center">
                        {{ $m->metabolic_age ? $m->metabolic_age . ' thn' : '—' }}
                    </td>
                    <td data-title="BMR" class="px-2.5 py-3 text-[12.5px] font-light whitespace-nowrap">
                        {{ $m->bmr
                            ? number_format($m->bmr, 0, ',', '.') : '—' }}
                    </td>
                    <td data-title="Physical" class="px-2.5 py-3 text-[12.5px] font-light">
                        {{ $m->physical_rating_label ?? '—' }}
                    </td>
                    <td data-title="Status" class="px-2.5 py-3">
                        @if ($m->bmi_status)
                            <span class="chip chip-{{ $m->bmi_status_color }}
                                         text-[11px] whitespace-nowrap">
                                {{ $m->bmi_status_label }}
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

    {{-- Counter hasil filter --}}
    <div class="mt-4 pt-3 border-t border-cream-deep flex justify-between
                items-center text-[12px] text-stone font-light">
        <span id="rowCount">Menampilkan {{ $metrics->count() }} sesi</span>
        <span>Klik header untuk urutkan (segera hadir)</span>
    </div>

    @endif
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput  = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    const rows         = document.querySelectorAll('.metric-row');
    const rowCount     = document.getElementById('rowCount');

    function filterRows () {
        const q      = searchInput.value.toLowerCase().trim();
        const status = statusFilter.value;
        let   visible = 0;

        rows.forEach(row => {
            const matchQ = !q || row.dataset.search.includes(q) ||
                           row.textContent.toLowerCase().includes(q);
            const matchS = !status || row.dataset.status === status;
            const show   = matchQ && matchS;

            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        if (rowCount) {
            rowCount.textContent = `Menampilkan ${visible} sesi`;
        }
    }

    searchInput.addEventListener('input',  filterRows);
    statusFilter.addEventListener('change', filterRows);
});
</script>
@endpush