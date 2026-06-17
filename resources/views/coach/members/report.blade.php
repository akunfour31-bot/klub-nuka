@extends('layouts.dashboard')
@section('title', 'Unduh Rapor — Klub Nuka')

@section('content')

{{-- ── HEADER ──────────────────────────────────────────── --}}
<div class="mb-8">
    <h1 class="font-display text-[30px] font-normal text-olive">
        Unduh <em class="italic font-light">Rapor Kesehatan</em>
    </h1>
    <p class="text-[12.5px] text-stone font-light mt-1">
        Ekspor riwayat pengecekan dalam format PDF
    </p>
</div>

@if ($metrics->isEmpty())

{{-- ── NO DATA ──────────────────────────────────────────── --}}
<div class="card py-14 text-center">
    <div class="w-14 h-14 border-2 border-cream-deep rounded-full
                flex items-center justify-center mx-auto mb-4">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
            <path d="M9 2H5a2 2 0 00-2 2v16a2 2 0 002 2h14a2 2 0 002-2V7l-5-5H9Z"
                  stroke="#C9BFB3" stroke-width="1.5" stroke-linejoin="round"/>
            <path d="M14 2v5h5" stroke="#C9BFB3"
                  stroke-width="1.5" stroke-linejoin="round"/>
        </svg>
    </div>
    <p class="font-display text-xl font-normal text-olive mb-2">
        Belum ada data untuk diekspor
    </p>
    <p class="text-sm text-stone font-light">
        Lakukan sesi timbang terlebih dahulu bersama Coach Anda.
    </p>
</div>

@else

