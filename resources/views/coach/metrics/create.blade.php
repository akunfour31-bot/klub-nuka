@extends('layouts.dashboard')

@section('title', 'Input Data Kesehatan — Klub Nuka')

@section('content')

{{-- ── HEADER ──────────────────────────────────────────── --}}
<div class="flex justify-between items-center mb-7">
    <div class="flex items-center gap-3">
        <a href="{{ route('coach.dashboard') }}"
           class="flex items-center gap-1.5 text-sm text-olive font-medium
                  hover:text-olive-mid transition-colors">
            <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
                <path d="M9 2L4 7l5 5" stroke="currentColor"
                      stroke-width="1.4" stroke-linecap="round"
                      stroke-linejoin="round"/>
            </svg>
            Dashboard
        </a>
        <span class="text-stone text-sm">/</span>
        <span class="font-display text-xl font-normal text-olive">
            Input Data Kesehatan
        </span>
    </div>
</div>

{{-- ── FORM ─────────────────────────────────────────────── --}}
<form method="POST" action="{{ route('coach.metrics.store') }}" id="metricForm">
@csrf

<div class="grid grid-cols-1 xl:grid-cols-[310px_1fr] gap-5 items-start">

    {{-- ════════════════════════════════════════════════
         KOLOM KIRI — Member Card + Kalkulator
    ════════════════════════════════════════════════ --}}
    <div class="space-y-4">

        {{-- Pilih Member --}}
        <div class="card">
            <label class="form-label">Pilih Member <span class="text-red-600">*</span></label>
            <div class="relative">
                <select id="memberSelect" name="user_id"
                        class="form-select pr-10" required>
                    <option value="">— Pilih member —</option>
                    @foreach ($members as $m)
                        <option
                            value="{{ $m->id }}"
                            data-height="{{ $m->height }}"
                            data-age="{{ $m->age }}"
                            data-gender="{{ $m->gender }}"
                            data-initials="{{ $m->initials }}"
                            data-name="{{ $m->name }}"
                            data-gender-label="{{ $m->gender_label }}"
                            {{ old('user_id', $selectedMember?->id) == $m->id ? 'selected' : '' }}>
                            {{ $m->name }}
                        </option>
                    @endforeach
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-3
                            flex items-center">
                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
                        <path d="M3 5l4 4 4-4" stroke="#9E9E8C"
                              stroke-width="1.4" stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>
                </div>
            </div>
            @error('user_id')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Kartu Info Member (muncul setelah member dipilih) --}}
        <div id="memberCard"
             class="{{ old('user_id', $selectedMember) ? '' : 'hidden' }}
                    bg-olive rounded-xl p-6">

            <div class="text-[9.5px] font-bold tracking-[.12em] uppercase
                        text-white/40 mb-4">Member yang Ditimbang</div>

            {{-- Avatar + Nama --}}
            <div class="flex items-center gap-3 mb-5 pb-5
                        border-b border-white/[.08]">
                <div id="cardAvatar"
                     class="w-12 h-12 rounded-full bg-white/15 flex items-center
                            justify-center text-base font-bold text-white shrink-0">
                    {{ $selectedMember?->initials ?? '' }}
                </div>
                <div>
                    <div id="cardName"
                         class="text-[16px] font-semibold text-white">
                        {{ $selectedMember?->name ?? '' }}
                    </div>
                    <div id="cardMeta"
                         class="text-[11px] text-white/45 mt-0.5 font-light">
                        {{ $selectedMember
                            ? $selectedMember->gender_label . ' · ' . $selectedMember->age . ' thn · ' . $selectedMember->height . ' cm'
                            : '' }}
                    </div>
                </div>
            </div>

            {{-- Stats terakhir --}}
            @php $prevMetric = $selectedMember?->healthMetrics()->first(); @endphp
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                <div class="text-center">
                    <div class="font-display text-[22px] font-semibold
                                text-white leading-none" id="cardPrevWeight">
                        {{ $prevMetric ? number_format($prevMetric->weight, 1) : '—' }}
                    </div>
                    <div class="text-[9.5px] text-white/35 mt-1 uppercase
                                tracking-wide">Berat Lalu</div>
                </div>
                <div class="text-center">
                    <div class="font-display text-[22px] font-semibold
                                text-white leading-none" id="cardPrevBmi">
                        {{ $prevMetric?->bmi ?? '—' }}
                    </div>
                    <div class="text-[9.5px] text-white/35 mt-1 uppercase
                                tracking-wide">BMI Lalu</div>
                </div>
                <div class="text-center">
                    <div class="font-display text-[22px] font-semibold
                                text-white leading-none" id="cardPrevFat">
                        {{ $prevMetric?->body_fat_percentage
                            ? number_format($prevMetric->body_fat_percentage,1).'%'
                            : '—' }}
                    </div>
                    <div class="text-[9.5px] text-white/35 mt-1 uppercase
                                tracking-wide">Lemak Lalu</div>
                </div>
            </div>

            {{-- Pengecekan terakhir --}}
            <div class="mt-4 p-3 bg-white/[.06] border border-white/[.1]
                        rounded-lg" id="lastCheckBox">
                <div class="text-[9.5px] font-bold uppercase tracking-[.1em]
                            text-white/30 mb-1">Pengecekan Terakhir</div>
                <div class="text-[13px] text-white/60 font-light" id="cardLastCheck">
                    {{ $prevMetric
                        ? $prevMetric->checked_at->format('d M Y') . ' — ' . $prevMetric->checked_at->diffForHumans()
                        : 'Belum pernah' }}
                </div>
            </div>
        </div>

        {{-- Preview Kalkulasi Otomatis --}}
        <div id="calcPreview"
             class="{{ old('user_id', $selectedMember) ? '' : 'hidden' }} card">
            <div class="text-[10.5px] font-bold uppercase tracking-[.09em]
                        text-stone mb-4">Hasil Kalkulasi Otomatis</div>

            <div class="space-y-3">
                <div class="flex justify-between items-center py-2.5
                            border-b border-cream-deep">
                    <span class="text-[12.5px] text-muted font-light">BMI</span>
                    <span id="calcBmi"
                          class="font-display text-[22px] font-semibold text-olive
                                 leading-none">—</span>
                </div>
                <div class="flex justify-between items-center py-2.5
                            border-b border-cream-deep">
                    <span class="text-[12.5px] text-muted font-light">
                        Status BMI
                    </span>
                    <span id="calcStatus" class="chip chip-yellow text-xs">—</span>
                </div>
                <div class="flex justify-between items-center py-2.5">
                    <span class="text-[12.5px] text-muted font-light">
                        BMR (Mifflin-St Jeor)
                    </span>
                    <span id="calcBmr"
                          class="text-[13.5px] font-semibold text-olive">—</span>
                </div>
            </div>

            <p class="text-[10.5px] text-stone mt-4 font-light leading-relaxed
                      pt-3 border-t border-cream-deep">
                Nilai dihitung otomatis berdasarkan berat badan yang diinput
                dan data tinggi, usia, serta jenis kelamin member.
            </p>
        </div>

    </div>

    {{-- ════════════════════════════════════════════════
         KOLOM KANAN — Form Input
    ════════════════════════════════════════════════ --}}
    <div class="card">

        {{-- ── SEKSI: Data Utama ──────────────────── --}}
        <div class="text-[10.5px] font-bold uppercase tracking-[.09em]
                    text-stone mb-4">Data Utama</div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
            <div>
                <label class="form-label">
                    Berat Badan (kg)
                    <span class="text-red-600">*</span>
                </label>
                <input type="number" id="weightInput" name="weight"
                       value="{{ old('weight') }}"
                       step="0.1" min="20" max="300"
                       placeholder="Contoh: 68.5"
                       class="form-input @error('weight') border-red-400 @enderror"
                       required>
                @error('weight')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="form-label">% Lemak Tubuh</label>
                <input type="number" name="body_fat_percentage"
                       value="{{ old('body_fat_percentage') }}"
                       step="0.1" min="1" max="70"
                       placeholder="Contoh: 24.1"
                       class="form-input @error('body_fat_percentage') border-red-400 @enderror">
                @error('body_fat_percentage')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- ── DIVIDER ──────────────────────────────── --}}
        <div class="flex items-center gap-3 mb-4">
            <div class="flex-1 h-px bg-cream-deep"></div>
            <span class="text-[10.5px] font-bold uppercase tracking-[.09em]
                         text-stone">Komposisi Tubuh</span>
            <div class="flex-1 h-px bg-cream-deep"></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
            <div>
                <label class="form-label">Lemak Visceral</label>
                <input type="number" name="visceral_fat"
                       value="{{ old('visceral_fat') }}"
                       min="1" max="30" placeholder="Level 1–30"
                       class="form-input">
                <p class="mt-1 text-[10.5px] text-stone">Skala 1–12 normal</p>
            </div>
            <div>
                <label class="form-label">Massa Tulang (kg)</label>
                <input type="number" name="bone_mass"
                       value="{{ old('bone_mass') }}"
                       step="0.1" min="0.5" max="10"
                       placeholder="Contoh: 2.8"
                       class="form-input">
            </div>
            <div>
                <label class="form-label">Massa Otot (kg)</label>
                <input type="number" name="muscle_mass"
                       value="{{ old('muscle_mass') }}"
                       step="0.1" min="5" max="150"
                       placeholder="Contoh: 44.2"
                       class="form-input">
            </div>
            <div>
                <label class="form-label">Kadar Air (%)</label>
                <input type="number" name="water_percentage"
                       value="{{ old('water_percentage') }}"
                       step="0.1" min="20" max="80"
                       placeholder="Contoh: 56.2"
                       class="form-input">
            </div>
            <div>
                <label class="form-label">Usia Metabolisme</label>
                <input type="number" name="metabolic_age"
                       value="{{ old('metabolic_age') }}"
                       min="10" max="100"
                       placeholder="Tahun"
                       class="form-input">
            </div>
            <div>
                <label class="form-label">Physical Rating</label>
                <div class="relative">
                    <select name="physical_rating" class="form-select pr-8">
                        <option value="">— Pilih —</option>
                        @foreach ([
                            'sangat_baik'     => 'Sangat Baik',
                            'baik'            => 'Baik',
                            'cukup'           => 'Cukup',
                            'perlu_perbaikan' => 'Perlu Perbaikan',
                        ] as $val => $lbl)
                            <option value="{{ $val }}"
                                {{ old('physical_rating') === $val ? 'selected' : '' }}>
                                {{ $lbl }}
                            </option>
                        @endforeach
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-3
                                flex items-center">
                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none">
                            <path d="M2 4l4 4 4-4" stroke="#9E9E8C"
                                  stroke-width="1.3" stroke-linecap="round"
                                  stroke-linejoin="round"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── DIVIDER ──────────────────────────────── --}}
        <div class="flex items-center gap-3 mb-4">
            <div class="flex-1 h-px bg-cream-deep"></div>
            <span class="text-[10.5px] font-bold uppercase tracking-[.09em]
                         text-stone">Tanggal &amp; Catatan</span>
            <div class="flex-1 h-px bg-cream-deep"></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-5">
            <div>
                <label class="form-label">
                    Tanggal Pengecekan
                    <span class="text-red-600">*</span>
                </label>
                <input type="date" name="checked_at"
                       value="{{ old('checked_at', now()->toDateString()) }}"
                       max="{{ now()->toDateString() }}"
                       class="form-input @error('checked_at') border-red-400 @enderror"
                       required>
                @error('checked_at')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mb-6">
            <label class="form-label">Catatan / Rekomendasi Coach</label>
            <textarea name="notes" rows="3"
                      placeholder="Tuliskan catatan atau rekomendasi untuk member ini..."
                      class="form-input resize-none">{{ old('notes') }}</textarea>
        </div>

        {{-- ── ACTIONS ──────────────────────────────── --}}
        <div class="flex justify-between items-center pt-5
                    border-t border-cream-deep">
            <a href="{{ route('coach.dashboard') }}"
               class="btn-outline text-sm px-5 py-2.5">
                Batal
            </a>
            <button type="submit"
                    class="btn-primary text-sm px-7 py-2.5 rounded-lg">
                <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
                    <path d="M2 7l4 4 6-7" stroke="white"
                          stroke-width="1.5" stroke-linecap="round"
                          stroke-linejoin="round"/>
                </svg>
                Simpan Data Kesehatan
            </button>
        </div>

    </div>
