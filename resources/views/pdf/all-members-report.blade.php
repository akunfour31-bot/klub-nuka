<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
@page { margin: 18mm 16mm 18mm 16mm; }
body { font-family: 'DejaVu Sans', sans-serif; font-size: 10.5px; color: #1A1A14; line-height: 1.55; background: #FFFFFF; }
.olive { color: #3D4A20; }
.muted { color: #6B6B5A; }
.stone { color: #9E9E8C; }
.green { color: #2D6A4F; }
.danger { color: #8B2635; }
.bold { font-weight: bold; }
.center { text-align: center; }
.right { text-align: right; }
.upper { text-transform: uppercase; letter-spacing: 0.08em; }
.small { font-size: 9px; }
.mt-4 { margin-top: 4px; }
.mt-8 { margin-top: 8px; }
.mt-12 { margin-top: 12px; }
.mt-16 { margin-top: 16px; }
.mt-20 { margin-top: 20px; }
.header-table { width: 100%; border-bottom: 2px solid #3D4A20; padding-bottom: 14px; margin-bottom: 18px; }
.brand-name { font-size: 28px; font-weight: bold; color: #3D4A20; letter-spacing: 0.02em; line-height: 1; }
.brand-sub { font-size: 8px; color: #9E9E8C; letter-spacing: 0.14em; margin-top: 3px; }
.doc-title { font-size: 15px; font-weight: bold; color: #3D4A20; }
.status-badge { display: inline-block; padding: 3px 14px; border-radius: 4px; font-size: 8.5px; font-weight: bold; letter-spacing: 0.05em; }
.badge-normal { background: #2D6A4F; color: #fff; }
.badge-overweight { background: #B8966E; color: #fff; }
.badge-obesitas { background: #8B2635; color: #fff; }
.badge-kurus { background: #5B8DB0; color: #fff; }
.badge-default { background: #9E9E8C; color: #fff; }
.info-table { width: 100%; background: #F0EBE0; border-radius: 6px; padding: 12px 16px; margin-bottom: 18px; }
.info-label { font-size: 8.5px; color: #9E9E8C; text-transform: uppercase; letter-spacing: 0.08em; }
.info-value { font-size: 11px; color: #1A1A14; font-weight: bold; margin-top: 1px; }
.sec-title { font-size: 8.5px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.12em; color: #9E9E8C; border-bottom: 1px solid #E3DBD0; padding-bottom: 6px; margin-bottom: 12px; }
.metric-box { background: #F0EBE0; border-radius: 5px; padding: 12px 10px; text-align: center; }
.metric-box.dark { background: #3D4A20; }
.metric-num { font-size: 24px; font-weight: bold; color: #3D4A20; line-height: 1; }
.metric-num.white { color: #ffffff; }
.metric-lbl { font-size: 8.5px; color: #9E9E8C; margin-top: 3px; text-transform: uppercase; letter-spacing: 0.05em; }
.metric-lbl.white { color: rgba(255,255,255,0.6); }
.metric-change { font-size: 9px; margin-top: 4px; font-weight: bold; }
.chart-wrap { background: #FAF7F2; border: 1px solid #E3DBD0; border-radius: 5px; padding: 10px; margin-bottom: 18px; }
.comp-row { margin-bottom: 8px; }
.comp-name { font-size: 10px; color: #6B6B5A; width: 120px; display: inline-block; }
.comp-bar-track { display: inline-block; width: 180px; height: 4px; background: #E3DBD0; border-radius: 2px; vertical-align: middle; margin: 0 8px; }
.comp-bar-fill { height: 4px; border-radius: 2px; display: block; }
.comp-val { font-size: 10.5px; font-weight: bold; color: #3D4A20; }
.hist-table { width: 100%; border-collapse: collapse; font-size: 10px; }
.hist-table thead th { background: #F0EBE0; color: #9E9E8C; text-transform: uppercase; letter-spacing: 0.07em; font-size: 8px; padding: 6px 8px; text-align: left; font-weight: bold; }
.hist-table tbody td { padding: 8px 8px; border-bottom: 1px solid #E3DBD0; color: #1A1A14; }
.hist-table tbody tr:last-child td { border-bottom: none; }
.hist-table tbody tr.first-row td { font-weight: bold; color: #3D4A20; }
.chip { display: inline-block; padding: 2px 8px; border-radius: 3px; font-size: 8.5px; font-weight: bold; }
.chip-normal { background: rgba(45,106,79,0.1);  color: #2D6A4F; }
.chip-overweight { background: rgba(184,150,110,0.1);color: #8B6B2B; }
.chip-obesitas { background: rgba(139,38,53,0.1);  color: #8B2635; }
.chip-kurus { background: rgba(91,141,176,0.1); color: #2B6A9E; }
.notes-box { background: rgba(61,74,32,0.05); border-left: 3px solid #3D4A20; border-radius: 3px; padding: 10px 14px; font-style: italic; color: #6B6B5A; font-size: 10.5px; line-height: 1.6; }
.footer-line { border-top: 1px solid #E3DBD0; padding-top: 10px; margin-top: 20px; }
.page-break { page-break-after: always; }
</style>
</head>
<body>

<table class="header-table" cellspacing="0" cellpadding="0">
    <tr>
        <td style="width:50%;">
            <div class="brand-name">nuka</div>
            <div class="brand-sub">Klub Nuka &mdash; Cafe Herbalife Jambi</div>
        </td>
        <td style="width:50%; text-align:right; vertical-align:top;">
            <div class="doc-title">Export Rapor Semua Member</div>
            <div class="small stone mt-4">
                Dicetak: {{ now()->format('d M Y, H:i') }}
                @if (isset($coachName))
                    &nbsp;&middot;&nbsp; Coach: {{ $coachName }}
                @endif
            </div>
            <div class="small stone mt-4">
                Total member: {{ $reports->count() }}
            </div>
        </td>
    </tr>
</table>

@foreach ($reports as $report)
    @php
        $user         = $report['user'];
        $metricsDesc  = $report['metricsDesc'];
        $latestMetric = $report['latestMetric'];
        $oldestMetric = $report['oldestMetric'];
        $weightChange = $report['weightChange'];
        $chartData    = $report['chartData'];
        $badgeClass   = match($latestMetric?->bmi_status) {
            'normal'     => 'badge-normal',
            'overweight' => 'badge-overweight',
            'obesitas'   => 'badge-obesitas',
            'kurus'      => 'badge-kurus',
            default      => 'badge-default',
        };
    @endphp

    <table class="info-table" cellspacing="0" cellpadding="0">
        <tr>
            @foreach ([
                ['Nama Member', $user->name],
                ['Jenis Kelamin & Usia', $user->gender_label . ' · ' . ($user->age ?? '—') . ' thn'],
                ['Tinggi Badan', $user->height ? $user->height . ' cm' : '—'],
                ['Periode Data', $oldestMetric && $latestMetric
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

    <div style="margin-bottom:12px;">
        <span class="status-badge {{ $badgeClass }}">
            {{ strtoupper($latestMetric?->bmi_status_label ?? 'BELUM ADA DATA') }}
        </span>
    </div>

    @if (! $latestMetric)
        <div class="center" style="padding: 40px 0; color: #9E9E8C;">
            <div style="font-size: 14px; font-weight: bold; color: #3D4A20; margin-bottom: 8px;">
                Belum Ada Data Pengecekan
            </div>
            <div>Lakukan sesi timbang bersama Coach untuk memulai monitoring kesehatan Anda.</div>
        </div>
    @else
        <div class="sec-title">Ringkasan Data Terkini</div>
        <table cellspacing="0" cellpadding="0" style="width:100%; margin-bottom:18px;">
            <tr>
                <td style="width:25%; padding-right:8px;">
                    <div class="metric-box dark">
                        <div class="metric-num white">
                            {{ number_format($latestMetric->weight, 1) }}
                            <span style="font-size:12px;font-weight:normal;color:rgba(255,255,255,0.6);"> kg</span>
                        </div>
                        @if ($weightChange !== null)
                        <div class="metric-change" style="color:{{ $weightChange >= 0 ? '#90EE90' : '#FF9999' }};">
                            {{ $weightChange >= 0 ? '↓' : '↑' }} {{ abs($weightChange) }} kg total
                        </div>
                        @endif
                    </div>
                </td>
                <td style="width:25%; padding-right:8px;">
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
                <td style="width:25%; padding-right:8px;">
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

        @if (! empty($chartData['points']) && count($chartData['points']) >= 2)
        <div class="sec-title">Grafik Perkembangan Berat Badan</div>
        <div class="chart-wrap">
            <svg width="{{ $chartData['chartW'] }}" height="{{ $chartData['chartH'] }}"
                 xmlns="http://www.w3.org/2000/svg">
                <rect width="{{ $chartData['chartW'] }}" height="{{ $chartData['chartH'] }}"
                      fill="#FAF7F2" rx="3"/>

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

                <path d="{{ $chartData['areaPath'] }}"
                      fill="rgba(61,74,32,0.08)"/>
                <path d="{{ $chartData['linePath'] }}"
                      fill="none" stroke="#3D4A20" stroke-width="2"
                      stroke-linecap="round" stroke-linejoin="round"/>

                @foreach ($chartData['points'] as $i => $pt)
                @if (count($chartData['points']) <= 12 || $i % 2 === 0)
                <text x="{{ $pt['x'] }}" y="{{ $chartData['plotB'] + 14 }}"
                      font-family="DejaVu Sans" font-size="7"
                      fill="#9E9E8C" text-anchor="middle">
                    {{ $pt['date'] }}
                </text>
                @endif
                <circle cx="{{ $pt['x'] }}" cy="{{ $pt['y'] }}"
                        r="{{ $i === count($chartData['points']) - 1 ? '5' : '3.5' }}"
                        fill="#3D4A20"
                        stroke="#FAF7F2"
                        stroke-width="{{ $i === count($chartData['points']) - 1 ? '2' : '1.5' }}"/>
                @if ($i === 0 || $i === count($chartData['points']) - 1 || count($chartData['points']) <= 8)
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

        @if ($latestMetric->muscle_mass || $latestMetric->water_percentage || $latestMetric->bone_mass || $latestMetric->visceral_fat)
        <div class="sec-title mt-16">Komposisi Tubuh — {{ $latestMetric->checked_at->format('d M Y') }}</div>
        <table cellspacing="0" cellpadding="0" style="width:100%; margin-bottom:16px;">
            <tr>
                <td style="width:50%; vertical-align:top; padding-right:16px;">
                    @php
                    $compsLeft = [
                        ['Massa Otot', $latestMetric->muscle_mass, 'kg', 60, '#3D4A20'],
                        ['% Lemak', $latestMetric->body_fat_percentage, '%', 50, '#8B2635'],
                        ['Kadar Air', $latestMetric->water_percentage, '%', 100, '#2D6A4F'],
                    ];
                    @endphp
                    @foreach ($compsLeft as [$lbl, $val, $unit, $max, $clr])
                    @if ($val)
                    <div class="comp-row">
                        <table cellspacing="0" cellpadding="0" style="width:100%;">
                            <tr>
                                <td style="width:100px; vertical-align:middle;">
                                    <span style="font-size:10px; color:#6B6B5A;">{{ $lbl }}</span>
                                </td>
                                <td style="vertical-align:middle; padding:0 8px;">
                                    <div class="comp-bar-track">
                                        <div class="comp-bar-fill"
                                             style="width:{{ min(($val/$max)*100,100) }}%; background:{{ $clr }};"></div>
                                    </div>
                                </td>
                                <td style="width:60px; text-align:right; vertical-align:middle;">
                                    <span class="comp-val">{{ number_format($val, 1) }} {{ $unit }}</span>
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
                        ['Massa Tulang', $latestMetric->bone_mass, 'kg', 5, '#B8966E'],
                        ['Lemak Visceral', $latestMetric->visceral_fat ? 'Level '.$latestMetric->visceral_fat : null, '', 1, '#6B4FA0'],
                        ['Usia Metabolisme', $latestMetric->metabolic_age, 'thn', 70, '#5C6E2E'],
                    ];
                    @endphp
                    @foreach ($compsRight as [$lbl, $val, $unit, $max, $clr])
                    @if ($val)
                    <div class="comp-row">
                        <table cellspacing="0" cellpadding="0" style="width:100%;">
                            <tr>
                                <td style="width:100px; vertical-align:middle;">
                                    <span style="font-size:10px; color:#6B6B5A;">{{ $lbl }}</span>
                                </td>
                                <td style="vertical-align:middle; padding: 0 8px;">
                                    @if (is_numeric($max) && is_numeric($val))
                                    <div class="comp-bar-track">
                                        <div class="comp-bar-fill"
                                             style="width:{{ min(($val/$max)*100,100) }}%; background:{{ $clr }};"></div>
                                    </div>
                                    @endif
                                </td>
                                <td style="width:60px; text-align:right; vertical-align:middle;">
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

        <div class="sec-title mt-16">Riwayat Pengecekan Lengkap</div>
        <table class="hist-table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Berat (kg)</th>
                    <th>BMI</th>
                    <th>Lemak %</th>
                    <th>Massa Otot</th>
                    <th>Kadar Air</th>
                    <th>Visceral</th>
                    <th>Usia Meta.</th>
                    <th>BMR (kkal)</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($metricsDesc as $i => $m)
                <tr class="{{ $i === 0 ? 'first-row' : '' }}">
                    <td>{{ $m->checked_at->format('d M Y') }}</td>
                    <td>{{ number_format($m->weight, 1) }}</td>
                    <td>{{ $m->bmi ?? '—' }}</td>
                    <td>{{ $m->body_fat_percentage ? number_format($m->body_fat_percentage, 1) . '%' : '—' }}</td>
                    <td>{{ $m->muscle_mass ? number_format($m->muscle_mass, 1) . ' kg' : '—' }}</td>
                    <td>{{ $m->water_percentage ? number_format($m->water_percentage, 1) . '%' : '—' }}</td>
                    <td>{{ $m->visceral_fat ? 'Lv. ' . $m->visceral_fat : '—' }}</td>
                    <td>{{ $m->metabolic_age ? $m->metabolic_age . ' thn' : '—' }}</td>
                    <td>{{ $m->bmr ? number_format($m->bmr, 0, ',', '.') . ' kkal' : '—' }}</td>
                    <td>
                        @if ($m->bmi_status)
                            <span class="chip chip-{{ $m->bmi_status }}">{{ $m->bmi_status_label }}</span>
                        @else
                            <span class="stone">—</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        @if ($latestMetric->notes)
        <div class="mt-20">
            <div class="sec-title">Catatan Coach</div>
            <div class="notes-box">
                "{{ $latestMetric->notes }}"
            </div>
        </div>
        @endif
    @endif

    @if (! $loop->last)
        <div class="page-break"></div>
    @endif
@endforeach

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
                Halaman 1 dari {{ $reports->count() }}
            </td>
        </tr>
    </table>
</div>

</body>
</html>