{{-- ── INFO RAPOR ───────────────────────────────────────── --}}
<div class="grid grid-cols-1 lg:grid-cols-[1fr_1.6fr] gap-5">

    {{-- Kartu info --}}
    <div class="card">
        <div class="text-[14.5px] font-semibold text-olive mb-5">
            Informasi Rapor
        </div>
        <div class="space-y-3.5">
            @foreach ([
                ['Nama Member',    $user->name],
                ['Total Sesi',     $metrics->count() . ' pengecekan'],
                ['Periode',
                    $metrics->last()->checked_at->format('d M Y') .
                    ' — ' .
                    $metrics->first()->checked_at->format('d M Y')],
                ['Berat Awal',
                    number_format($metrics->last()->weight, 1) . ' kg'],
                ['Berat Terkini',
                    number_format($metrics->first()->weight, 1) . ' kg'],
                ['Perubahan',
                    (function() use ($metrics) {
                        $diff = round(
                            $metrics->last()->weight - $metrics->first()->weight, 1
                        );
                        return ($diff > 0 ? '−' : '+') . abs($diff) . ' kg';
                    })()],
            ] as [$lbl, $val])
            <div class="flex justify-between items-center py-2.5
                        border-b border-cream-deep last:border-0">
                <span class="text-[12.5px] text-stone font-light">{{ $lbl }}</span>
                <span class="text-[13px] font-medium text-olive">{{ $val }}</span>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Tombol generate + isi rapor --}}
    <div class="space-y-4">

        {{-- Banner Sprint 4 --}}
        <div class="bg-olive rounded-xl p-6 relative overflow-hidden">
            <div class="absolute -top-10 -right-10 w-32 h-32 bg-white/[.04]
                        rounded-full"></div>
            <div class="relative z-10">
                <div class="text-[10px] font-bold tracking-[.12em] uppercase
                            text-white/50 mb-3">
                    Fitur PDF — Tersedia di Sprint 4
                </div>
                <div class="font-display text-[22px] font-normal text-white mb-2">
                    Generate Rapor PDF
                </div>
                <p class="text-[13px] text-white/55 font-light leading-relaxed mb-5">
                    Rapor kesehatan lengkap dengan grafik progres, tabel riwayat,
                    catatan Coach, dan kalkulasi BMI/BMR — siap cetak dalam format PDF.
                </p>
                <button disabled
                        class="flex items-center gap-2 px-6 py-2.5 bg-white/20
                               text-white/60 text-sm font-semibold rounded-lg
                               cursor-not-allowed border border-white/20">
                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
                        <path d="M7 1.5v7M4.5 6l2.5 2.5L9.5 6"
                              stroke="rgba(255,255,255,.6)"
                              stroke-width="1.4" stroke-linecap="round"
                              stroke-linejoin="round"/>
                        <path d="M2 11h10" stroke="rgba(255,255,255,.6)"
                              stroke-width="1.4" stroke-linecap="round"/>
                    </svg>
                    Generate PDF (Sprint 4)
                </button>
            </div>
        </div>

        {{-- Isi rapor yang akan ada --}}
        <div class="card">
            <div class="text-[13px] font-semibold text-olive mb-4">
                Rapor akan mencakup:
            </div>
            <div class="space-y-2.5">
                @foreach ([
                    'Ringkasan kesehatan mingguan (BMI, berat, lemak %)',
                    'Grafik tren berat badan sejak bergabung',
                    'Tabel riwayat pengecekan lengkap',
                    'Komposisi tubuh (otot, tulang, air, visceral)',
                    'Kalkulasi BMR harian (Mifflin-St Jeor)',
                    'Catatan dan rekomendasi dari Coach',
                ] as $item)
                <div class="flex items-center gap-3 text-[13px] text-muted font-light">
                    <div class="w-4 h-4 rounded-full bg-olive/[.08] flex items-center
                                justify-center shrink-0">
                        <svg width="8" height="8" viewBox="0 0 8 8" fill="none">
                            <path d="M1.5 4l1.8 1.8 3.2-3.2"
                                  stroke="#3D4A20" stroke-width="1.2"
                                  stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    {{ $item }}
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- ── PREVIEW TABEL SINGKAT ────────────────────────────── --}}
<div class="card mt-5">
    <div class="flex justify-between items-center mb-5">
        <div class="text-[14.5px] font-semibold text-olive">
            Preview Data yang Akan Diekspor
        </div>
        <span class="text-[11.5px] text-stone font-light">
            {{ $metrics->count() }} sesi
        </span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr>
                    @foreach (['Tanggal','Berat','BMI','Lemak %','Otot','Air %','BMR','Status'] as $h)
                    <th class="text-left text-[9.5px] font-bold uppercase tracking-[.09em]
                               text-stone px-3 py-2 bg-cream-dark whitespace-nowrap
                               first:rounded-l-lg last:rounded-r-lg">
                        {{ $h }}
                    </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach ($metrics as $m)
                <tr class="border-t border-cream-deep">
                    <td class="px-3 py-3 text-[12.5px] font-light whitespace-nowrap">
                        {{ $m->checked_at->format('d M Y') }}
                    </td>
                    <td class="px-3 py-3 text-[12.5px] font-light">
                        {{ number_format($m->weight, 1) }} kg
                    </td>
                    <td class="px-3 py-3 text-[12.5px] font-light">
                        {{ $m->bmi ?? '—' }}
                    </td>
                    <td class="px-3 py-3 text-[12.5px] font-light">
                        {{ $m->body_fat_percentage
                            ? number_format($m->body_fat_percentage, 1) . '%' : '—' }}
                    </td>
                    <td class="px-3 py-3 text-[12.5px] font-light">
                        {{ $m->muscle_mass
                            ? number_format($m->muscle_mass, 1) . ' kg' : '—' }}
                    </td>
                    <td class="px-3 py-3 text-[12.5px] font-light">
                        {{ $m->water_percentage
                            ? number_format($m->water_percentage, 1) . '%' : '—' }}
                    </td>
                    <td class="px-3 py-3 text-[12.5px] font-light whitespace-nowrap">
                        {{ $m->bmr
                            ? number_format($m->bmr, 0, ',', '.') . ' kkal' : '—' }}
                    </td>
                    <td class="px-3 py-3">
                        @if ($m->bmi_status)
                            <span class="chip chip-{{ $m->bmi_status_color }} text-[11px]">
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
</div>

@endif

@endsection