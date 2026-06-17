@extends('layouts.dashboard')
@section('title', 'Jawaban Saya — Kuesioner')

@section('content')

<div class="flex items-center gap-3 mb-7">
    <a href="{{ route('member.questionnaires.index') }}"
       class="flex items-center gap-1.5 text-sm text-olive font-medium
              hover:text-olive-mid transition-colors">
        <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
            <path d="M9 2L4 7l5 5" stroke="currentColor"
                  stroke-width="1.4" stroke-linecap="round"
                  stroke-linejoin="round"/>
        </svg>
        Kuesioner
    </a>
    <span class="text-stone text-sm">/</span>
    <span class="text-olive font-medium">Jawaban Saya</span>
</div>

{{-- Flash --}}
@if (session('success'))
<div class="mb-5 px-5 py-3.5 bg-green-50 border border-green-200 rounded-xl
            text-green-800 text-sm font-medium flex items-center gap-3">
    <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
        <circle cx="8" cy="8" r="6" fill="#2D6A4F"/>
        <path d="M5 8l2.5 2.5 4-4" stroke="white"
              stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
    {{ session('success') }}
</div>
@endif

<div class="grid gap-5" style="grid-template-columns: 1fr 260px; align-items: start;">

    {{-- Jawaban --}}
    <div class="space-y-4">
        {{-- Header --}}
        <div class="card">
            <div class="h-1.5 -mt-6 -mx-6 mb-5 rounded-t-[14px]"
                 style="background:#2D6A4F;margin-top:-1.5rem;
                        margin-left:-1.5rem;margin-right:-1.5rem;
                        border-radius:14px 14px 0 0;"></div>
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 bg-green-900/[.08] rounded-full flex items-center
                            justify-center shrink-0">
                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none">
                        <path d="M3 9l5 5 7-8" stroke="#2D6A4F"
                              stroke-width="1.6" stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>
                </div>
                <div>
                    <div class="font-display text-[22px] font-semibold text-olive">
                        {{ $response->questionnaire?->title }}
                    </div>
                    <div class="text-[12px] text-stone font-light mt-1">
                        Diisi pada
                        {{ $response->completed_at?->locale('id')->isoFormat('D MMMM YYYY, HH:mm') }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Pertanyaan & jawaban --}}
        @foreach ($response->questionnaire->questions as $i => $q)
        @php $ans = $response->answerFor($q->id); @endphp
        <div class="card">
            <div class="flex items-start gap-3 mb-3">
                <div class="w-6 h-6 bg-olive/[.08] rounded-[5px] flex items-center
                            justify-center text-[10px] font-bold text-olive shrink-0 mt-0.5">
                    {{ $i + 1 }}
                </div>
                <div class="text-[13.5px] font-semibold text-olive leading-snug">
                    {{ $q->question_text }}
                </div>
            </div>

            <div class="ml-9">
                @if (! $ans)
                <span class="text-[13px] text-stone font-light italic">
                    Tidak dijawab
                </span>
                @elseif ($q->type === 'scale')
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-olive rounded-xl flex items-center
                                justify-center font-display text-[26px] font-semibold
                                text-white">
                        {{ $ans->answer_text }}
                    </div>
                    <div class="text-[13px] text-muted font-light">
                        dari 5
                        @php $val = (int) $ans->answer_text; @endphp
                        &mdash;
                        @if ($val <= 2) Tidak Setuju
                        @elseif ($val === 3) Netral
                        @else Setuju
                        @endif
                    </div>
                </div>
                @elseif ($q->type === 'checkbox')
                <div class="flex flex-wrap gap-2">
                    @foreach ($ans->answer_options ?? [] as $opt)
                    <span class="chip chip-green text-[12px] px-3 py-1">
                        {{ $opt }}
                    </span>
                    @endforeach
                </div>
                @else
                <div class="text-[13.5px] text-[#2C2C20] font-light leading-relaxed
                            bg-cream-dark rounded-lg px-4 py-3 border border-cream-deep">
                    {{ $ans->answer_text }}
                </div>
                @endif
            </div>
        </div>
        @endforeach
    </div>

    {{-- Sidebar info --}}
    <div class="space-y-4">
        <div class="card">
            <div class="text-[10.5px] font-bold uppercase tracking-[.09em]
                        text-stone mb-4">Ringkasan</div>
            <div class="space-y-3">
                @foreach ([
                    ['Status',      'Sudah Diisi'],
                    ['Total Soal',  $response->questionnaire->questions->count() . ' pertanyaan'],
                    ['Dijawab',     $response->answers->count() . ' pertanyaan'],
                    ['Tanggal',
                        $response->completed_at?->format('d M Y') ?? '—'],
                ] as [$lbl, $val])
                <div class="flex justify-between items-center py-2
                            border-b border-cream-deep last:border-0">
                    <span class="text-[12px] text-stone font-light">{{ $lbl }}</span>
                    <span class="text-[12.5px] font-medium text-olive">{{ $val }}</span>
                </div>
                @endforeach
            </div>
        </div>

        <a href="{{ route('member.questionnaires.index') }}"
           class="card block text-center hover:shadow-md hover:-translate-y-0.5
                  transition-all no-underline">
            <div class="text-[13px] font-medium text-olive mb-1">
                Kembali ke Kuesioner
            </div>
            <div class="text-[11.5px] text-stone font-light">
                Lihat kuesioner lain yang tersedia
            </div>
        </a>
    </div>
</div>

@endsection