</div>

</form>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ── Data semua member dari PHP (precomputed to avoid Blade parsing issues)
    @php
        $memberMap = $members->keyBy('id')->map(function ($m) {
            $last = $m->healthMetrics()->first();

            return [
                'name'        => $m->name,
                'height'      => (float) ($m->height ?? 0),
                'age'         => (int)   ($m->age    ?? 0),
                'gender'      => $m->gender      ?? '',
                'genderLabel' => $m->gender_label ?? '',
                'initials'    => $m->initials,
                'lastMetric'  => $last ? [
                    'weight' => (float) $last->weight,
                    'bmi'    => $last->bmi,
                    'fat'    => $last->body_fat_percentage,
                    'date'   => $last->checked_at->format('d M Y'),
                    'diff'   => $last->checked_at->diffForHumans(),
                ] : null,
            ];
        })->toArray();
    @endphp

    const memberMap = @json($memberMap);

    let currentMember = null;

    const memberSelect = document.getElementById('memberSelect');
    const weightInput  = document.getElementById('weightInput');
    const memberCard   = document.getElementById('memberCard');
    const calcPreview  = document.getElementById('calcPreview');

    // ── Ganti member yang dipilih ───────────────────────
    memberSelect.addEventListener('change', function () {
        const id = this.value;

        if (!id || !memberMap[id]) {
            memberCard.classList.add('hidden');
            calcPreview.classList.add('hidden');
            currentMember = null;
            return;
        }

        currentMember = memberMap[id];

        // Update member card
        document.getElementById('cardAvatar').textContent   = currentMember.initials;
        document.getElementById('cardName').textContent     = currentMember.name;
        document.getElementById('cardMeta').textContent     =
            currentMember.genderLabel + ' · ' +
            currentMember.age         + ' thn · ' +
            currentMember.height      + ' cm';

        const lm = currentMember.lastMetric;
        document.getElementById('cardPrevWeight').textContent =
            lm ? parseFloat(lm.weight).toFixed(1) : '—';
        document.getElementById('cardPrevBmi').textContent    =
            lm?.bmi ?? '—';
        document.getElementById('cardPrevFat').textContent    =
            lm?.fat ? parseFloat(lm.fat).toFixed(1) + '%' : '—';
        document.getElementById('cardLastCheck').textContent  =
            lm ? lm.date + ' — ' + lm.diff : 'Belum pernah';

        memberCard.classList.remove('hidden');
        calcPreview.classList.remove('hidden');

        // Recalculate jika berat sudah diisi
        if (weightInput.value) recalculate();
    });

    // ── Kalkulasi real-time saat berat diinput ──────────
    weightInput.addEventListener('input', recalculate);

    function recalculate () {
        if (!currentMember) return;

        const w = parseFloat(weightInput.value);
        const h = currentMember.height;
        const a = currentMember.age;
        const g = currentMember.gender;

        if (!w || w < 20 || !h || !a) return;

        // ── BMI ─────────────────────────────────────────
        const bmi = w / Math.pow(h / 100, 2);

        let status, statusClass;
        if      (bmi < 18.5)  { status = 'Kurus';      statusClass = 'chip chip-yellow'; }
        else if (bmi <= 22.9) { status = 'Normal';     statusClass = 'chip chip-green';  }
        else if (bmi <= 27.4) { status = 'Overweight'; statusClass = 'chip chip-yellow'; }
        else                  { status = 'Obesitas';   statusClass = 'chip chip-red';    }

        // ── BMR (Mifflin-St Jeor) ───────────────────────
        let bmr = (10 * w) + (6.25 * h) - (5 * a);
        bmr    += g === 'male' ? 5 : -161;

        // ── Update UI ───────────────────────────────────
        document.getElementById('calcBmi').textContent = bmi.toFixed(1);

        const statusEl = document.getElementById('calcStatus');
        statusEl.textContent = status;
        statusEl.className   = statusClass;

        document.getElementById('calcBmr').textContent =
            Math.round(bmr).toLocaleString('id-ID') + ' kkal/hari';
    }

    // ── Trigger jika member sudah pre-selected ──────────
    if (memberSelect.value) {
        memberSelect.dispatchEvent(new Event('change'));
    }
});
</script>
@endpush