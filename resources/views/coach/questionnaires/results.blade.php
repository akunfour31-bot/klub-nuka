@extends('layouts.dashboard')
@section('title', 'Hasil Kuesioner — Klub Nuka')

@section('content')

{{-- BREADCRUMB --}}
<div class="flex justify-between items-start mb-7">
    <div>
        <div class="flex items-center gap-2.5 mb-2 text-sm">
            <a href="{{ route('coach.questionnaires.index') }}"
               class="text-stone hover:text-olive transition-colors">
                Kuesioner
            </a>
            <span class="text-stone/50">/</span>
            <span class="text-olive font-medium">Hasil</span>
        </div>
        <h1 class="font-display text-[28px] font-normal text-olive leading-tight">
            {{ $questionnaire->title }}
        </h1>
        @if ($questionnaire->description)
        <p class="text-[12.5px] text-stone font-light mt-1">
            {{ $questionnaire->description }}
        </p>
        @endif
    </div>
    <span class="chip chip-{{ $questionnaire->status_color }} text-xs px-4 py-1.5 mt-2">
        {{ $questionnaire->status_label }}
    </span>
</div>

{{-- STAT RINGKAS --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3.5 mb-6">
    <div class="bg-olive rounded-xl p-5">
        <div class="text-[11px] text-white/50 mb-1.5">Total Responden</div>
        <div class="font-display text-[34px] font-semibold text-white leading-none">
            {{ $responses->count() }}
        </div>
        <div class="text-[11.5px] text-white/40 mt-1.5 font-light">
            dari {{ $totalMembers }} member
        </div>
    </div>
    <div class="metric-card">
        <div class="text-[11px] text-stone mb-1.5">Tingkat Respons</div>
        <div class="font-display text-[34px] font-semibold text-olive leading-none">
            {{ $totalMembers > 0
                ? round(($responses->count() / $totalMembers) * 100)
                : 0 }}%
        </div>
        <div class="h-1.5 bg-cream-deep rounded-full mt-2.5 overflow-hidden">
            <div class="h-full bg-olive rounded-full"
                 style="width:{{ $totalMembers > 0
                    ? round(($responses->count() / $totalMembers) * 100)
                    : 0 }}%">
            </div>
        </div>
    </div>
    <div class="metric-card">
        <div class="text-[11px] text-stone mb-1.5">Jumlah Pertanyaan</div>
        <div class="font-display text-[34px] font-semibold text-olive leading-none">
            {{ $questionnaire->questions->count() }}
        </div>
    </div>
    <div class="metric-card">
        <div class="text-[11px] text-stone mb-1.5">Dibuat</div>
        <div class="text-[16px] font-semibold text-olive">
            {{ $questionnaire->created_at->format('d M Y') }}
        </div>
        @if ($questionnaire->closes_at)
        <div class="text-[11.5px] text-stone mt-1 font-light">
            Tutup: {{ $questionnaire->closes_at->format('d M Y') }}
        </div>
        @endif
    </div>
</div>

@if ($responses->isEmpty())
<div class="card py-12 text-center">
    <p class="font-display text-xl font-normal text-olive mb-2">
        Belum ada respons
    </p>
    <p class="text-sm text-stone font-light">
        Member belum ada yang mengisi kuesioner ini.
    </p>
</div>
@else

