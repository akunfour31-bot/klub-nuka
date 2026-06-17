@extends('layouts.dashboard')
@section('title', 'Berita & Pengumuman — Klub Nuka')

@section('content')

<div class="flex justify-between items-start mb-8">
    <div>
        <h1 class="font-display text-[30px] font-normal text-olive">
            Berita &amp; <em class="italic font-light">Pengumuman</em>
        </h1>
        <p class="text-[12.5px] text-stone font-light mt-1">
            Kelola konten informasi untuk seluruh member
        </p>
    </div>
    <a href="{{ route('coach.news.create') }}"
       class="btn-primary text-sm px-5 py-2.5 rounded-lg">
        <svg width="13" height="13" viewBox="0 0 13 13" fill="none">
            <path d="M6.5 1.5v10M1.5 6.5h10" stroke="white"
                  stroke-width="1.5" stroke-linecap="round"/>
        </svg>
        Tulis Berita
    </a>
</div>

{{-- STAT CARDS --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-3.5 mb-6">
    <div class="bg-olive rounded-xl p-5">
        <div class="text-[11px] text-white/50 mb-1.5">Total Berita</div>
        <div class="font-display text-[34px] font-semibold text-white leading-none">
            {{ $stats['total'] }}
        </div>
    </div>
    <div class="metric-card">
        <div class="text-[11px] text-stone mb-1.5">Dipublikasikan</div>
        <div class="font-display text-[34px] font-semibold text-olive leading-none">
            {{ $stats['published'] }}
        </div>
        <div class="text-[11.5px] text-stone mt-1 font-light">
            Terlihat oleh member
        </div>
    </div>
    <div class="metric-card">
        <div class="text-[11px] text-stone mb-1.5">Draf</div>
        <div class="font-display text-[34px] font-semibold leading-none
                    {{ $stats['draft'] > 0 ? 'text-olive' : 'text-stone' }}">
            {{ $stats['draft'] }}
        </div>
        <div class="text-[11.5px] text-stone mt-1 font-light">
            Belum dipublikasikan
        </div>
    </div>
</div>

{{-- TABEL BERITA --}}
<div class="card">
    <div class="panel-hd">
        <div class="panel-title">Semua Berita</div>
    </div>

    @if ($news->isEmpty())
    <div class="py-12 text-center">
        <div class="w-12 h-12 border-2 border-cream-deep rounded-full
                    flex items-center justify-center mx-auto mb-3">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                <rect x="3" y="3" width="14" height="14" rx="2"
                      stroke="#C9BFB3" stroke-width="1.4"/>
                <path d="M7 7h6M7 10h6M7 13h4"
                      stroke="#C9BFB3" stroke-width="1.3"
                      stroke-linecap="round"/>
            </svg>
        </div>
        <p class="text-[13px] text-stone font-light">
            Belum ada berita. Tulis berita pertama Anda!
        </p>
    </div>
    @else

    {{-- Header tabel --}}
    <div class="hidden md:flex items-center gap-3 px-3 py-2.5 bg-cream-dark rounded-lg
                mb-1 text-[9.5px] font-bold uppercase tracking-[.09em] text-stone">
        <div class="flex-[3]">Judul Berita</div>
        <div class="w-28 text-center">Kategori</div>
        <div class="w-24 text-center">Status</div>
        <div class="w-32 text-center">Tanggal</div>
        <div class="w-24 text-center">Aksi</div>
    </div>

    @foreach ($news as $item)
    <div class="flex flex-col md:flex-row items-start md:items-center gap-3 px-3 py-3.5 rounded-lg
                hover:bg-cream transition-colors mb-0.5 border
                border-transparent hover:border-cream-deep">

        {{-- Judul --}}
        <div class="flex-[3]">
            <div class="text-[13px] font-medium text-[#1A1A14] leading-snug">
                {{ $item->title }}
            </div>
            <div class="text-[11px] text-stone font-light mt-0.5">
                {{ $item->excerpt }}
            </div>
        </div>

        {{-- Kategori --}}
        <div class="w-full md:w-28 text-left md:text-center mt-3 md:mt-0">
            <span class="chip chip-{{ $item->category_color }} text-[11px]">
                {{ $item->category_label }}
            </span>
        </div>

        {{-- Status --}}
        <div class="w-full md:w-24 text-left md:text-center mt-3 md:mt-0">
            @if ($item->is_published)
                <span class="chip chip-green text-[11px]">Published</span>
            @else
                <span class="chip chip-yellow text-[11px]">Draf</span>
            @endif
        </div>

        {{-- Tanggal --}}
        <div class="w-full md:w-32 text-left md:text-center mt-3 md:mt-0">
            <div class="text-[12px] text-[#1A1A14]">
                {{ $item->is_published && $item->published_at
                    ? $item->published_at->format('d M Y')
                    : $item->created_at->format('d M Y') }}
            </div>
            <div class="text-[10.5px] text-stone mt-0.5">
                {{ $item->is_published ? 'Dipublikasikan' : 'Dibuat' }}
            </div>
        </div>

        {{-- Aksi --}}
        <div class="w-full md:w-24 flex flex-wrap md:flex-nowrap items-center justify-start md:justify-center gap-1.5 mt-3 md:mt-0">
            {{-- Toggle Publish --}}
            <form method="POST"
                  action="{{ route('coach.news.toggle', $item) }}">
                @csrf @method('PATCH')
                <button type="submit"
                        title="{{ $item->is_published ? 'Sembunyikan' : 'Publish' }}"
                        class="w-7 h-7 rounded-[6px] border flex items-center
                               justify-center transition-colors
                               {{ $item->is_published
                                   ? 'border-green-300 bg-green-50 hover:bg-green-100'
                                   : 'border-cream-deep bg-cream-dark hover:border-olive' }}">
                    @if ($item->is_published)
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none">
                        <path d="M2 6a4 4 0 008 0 4 4 0 00-8 0Z"
                              stroke="#2D6A4F" stroke-width="1.2"/>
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

            {{-- Edit --}}
            <a href="{{ route('coach.news.edit', $item) }}"
               class="w-7 h-7 rounded-[6px] border border-cream-deep bg-cream-dark
                      flex items-center justify-center hover:border-olive
                      transition-colors">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none">
                    <path d="M8 2l2 2-6 6H2V8l6-6Z"
                          stroke="#3D4A20" stroke-width="1.2"
                          stroke-linejoin="round"/>
                </svg>
            </a>

            {{-- Hapus --}}
            <form method="POST"
                  action="{{ route('coach.news.destroy', $item) }}"
                  onsubmit="return confirm('Hapus berita ini?')">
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