@extends('layouts.dashboard')
@section('title', 'Kuesioner — Klub Nuka')

@section('content')

<div class="mb-8">
    <h1 class="font-display text-[30px] font-normal text-olive">
        <em class="italic font-light">Kuesioner</em>
    </h1>
    <p class="text-[12.5px] text-stone font-light mt-1">
        Bantu Klub Nuka berkembang dengan mengisi kuesioner berikut
    </p>
</div>

{{-- ── KUESIONER TERSEDIA ──────────────────────────────── --}}
<div class="mb-8">
    <div class="text-[10.5px] font-bold uppercase tracking-[.1em] text-stone mb-4">
        Kuesioner Tersedia
    </div>

    @if ($questionnaires->isEmpty())
    <div class="card py-10 text-center">
        <div class="w-12 h-12 border-2 border-cream-deep rounded-full
                    flex items-center justify-center mx-auto mb-3">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                <path d="M10 5v5l3 3" stroke="#C9BFB3" stroke-width="1.4"
                      stroke-linecap="round"/>
                <circle cx="10" cy="10" r="7" stroke="#C9BFB3" stroke-width="1.4"/>
            </svg>
        </div>
        <p class="text-[13px] text-stone font-light">
            Belum ada kuesioner aktif saat ini. Cek kembali nanti!
        </p>
    </div>
    @else
    <div class="grid grid-cols-2 gap-4 animate-stagger">
        @foreach ($questionnaires as $q)
        @php $done = $q->already_answered; @endphp
        <div class="card border {{ $done ? 'border-green-200 bg-green-900/[.02]' : 'border-cream-deep' }}
                    hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">

            {{-- Top stripe --}}
            <div class="h-1 -mt-6 -mx-6 mb-5 rounded-t-[14px]"
                 style="background: {{ $done ? '#2D6A4F' : '#3D4A20' }};
                        margin-top:-1.5rem;margin-left:-1.5rem;
                        margin-right:-1.5rem;border-radius:14px 14px 0 0;">
            </div>

            <div class="flex justify-between items-start mb-3">
                <div class="text-[11px] text-stone font-light">
                    {{ $q->questions->count() }} pertanyaan
                    @if ($q->closes_at)
                    &middot; Tutup {{ $q->closes_at->format('d M Y') }}
                    @endif
                </div>
                @if ($done)
                <span class="chip chip-green text-[11px]">Sudah Diisi</span>
                @else
                <span class="chip chip-yellow text-[11px]">Belum Diisi</span>
                @endif
            </div>

            <h2 class="font-display text-[19px] font-semibold text-olive
                       leading-tight mb-2">
                {{ $q->title }}
            </h2>

            @if ($q->description)
            <p class="text-[12.5px] text-muted font-light leading-relaxed mb-4">
                {{ \Str::limit($q->description, 100) }}
            </p>
            @endif

            <div class="flex items-center justify-between pt-3 border-t border-cream-deep">
                <div class="text-[11.5px] text-stone font-light">
                    Oleh {{ $q->author?->name ?? 'Coach' }}
                </div>
                @if ($done)
                <span class="text-[12.5px] text-green-700 font-semibold
                             flex items-center gap-1.5">
                    <svg width="13" height="13" viewBox="0 0 13 13" fill="none">
                        <path d="M2 6.5l3.5 3.5 5.5-6"
                              stroke="#2D6A4F" stroke-width="1.4"
                              stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Terima kasih!
                </span>
                @else
                <a href="{{ route('member.questionnaires.fill', $q) }}"
                   class="flex items-center gap-1.5 text-[12.5px] font-semibold
                          text-olive hover:text-olive-mid transition-colors">
                    Isi Sekarang
                    <svg width="13" height="13" viewBox="0 0 13 13" fill="none">
                        <path d="M4 6.5h6M7.5 4l2.5 2.5L7.5 9"
                              stroke="currentColor" stroke-width="1.4"
                              stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>

{{-- ── RIWAYAT PENGISIAN ────────────────────────────────── --}}
@if ($answered->isNotEmpty())
<div>
    <div class="text-[10.5px] font-bold uppercase tracking-[.1em] text-stone mb-4">
        Riwayat Pengisian
    </div>
    <div class="card">
        @foreach ($answered as $resp)
        <div class="flex items-center gap-3 py-3.5 border-b border-cream-deep
                    last:border-0">
            <div class="w-9 h-9 bg-olive/[.08] rounded-[8px] flex items-center
                        justify-center shrink-0">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <rect x="2.5" y="2" width="11" height="12" rx="1.5"
                          stroke="#3D4A20" stroke-width="1.2"/>
                    <path d="M5 5.5h6M5 8h6M5 10.5h3"
                          stroke="#3D4A20" stroke-width="1.1"
                          stroke-linecap="round"/>
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <div class="text-[13px] font-medium text-olive truncate">
                    {{ $resp->questionnaire?->title ?? 'Kuesioner dihapus' }}
                </div>
                <div class="text-[11px] text-stone font-light mt-0.5">
                    Diisi {{ $resp->completed_at?->locale('id')->isoFormat('D MMMM YYYY, HH:mm') ?? '—' }}
                    @if ($resp->questionnaire?->author)
                    &middot; Oleh {{ $resp->questionnaire->author->name }}
                    @endif
                </div>
            </div>
            <a href="{{ route('member.questionnaires.response', $resp->id) }}"
               class="text-[12px] font-semibold text-olive hover:text-olive-mid
                      transition-colors shrink-0 flex items-center gap-1">
                Lihat Jawaban
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none">
                    <path d="M3.5 6h5M6.5 3.5L9 6l-2.5 2.5"
                          stroke="currentColor" stroke-width="1.3"
                          stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
        </div>
        @endforeach
    </div>
</div>
@endif

@endsection