{{-- ── RINGKASAN PER PERTANYAAN ────────────────────────── --}}
<div class="space-y-4 mb-5">
    @foreach ($questionStats as $i => $qs)
    @php $q = $qs['question']; $stats = $qs['stats']; @endphp
    <div class="card">
        {{-- Header pertanyaan --}}
        <div class="flex items-start gap-3 mb-5 pb-4 border-b border-cream-deep">
            <div class="w-8 h-8 bg-olive rounded-[7px] flex items-center justify-center
                        text-[13px] font-bold text-white shrink-0">
                {{ $i + 1 }}
            </div>
            <div class="flex-1">
                <div class="text-[14px] font-semibold text-olive leading-snug">
                    {{ $q->question_text }}
                    @if ($q->is_required)
                    <span class="text-red-600 text-[11px] ml-1">*</span>
                    @endif
                </div>
                <div class="text-[11.5px] text-stone font-light mt-1">
                    {{ $q->type_label }}
                    @if ($q->type !== 'text' && $q->type !== 'scale')
                    &middot; {{ $responses->count() }} jawaban masuk
                    @endif
                </div>
            </div>
        </div>

        {{-- ── TIPE: RADIO atau CHECKBOX --}}
        @if (in_array($q->type, ['radio', 'checkbox']) && is_array($stats))
        <div class="space-y-3">
            @foreach ($stats as $opt)
            <div>
                <div class="flex justify-between items-center mb-1.5">
                    <span class="text-[13px] text-[#1A1A14] font-light">
                        {{ $opt['label'] }}
                    </span>
                    <div class="flex items-center gap-3">
                        <span class="text-[12px] text-stone font-light">
                            {{ $opt['count'] }} jawaban
                        </span>
                        <span class="text-[13px] font-semibold text-olive w-10 text-right">
                            {{ $opt['percent'] }}%
                        </span>
                    </div>
                </div>
                <div class="h-2.5 bg-cream-dark rounded-full overflow-hidden">
                    <div class="h-full rounded-full transition-all duration-500"
                         style="width: {{ $opt['percent'] }}%;
                                background: {{ $opt['percent'] >= 50 ? '#3D4A20' : '#8A9E52' }};">
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- ── TIPE: SCALE --}}
        @elseif ($q->type === 'scale' && is_array($stats) && isset($stats['average']))
        <div>
            <div class="flex items-end gap-4 mb-5">
                <div class="font-display text-[52px] font-semibold text-olive leading-none">
                    {{ $stats['average'] }}
                </div>
                <div class="pb-2">
                    <div class="text-[13px] text-stone font-light">Rata-rata</div>
                    <div class="text-[11px] text-stone font-light">
                        dari {{ $stats['total'] }} responden
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-5 gap-2">
                @for ($s = 1; $s <= 5; $s++)
                @php
                $count   = $stats['counts'][$s] ?? 0;
                $pct     = $stats['total'] > 0
                    ? round(($count / $stats['total']) * 100)
                    : 0;
                @endphp
                <div class="text-center">
                    <div class="h-24 bg-cream-dark rounded-lg overflow-hidden flex
                                items-end mb-2">
                        <div class="w-full rounded-t-lg transition-all duration-500"
                             style="height: {{ max($pct, 4) }}%;
                                    background: {{ $s <= 2 ? '#8B2635' : ($s === 3 ? '#B8966E' : '#3D4A20') }};
                                    min-height: 4px;">
                        </div>
                    </div>
                    <div class="font-display text-[22px] font-semibold text-olive">
                        {{ $s }}
                    </div>
                    <div class="text-[10px] text-stone mt-0.5">
                        {{ $count }}x ({{ $pct }}%)
                    </div>
                </div>
                @endfor
            </div>
            <div class="flex justify-between text-[10.5px] text-stone mt-2 font-light">
                <span>Sangat Tidak Setuju</span>
                <span>Sangat Setuju</span>
            </div>
        </div>

        {{-- ── TIPE: TEXT --}}
        @elseif ($q->type === 'text' && is_array($stats))
        @if (empty($stats))
        <p class="text-[13px] text-stone font-light italic">Belum ada jawaban.</p>
        @else
        <div class="space-y-2.5">
            @foreach ($stats as $idx => $answer)
            <div class="flex gap-3">
                <div class="w-5 h-5 bg-olive/[.08] rounded-full flex items-center
                            justify-center text-[9px] font-bold text-olive shrink-0 mt-0.5">
                    {{ $idx + 1 }}
                </div>
                <div class="flex-1 text-[13px] text-[#2C2C20] font-light leading-relaxed
                            bg-cream-dark rounded-lg px-3 py-2.5">
                    {{ $answer }}
                </div>
            </div>
            @endforeach
        </div>
        @endif
        @endif

    </div>
    @endforeach
</div>

{{-- ── TABEL RESPONDEN INDIVIDU ─────────────────────────── --}}
<div class="card">
    <div class="panel-hd mb-5">
        <div>
            <div class="panel-title">Respons Individu</div>
            <div class="panel-sub">Jawaban per member</div>
        </div>
        <span class="text-[11.5px] text-stone font-light">
            {{ $responses->count() }} responden
        </span>
    </div>

    @foreach ($responses as $response)
    @php $member = $response->member; @endphp
    <div class="mb-4 pb-4 border-b border-cream-deep last:border-0 last:mb-0 last:pb-0">
        {{-- Info member --}}
        <div class="flex items-center gap-3 mb-3">
            <div class="w-8 h-8 rounded-full bg-olive-mid flex items-center justify-center
                        text-[11px] font-bold text-white shrink-0">
                {{ $member?->initials ?? '?' }}
            </div>
            <div>
                <div class="text-[13px] font-semibold text-olive">
                    {{ $member?->name ?? 'Unknown' }}
                </div>
                <div class="text-[11px] text-stone font-light">
                    Diisi {{ $response->completed_at?->format('d M Y, H:i') ?? '—' }}
                </div>
            </div>
        </div>

        {{-- Jawaban --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 sm:ml-11 ml-0">
            @foreach ($questionnaire->questions as $q)
            @php $ans = $response->answerFor($q->id); @endphp
            <div class="bg-cream-dark rounded-lg px-3 py-2.5">
                <div class="text-[10px] font-bold uppercase tracking-[.07em]
                            text-stone mb-1">
                    P{{ $q->order + 1 }}: {{ \Str::limit($q->question_text, 40) }}
                </div>
                <div class="text-[12.5px] text-olive font-medium">
                    {{ $ans ? $ans->display_answer : '—' }}
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endforeach
</div>

@endif {{-- end ada respons --}}

@endsection