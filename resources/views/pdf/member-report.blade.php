<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
/* ── RESET & BASE ─────────────────────────────────── */
* { margin: 0; padding: 0; box-sizing: border-box; }

@page {
    margin: 15mm 14mm 20mm 14mm;
}

body {
    font-family: 'DejaVu Sans', sans-serif;
    font-size: 10px;
    color: #1A1A14;
    line-height: 1.5;
    background: #FFFFFF;
}

/* ── UTILITIES ────────────────────────────────────── */
.olive       { color: #3D4A20; }
.muted       { color: #6B6B5A; }
.stone       { color: #9E9E8C; }
.green       { color: #2D6A4F; }
.danger      { color: #8B2635; }
.bold        { font-weight: bold; }
.center      { text-align: center; }
.right       { text-align: right; }
.upper       { text-transform: uppercase; letter-spacing: 0.08em; }
.small       { font-size: 9px; }
.mt-4        { margin-top: 3px; }
.mt-8        { margin-top: 6px; }
.mt-12       { margin-top: 10px; }
.mt-16       { margin-top: 12px; }
.mt-20       { margin-top: 14px; }

/* ── HEADER ───────────────────────────────────────── */
.header-table { width: 100%; border-bottom: 2px solid #3D4A20; padding-bottom: 10px; margin-bottom: 12px; }
.brand-name   { font-size: 26px; font-weight: bold; color: #3D4A20; letter-spacing: 0.02em; line-height: 1; }
.brand-sub    { font-size: 8px; color: #9E9E8C; letter-spacing: 0.12em; margin-top: 2px; }
.doc-title    { font-size: 14px; font-weight: bold; color: #3D4A20; }
.status-badge {
    display: inline-block;
    padding: 3px 12px;
    border-radius: 3px;
    font-size: 8px;
    font-weight: bold;
    letter-spacing: 0.04em;
}
.badge-normal     { background: #2D6A4F; color: #fff; }
.badge-overweight { background: #B8966E; color: #fff; }
.badge-obesitas   { background: #8B2635; color: #fff; }
.badge-kurus      { background: #5B8DB0; color: #fff; }
.badge-default    { background: #9E9E8C; color: #fff; }

/* ── MEMBER INFO ──────────────────────────────────── */
.info-table {
    width: 100%;
    background: #F0EBE0;
    border-radius: 5px;
    padding: 10px 12px;
    margin-bottom: 12px;
}
.info-label { font-size: 8px; color: #9E9E8C; text-transform: uppercase; letter-spacing: 0.07em; }
.info-value { font-size: 10px; color: #1A1A14; font-weight: bold; margin-top: 1px; }

/* ── SECTION TITLE ────────────────────────────────── */
.sec-title {
    font-size: 8px;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    color: #9E9E8C;
    border-bottom: 1px solid #E3DBD0;
    padding-bottom: 4px;
    margin-bottom: 8px;
}

/* ── METRIC BOXES ─────────────────────────────────── */
.metric-box {
    background: #F0EBE0;
    border-radius: 4px;
    padding: 10px 8px;
    text-align: center;
}
.metric-box.dark {
    background: #3D4A20;
}
.metric-num  { font-size: 22px; font-weight: bold; color: #3D4A20; line-height: 1; }
.metric-num.white { color: #ffffff; }
.metric-lbl  { font-size: 8px; color: #9E9E8C; margin-top: 2px; text-transform: uppercase; letter-spacing: 0.04em; }
.metric-lbl.white { color: rgba(255,255,255,0.6); }
.metric-change { font-size: 8.5px; margin-top: 2px; font-weight: bold; }

/* ── CHART AREA ───────────────────────────────────── */
.chart-wrap {
    background: #FAF7F2;
    border: 1px solid #E3DBD0;
    border-radius: 4px;
    padding: 8px;
    margin-bottom: 12px;
}

/* ── COMPOSITION TABLE ────────────────────────────── */
.comp-row { margin-bottom: 6px; }
.comp-name { font-size: 9.5px; color: #6B6B5A; width: 110px; display: inline-block; }
.comp-bar-track {
    display: inline-block;
    width: 150px;
    height: 3px;
    background: #E3DBD0;
    border-radius: 2px;
    vertical-align: middle;
    margin: 0 6px;
}
.comp-bar-fill {
    height: 3px;
    border-radius: 2px;
    display: block;
}
.comp-val { font-size: 9.5px; font-weight: bold; color: #3D4A20; }

/* ── HISTORY TABLE ────────────────────────────────── */
.hist-table { width: 100%; border-collapse: collapse; font-size: 9px; }
.hist-table thead th {
    background: #F0EBE0;
    color: #9E9E8C;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    font-size: 7.5px;
    padding: 5px 4px;
    text-align: center;
    font-weight: bold;
}
.hist-table tbody td {
    padding: 6px 4px;
    border-bottom: 1px solid #E3DBD0;
    color: #1A1A14;
    font-size: 9px;
    text-align: center;
}
.hist-table tbody td:first-child {
    text-align: left;
    font-weight: 600;
}
.hist-table tbody tr:last-child td { border-bottom: none; }
.hist-table tbody tr.first-row td { font-weight: bold; color: #3D4A20; }

/* ── STATUS CHIPS ─────────────────────────────────── */
.chip {
    display: inline-block;
    padding: 2px 8px;
    border-radius: 3px;
    font-size: 8.5px;
    font-weight: bold;
}
.chip-normal     { background: rgba(45,106,79,0.1);  color: #2D6A4F; }
.chip-overweight { background: rgba(184,150,110,0.1);color: #8B6B2B; }
.chip-obesitas   { background: rgba(139,38,53,0.1);  color: #8B2635; }
.chip-kurus      { background: rgba(91,141,176,0.1); color: #2B6A9E; }

/* ── NOTES BOX ────────────────────────────────────── */
.notes-box {
    background: rgba(61,74,32,0.05);
    border-left: 2px solid #3D4A20;
    border-radius: 2px;
    padding: 8px 10px;
    font-style: italic;
    color: #6B6B5A;
    font-size: 10px;
    line-height: 1.5;
}

/* ── FOOTER ───────────────────────────────────── */
.footer-line {
    border-top: 1px solid #E3DBD0;
    padding-top: 8px;
    margin-top: 12px;
}
</style>
</head>
<body>

{{-- ══════════════════════════════════════════════════
     HEADER
══════════════════════════════════════════════════ --}}
<table class="header-table" cellspacing="0" cellpadding="0">
    <tr>
        <td style="width:50%;">
            <div class="brand-name">nuka</div>
            <div class="brand-sub">Klub Nuka &mdash; Cafe Herbalife Jambi</div>
        </td>
        <td style="width:50%; text-align:right; vertical-align:top;">
            <div class="doc-title">Rapor Kesehatan</div>
            <div class="small stone mt-4">
                Dicetak: {{ now()->format('d M Y, H:i') }}
                @if (isset($coachName))
                    &nbsp;&middot;&nbsp; Coach: {{ $coachName }}
                @endif
            </div>
            <div class="mt-4">
                @php
                $badgeClass = match($latestMetric?->bmi_status) {
                    'normal'     => 'badge-normal',
                    'overweight' => 'badge-overweight',
                    'obesitas'   => 'badge-obesitas',
                    'kurus'      => 'badge-kurus',
                    default      => 'badge-default',
                };
                @endphp
                <span class="status-badge {{ $badgeClass }}">
                    {{ strtoupper($latestMetric?->bmi_status_label ?? 'BELUM ADA DATA') }}
                </span>
            </div>
        </td>
    </tr>
</table>

{{-- ══════════════════════════════════════════════════
     INFO MEMBER
══════════════════════════════════════════════════ --}}
<table class="info-table" cellspacing="0" cellpadding="0">
    <tr>
        @foreach ([
            ['Nama Member',  $user->name],
            ['Jenis Kelamin & Usia', $user->gender_label . ' · ' . ($user->age ?? '—') . ' thn'],
            ['Tinggi Badan', $user->height ? $user->height . ' cm' : '—'],
            ['Periode Data',
                $oldestMetric && $latestMetric
                    ? $oldestMetric->checked_at->format('d M Y') . ' – ' . $latestMetric->checked_at->format('d M Y')
                    : '—'],
        ] as [$lbl, $val])
        <td style="width:25%; padding-right:12px; vertical-align:top;">
            <div class="info-label">{{ $lbl }}</div>
            <div class="info-value">{{ $val }}</div>
        </td>
        @endforeach
    </tr>
</table>

@if (! $latestMetric)
{{-- NO DATA STATE --}}
<div class="center" style="padding: 40px 0; color: #9E9E8C;">
    <div style="font-size: 14px; font-weight: bold; color: #3D4A20; margin-bottom: 8px;">
        Belum Ada Data Pengecekan
    </div>
    <div>Lakukan sesi timbang bersama Coach untuk memulai monitoring kesehatan Anda.</div>
</div>

@else

{{-- ══════════════════════════════════════════════════
     RINGKASAN MINGGU INI
══════════════════════════════════════════════════ --}}
<div class="sec-title">Ringkasan Data Terkini</div>

<table cellspacing="0" cellpadding="0" style="width:100%; margin-bottom:12px;">
    <tr>
        {{-- Berat Badan --}}
        <td style="width:25%; padding-right:6px;">
            <div class="metric-box dark">
                <div class="metric-num white">
                    {{ number_format($latestMetric->weight, 1) }}
                    <span style="font-size:12px; font-weight:normal; color:rgba(255,255,255,0.6);"> kg</span>
                </div>
                <div class="metric-lbl white">Berat Badan</div>
                @if ($weightChange !== null)
                <div class="metric-change" style="color:{{ $weightChange >= 0 ? '#90EE90' : '#FF9999' }};">
                    {{ $weightChange >= 0 ? '↓' : '↑' }} {{ abs($weightChange) }} kg total
                </div>
                @endif
            </div>
        </td>
        {{-- BMI --}}
        <td style="width:25%; padding-right:6px;">
            <div class="metric-box">
                <div class="metric-num">{{ $latestMetric->bmi ?? '—' }}</div>
                <div class="metric-lbl">BMI</div>
                <div class="metric-change {{ match($latestMetric->bmi_status) {
                    'normal' => 'green', 'kurus' => 'olive', default => 'danger'
                } }}">
                    {{ $latestMetric->bmi_status_label ?? '—' }}
                </div>
            </div>
        </td>
        {{-- Lemak % --}}
        <td style="width:25%; padding-right:6px;">
            <div class="metric-box">
                <div class="metric-num">
                    {{ $latestMetric->body_fat_percentage
                        ? number_format($latestMetric->body_fat_percentage, 1)
                        : '—' }}
                    @if ($latestMetric->body_fat_percentage)
                    <span style="font-size:12px;font-weight:normal;color:#9E9E8C;">%</span>
                    @endif
                </div>
                <div class="metric-lbl">% Lemak Tubuh</div>
            </div>
        </td>
        {{-- BMR --}}
        <td style="width:25%;">
            <div class="metric-box">
                <div class="metric-num" style="font-size:20px;">
                    {{ $latestMetric->bmr
                        ? number_format($latestMetric->bmr, 0, ',', '.')
                        : '—' }}
                </div>
                <div class="metric-lbl">BMR (kkal/hari)</div>
                <div class="metric-change stone">Mifflin-St Jeor</div>
            </div>
        </td>
    </tr>
</table>

{{-- ══════════════════════════════════════════════════
     GRAFIK BERAT BADAN (SVG)
══════════════════════════════════════════════════ --}}
@if (! empty($chartData['points']) && count($chartData['points']) >= 2)
<div class="sec-title">Grafik Perkembangan Berat Badan</div>
<div class="chart-wrap">
    <svg width="{{ $chartData['chartW'] }}" height="{{ $chartData['chartH'] }}"
         xmlns="http://www.w3.org/2000/svg">

        {{-- Background --}}
        <rect width="{{ $chartData['chartW'] }}" height="{{ $chartData['chartH'] }}"
              fill="#FAF7F2" rx="3"/>

        {{-- Grid lines & Y labels --}}
        @foreach ($chartData['gridLines'] as $gl)
        <line x1="{{ $chartData['pLeft'] }}" y1="{{ $gl['y'] }}"
              x2="{{ $chartData['chartW'] - 10 }}" y2="{{ $gl['y'] }}"
              stroke="#E3DBD0" stroke-width="1"/>
        <text x="{{ $chartData['pLeft'] - 4 }}" y="{{ $gl['y'] + 3 }}"
              font-family="DejaVu Sans" font-size="7"
              fill="#9E9E8C" text-anchor="end">
            {{ $gl['label'] }}
        </text>
        @endforeach

        {{-- Area fill --}}
        <path d="{{ $chartData['areaPath'] }}"
              fill="rgba(61,74,32,0.08)"/>

        {{-- Line --}}
        <path d="{{ $chartData['linePath'] }}"
              fill="none" stroke="#3D4A20" stroke-width="2"
              stroke-linecap="round" stroke-linejoin="round"/>

        {{-- Dots & labels --}}
        @foreach ($chartData['points'] as $i => $pt)
        {{-- Date label below --}}
        @if (count($chartData['points']) <= 12)
        <text x="{{ $pt['x'] }}" y="{{ $chartData['plotB'] + 14 }}"
              font-family="DejaVu Sans" font-size="7.5"
              fill="#9E9E8C" text-anchor="middle">
            {{ $pt['date'] }}
        </text>
        @elseif ($i % 2 === 0)
        <text x="{{ $pt['x'] }}" y="{{ $chartData['plotB'] + 14 }}"
              font-family="DejaVu Sans" font-size="7"
              fill="#9E9E8C" text-anchor="middle">
            {{ $pt['date'] }}
        </text>
        @endif

        {{-- Dot --}}
        <circle cx="{{ $pt['x'] }}" cy="{{ $pt['y'] }}"
                r="{{ $i === count($chartData['points']) - 1 ? '5' : '3.5' }}"
                fill="{{ $i === count($chartData['points']) - 1 ? '#3D4A20' : '#3D4A20' }}"
                stroke="#FAF7F2"
                stroke-width="{{ $i === count($chartData['points']) - 1 ? '2' : '1.5' }}"/>

        {{-- Weight label di atas dot (hanya titik pertama, terakhir, dan setiap 2) --}}
        @if ($i === 0 || $i === count($chartData['points']) - 1 ||
             (count($chartData['points']) <= 8))
        <text x="{{ $pt['x'] }}" y="{{ $pt['y'] - 8 }}"
              font-family="DejaVu Sans" font-size="7.5"
              fill="#3D4A20" text-anchor="middle" font-weight="bold">
            {{ $pt['label'] }}
        </text>
        @endif

        @endforeach

    </svg>
</div>
@endif

{{-- ══════════════════════════════════════════════════
     KOMPOSISI TUBUH
══════════════════════════════════════════════════ --}}
@if ($latestMetric->muscle_mass || $latestMetric->water_percentage ||
     $latestMetric->bone_mass   || $latestMetric->visceral_fat)
<div class="sec-title mt-16">Komposisi Tubuh — {{ $latestMetric->checked_at->format('d M Y') }}</div>

<table cellspacing="0" cellpadding="0" style="width:100%; margin-bottom:12px;">
    <tr>
        <td style="width:50%; vertical-align:top; padding-right:16px;">
            @php
            $compsLeft = [
                ['Massa Otot',   $latestMetric->muscle_mass,         'kg',  60,   '#3D4A20'],
                ['% Lemak',      $latestMetric->body_fat_percentage, '%',   50,   '#8B2635'],
                ['Kadar Air',    $latestMetric->water_percentage,    '%',   100,  '#2D6A4F'],
            ];
            @endphp
            @foreach ($compsLeft as [$lbl, $val, $unit, $max, $clr])
            @if ($val)
            <div class="comp-row">
                <table cellspacing="0" cellpadding="0" style="width:100%;">
                    <tr>
                        <td style="width:95px; vertical-align:middle;">
                            <span style="font-size:9px; color:#6B6B5A;">{{ $lbl }}</span>
                        </td>
                        <td style="vertical-align:middle; padding:0 6px;">
                            <div class="comp-bar-track">
                                <div class="comp-bar-fill"
                                     style="width:{{ min(($val/$max)*100,100) }}%;
                                            background:{{ $clr }};"></div>
                            </div>
                        </td>
                        <td style="width:50px; text-align:right; vertical-align:middle;">
                            <span class="comp-val">
                                {{ number_format($val, 1) }} {{ $unit }}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
            @endif
            @endforeach
        </td>
        <td style="width:50%; vertical-align:top;">
            @php
            $compsRight = [
                ['Massa Tulang',      $latestMetric->bone_mass,      'kg',  5,    '#B8966E'],
                ['Lemak Visceral',    $latestMetric->visceral_fat
                    ? 'Level '.$latestMetric->visceral_fat : null,   '',    1,    '#6B4FA0'],
                ['Usia Metabolisme',  $latestMetric->metabolic_age,  'thn', 70,   '#5C6E2E'],
            ];
            @endphp
            @foreach ($compsRight as [$lbl, $val, $unit, $max, $clr])
            @if ($val)
            <div class="comp-row">
                <table cellspacing="0" cellpadding="0" style="width:100%;">
                    <tr>
                        <td style="width:95px; vertical-align:middle;">
                            <span style="font-size:9px; color:#6B6B5A;">{{ $lbl }}</span>
                        </td>
                        <td style="vertical-align:middle; padding: 0 6px;">
                            @if (is_numeric($max) && is_numeric($val))
                            <div class="comp-bar-track">
                                <div class="comp-bar-fill"
                                     style="width:{{ min(($val/$max)*100,100) }}%;
                                            background:{{ $clr }};"></div>
                            </div>
                            @endif
                        </td>
                        <td style="width:50px; text-align:right; vertical-align:middle;">
                            <span class="comp-val">{{ $val }} {{ $unit }}</span>
                        </td>
                    </tr>
                </table>
            </div>
            @endif
            @endforeach
        </td>
    </tr>
</table>
@endif

{{-- ══════════════════════════════════════════════════
     RIWAYAT PENGECEKAN LENGKAP
══════════════════════════════════════════════════ --}}
<div class="sec-title mt-16">Riwayat Pengecekan Lengkap</div>

<table class="hist-table">
    <thead>
        <tr>
            <th style="width:14%;">Tanggal</th>
            <th style="width:9%;">Berat (kg)</th>
            <th style="width:8%;">BMI</th>
            <th style="width:8%;">Lemak %</th>
            <th style="width:10%;">Otot (kg)</th>
            <th style="width:10%;">Air %</th>
            <th style="width:8%;">Lemak Visc.</th>
            <th style="width:10%;">Usia Meta.</th>
            <th style="width:13%;">Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($metricsDesc as $i => $m)
        <tr class="{{ $i === 0 ? 'first-row' : '' }}">
            <td style="text-align:left;">{{ $m->checked_at->format('d M Y') }}</td>
            <td>{{ number_format($m->weight, 1) }}</td>
            <td>{{ $m->bmi ?? '—' }}</td>
            <td>
                {{ $m->body_fat_percentage
                    ? number_format($m->body_fat_percentage, 1) . '%'
                    : '—' }}
            </td>
            <td>
                {{ $m->muscle_mass
                    ? number_format($m->muscle_mass, 1)
                    : '—' }}
            </td>
            <td>
                {{ $m->water_percentage
                    ? number_format($m->water_percentage, 1) . '%'
                    : '—' }}
            </td>
            <td>
                {{ $m->visceral_fat ? 'Lv.' . $m->visceral_fat : '—' }}
            </td>
            <td>
                {{ $m->metabolic_age ? $m->metabolic_age : '—' }}
            </td>
            <td>
                @if ($m->bmi_status)
                    <span class="chip chip-{{ $m->bmi_status }}" style="font-size:7px; padding:2px 4px;">
                        {{ $m->bmi_status_label }}
                    </span>
                @else
                    <span class="stone">—</span>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{-- ══════════════════════════════════════════════════
     CATATAN COACH (jika ada)
══════════════════════════════════════════════════ --}}
@if ($latestMetric->notes)
<div class="mt-20">
    <div class="sec-title">Catatan Coach</div>
    <div class="notes-box">
        "{{ $latestMetric->notes }}"
    </div>
</div>
@endif

@endif {{-- end latestMetric --}}

{{-- ══════════════════════════════════════════════════
     FOOTER
══════════════════════════════════════════════════ --}}
<div class="footer-line">
    <table cellspacing="0" cellpadding="0" style="width:100%;">
        <tr>
            <td style="color:#9E9E8C; font-size:9px;">
                <strong style="color:#3D4A20;">nuka</strong>
                &nbsp;&middot;&nbsp; Klub Kesehatan
                &nbsp;&middot;&nbsp; Cafe Herbalife Jambi
            </td>
            <td style="text-align:center; color:#9E9E8C; font-size:9px;">
                Dokumen ini digenerate otomatis oleh sistem Klub Nuka
            </td>
            <td style="text-align:right; color:#9E9E8C; font-size:9px;">
                Halaman 1 dari 1
            </td>
        </tr>
    </table>
</div>

</body>
</html>