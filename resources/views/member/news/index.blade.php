@extends('layouts.dashboard')

@section('title', 'Berita & Pengumuman - Klub Nuka')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-olive mb-2">Berita & Pengumuman</h1>
        <p class="text-sm text-gray-600">Ikuti perkembangan terkini dan tips kesihatan daripada Coach anda.</p>
    </div>

    @if($news->isEmpty())
        <div class="card text-center py-12 animate-blur-fade-in">
            <p class="text-gray-500">Tiada berita atau pengumuman buat masa ini.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 animate-stagger">
            @foreach($news as $item)
                <div class="card flex flex-col justify-between hover:shadow-md transition-all overflow-hidden">
                    @if($item->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($item->image))
                        <div class="w-full max-h-80 overflow-hidden mb-3 bg-gray-100 flex items-center justify-center rounded-lg">
                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" 
                                 class="w-full h-auto object-contain hover:scale-105 transition-transform duration-300"
                                 loading="lazy" onerror="this.style.display='none'">
                        </div>
                    @else
                        <div class="w-full max-h-80 overflow-hidden mb-3 bg-gray-100 flex items-center justify-center rounded-lg">
                            <div class="text-stone text-sm">No image</div>
                        </div>
                    @endif
                    <div class="flex-1 flex flex-col">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="chip {{ in_array($item->category, ['info', 'event']) ? 'chip-blue' : 'chip-red' }}">
                                {{ $item->category }}
                            </span>
                            <span class="text-xs text-gray-400">{{ $item->created_at->diffForHumans() }}</span>
                        </div>
                        <h2 class="text-lg font-bold text-gray-800 mb-2 line-clamp-2 flex-1">{{ $item->title }}</h2>
                        <p class="text-sm text-gray-600 font-light mb-4 line-clamp-3">{{ Str::limit(strip_tags($item->content), 120) }}</p>
                    </div>
                    <div class="pt-4 border-t border-cream-deep flex items-center justify-between">
                        <span class="text-xs text-gray-500">Oleh: {{ $item->user?->name ?? 'Unknown' }}</span>
                        <a href="{{ route('member.news.show', $item->slug) }}" class="text-sm font-semibold text-olive hover:underline inline-flex items-center gap-1">
                            Baca Selengkapnya ➔
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $news->links() }}
        </div>
    @endif
</div>
@endsection