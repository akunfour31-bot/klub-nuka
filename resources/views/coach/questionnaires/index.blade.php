@extends('layouts.dashboard')
@section('title', 'Kuesioner — Klub Nuka')

@section('content')

<div class="flex justify-between items-start mb-8">
    <div>
        <h1 class="font-display text-[30px] font-normal text-olive">
            Kelola <em class="italic font-light">Kuesioner</em>
        </h1>
        <p class="text-[12.5px] text-stone font-light mt-1">
            Buat dan pantau respons kuesioner dari seluruh member
        </p>
    </div>
    <a href="{{ route('coach.questionnaires.create') }}"
       class="btn-primary text-sm px-5 py-2.5 rounded-lg">
        <svg width="13" height="13" viewBox="0 0 13 13" fill="none">
            <path d="M6.5 1.5v10M1.5 6.5h10" stroke="white"
                  stroke-width="1.5" stroke-linecap="round"/>
        </svg>
        Buat Kuesioner
    </a>
</div>

{{-- STAT CARDS --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-3.5 mb-6">
    <div class="bg-olive rounded-xl p-5">
        <div class="text-[11px] text-white/50 mb-1.5">Total Kuesioner</div>
        <div class="font-display text-[34px] font-semibold text-white leading-none">
            {{ $stats['total'] }}
        </div>
    </div>
    <div class="metric-card">
        <div class="text-[11px] text-stone mb-1.5">Sedang Aktif</div>
        <div class="font-display text-[34px] font-semibold text-olive leading-none">
            {{ $stats['active'] }}
        </div>
        <div class="text-[11.5px] text-stone mt-1 font-light">
            Bisa diisi member
        </div>
    </div>
    <div class="metric-card">
        <div class="text-[11px] text-stone mb-1.5">Total Member</div>
        <div class="font-display text-[34px] font-semibold text-olive leading-none">
            {{ $totalMembers }}
        </div>
        <div class="text-[11.5px] text-stone mt-1 font-light">
            Akun member terdaftar
        </div>
    </div>
</div>

{{-- DAFTAR KUESIONER --}}
<div class="card">
    <div class="panel-hd mb-5">
        <div class="panel-title">Semua Kuesioner</div>
    </div>

    @if ($questionnaires->isEmpty())
    <div class="py-12 text-center">
        <div class="w-12 h-12 border-2 border-cream-deep rounded-full
                    flex items-center justify-center mx-auto mb-3">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                <rect x="3" y="2" width="14" height="16" rx="2"
                      stroke="#C9BFB3" stroke-width="1.4"/>
                <path d="M7 7h6M7 10h6M7 13h4"
                      stroke="#C9BFB3" stroke-width="1.3"
                      stroke-linecap="round"/>
            </svg>
        </div>
        <p class="text-[13px] text-stone font-light">
            Belum ada kuesioner. Buat kuesioner pertama Anda!
        </p>
    </div>
    @else

    <div class="hidden md:flex items-center gap-3 px-3 py-2.5 bg-cream-dark rounded-lg
                mb-1 text-[9.5px] font-bold uppercase tracking-[.09em] text-stone">
        <div class="flex-[3]">Kuesioner</div>
        <div class="w-20 text-center">Pertanyaan</div>
        <div class="w-28 text-center">Respons</div>
        <div class="w-24 text-center">Status</div>
        <div class="w-28 text-center">Dibuat</div>
        <div class="w-28 text-center">Aksi</div>
    </div>

    @foreach ($questionnaires as $q)
    <div class="flex flex-col md:flex-row items-start md:items-center gap-3 px-3 py-4 rounded-lg
                hover:bg-cream transition-colors mb-0.5
                border border-transparent hover:border-cream-deep">

        {{-- Info --}}
        <div class="flex-[3]">
            <div class="text-[13.5px] font-semibold text-olive leading-snug">
                {{ $q->title }}
            </div>
            @if ($q->description)
            <div class="text-[11.5px] text-stone font-light mt-0.5 line-clamp-1">
                {{ \Str::limit($q->description, 80) }}
            </div>
            @endif
            @if ($q->closes_at)
            <div class="text-[11px] mt-1
                        {{ $q->is_expired ? 'text-red-700' : 'text-stone' }} font-light">
                Tutup: {{ $q->closes_at->format('d M Y, H:i') }}
                @if ($q->is_expired) (Berakhir) @endif
            </div>
            @endif
        </div>

        {{-- Jumlah pertanyaan --}}
        <div class="w-full md:w-20 text-left md:text-center mt-3 md:mt-0">
            <span class="font-display text-[20px] font-semibold text-olive leading-none">
                {{ $q->questions_count }}
            </span>
            <div class="text-[10px] text-stone mt-0.5">pertanyaan</div>
        </div>

        {{-- Respons --}}
        <div class="w-full md:w-28 text-left md:text-center mt-3 md:mt-0">
            <span class="font-display text-[20px] font-semibold text-olive leading-none">
                {{ $q->responses->count() }}
            </span>
            <div class="text-[10px] text-stone mt-0.5">
                dari {{ $totalMembers }} member
            </div>
            {{-- Progress bar mini --}}
            <div class="h-1 bg-cream-deep rounded-full mt-1.5 mx-0 md:mx-2 overflow-hidden">
                <div class="h-full bg-olive rounded-full transition-all"
                     style="width:{{ $totalMembers > 0
                        ? round(($q->responses->count() / $totalMembers) * 100)
                        : 0 }}%">
                </div>
            </div>
        </div>

        {{-- Status --}}
        <div class="w-full md:w-24 text-left md:text-center mt-3 md:mt-0">
            <span class="chip chip-{{ $q->status_color }} text-[11px]">
                {{ $q->status_label }}
            </span>
        </div>

        {{-- Tanggal --}}
        <div class="w-full md:w-28 text-left md:text-center mt-3 md:mt-0">
            <div class="text-[12px] text-[#1A1A14]">
                {{ $q->created_at->format('d M Y') }}
            </div>
        </div>

        {{-- Aksi --}}
        <div class="w-full md:w-28 flex flex-wrap md:flex-nowrap items-center justify-start md:justify-center gap-1.5 mt-3 md:mt-0">
            {{-- Hasil --}}
            <a href="{{ route('coach.questionnaires.results', $q) }}"
               class="w-7 h-7 rounded-[6px] border border-cream-deep bg-cream-dark
                      flex items-center justify-center hover:border-olive
                      transition-colors"
               title="Lihat Hasil">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none">
                    <path d="M2 9h2V5H2zM5 9h2V3H5zM8 9h2V7H8z"
                          stroke="#3D4A20" stroke-width="1.2"
                          stroke-linejoin="round"/>
                </svg>
            </a>

            {{-- Toggle aktif --}}
            <form method="POST"
                  action="{{ route('coach.questionnaires.toggle', $q) }}">
                @csrf @method('PATCH')
                <button type="submit"
                        title="{{ $q->is_active ? 'Nonaktifkan' : 'Aktifkan' }}"
                        class="w-7 h-7 rounded-[6px] border flex items-center
                               justify-center transition-colors
                               {{ $q->is_active
                                   ? 'border-green-300 bg-green-50 hover:bg-green-100'
                                   : 'border-cream-deep bg-cream-dark hover:border-olive' }}">
                    @if ($q->is_active)
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none">
                        <circle cx="6" cy="6" r="4" stroke="#2D6A4F" stroke-width="1.2"/>
                        <path d="M4 6l1.5 1.5 2.5-2.5"
                              stroke="#2D6A4F" stroke-width="1.2"
                              stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    @else
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none">
                        <circle cx="6" cy="6" r="4"
                                stroke="#9E9E8C" stroke-width="1.2"/>
                        <path d="M6 4v2M6 7.5v.5"
                              stroke="#9E9E8C" stroke-width="1.2"
                              stroke-linecap="round"/>
                    </svg>
                    @endif
                </button>
            </form>

            {{-- Hapus --}}
            <form method="POST"
                  action="{{ route('coach.questionnaires.destroy', $q) }}"
                  onsubmit="return confirm('Hapus kuesioner ini beserta semua jawaban?')">
                @csrf @method('DELETE')
                <button type="submit"
                        class="w-7 h-7 rounded-[6px] border border-cream-deep
                               bg-cream-dark flex items-center justify-center
                               hover:border-red-400 hover:bg-red-50 transition-colors">
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none">
                        <path d="M2 3.5h8M5 3.5V2.5h2v1"
                              stroke="#8B2635" stroke-width="1.2"
                              stroke-linecap="round"/>
                        <path d="M3 3.5l.5 6h5l.5-6"
                              stroke="#8B2635" stroke-width="1.2"
                              stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </form>
        </div>
    </div>
    @endforeach
    @endif
</div>

@endsection