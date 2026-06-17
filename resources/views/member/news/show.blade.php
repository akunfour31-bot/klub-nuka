@extends('layouts.dashboard')

@section('title', $news->title . ' - Klub Nuka')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('member.news.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 
           bg-gradient-to-r from-olive to-olive-mid text-white rounded-lg 
           font-medium text-sm transition-all duration-300 hover:shadow-lg hover:scale-105
           active:scale-95">
            ← Kembali
        </a>
    </div>

    @if($news->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($news->image))
        <div class="w-full max-h-96 overflow-hidden flex items-center justify-center bg-gray-100 rounded-xl mb-6 animate-blur-fade-in">
            <img src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}" 
                 class="w-full h-auto object-contain"
                 loading="lazy"
                 onerror="this.style.display='none'">
        </div>
    @else
        <div class="w-full max-h-96 overflow-hidden flex items-center justify-center bg-gray-100 rounded-xl mb-6 animate-blur-fade-in">
            <div class="text-stone text-sm">No image</div>
        </div>
    @endif

    <article class="card animate-blur-fade-in" style="animation-delay: 100ms;">
        <div class="flex items-center gap-2 mb-4">
            <span class="chip {{ in_array($news->category, ['info', 'event']) ? 'chip-blue' : 'chip-red' }}">
                {{ $news->category }}
            </span>
            <span class="text-xs text-gray-400">{{ $news->created_at->format('d M Y, h:i A') }}</span>
        </div>

        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">{{ $news->title }}</h1>
        
        <div class="flex items-center gap-3 pb-6 mb-6 border-b border-cream-deep text-sm text-gray-600">
            <div class="w-7 h-7 rounded-full bg-olive-mid text-white flex items-center justify-center font-bold text-xs">
                {{ substr($news->user?->name ?? 'Unknown', 0, 2) }}
            </div>
            <div>
                <p class="font-medium text-gray-800">{{ $news->user?->name ?? 'Unknown' }}</p>
                <p class="text-xs text-gray-400">Penulis / Coach</p>
            </div>
        </div>

        <div class="prose max-w-none text-gray-700 font-light leading-relaxed whitespace-pre-line">
            {!! nl2br(e($news->content)) !!}
        </div>
    </article>
</div>
@endsection