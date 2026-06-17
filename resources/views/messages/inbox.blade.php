@extends('layouts.dashboard')

@section('title', 'Pesan — Klub Nuka')

@section('content')
{{-- ── HEADER ──────────────────────────────────────────────── --}}
<div class="flex justify-between items-start mb-8">
    <div>
        <h1 class="font-display text-[30px] font-normal text-olive">
            Pesan <em class="italic font-light">Inbox</em>
        </h1>
        <p class="text-[12.5px] text-stone font-light mt-1">
            Komunikasi dengan {{ auth()->user()->isCoach() ? 'member' : 'coach' }}
        </p>
    </div>
    @if ($unreadCount > 0)
    <div class="bg-red-100 text-red-700 px-4 py-2 rounded-lg text-sm font-medium">
        {{ $unreadCount }} pesan baru
    </div>
    @endif
</div>

{{-- ── CONVERSATIONS LIST ──────────────────────────────────── --}}
<div class="card animate-fade-in">
    @if ($conversations->isEmpty())
    <x-empty-state 
        icon="message"
        title="Belum ada percakapan"
        description="Mulai percakapan baru dengan {{ auth()->user()->isCoach() ? 'member' : 'coach' }}"
    />
    @else
    <div class="divide-y divide-cream-deep animate-stagger">
        @foreach ($conversations as $conversation)
        @php
            $otherUser = $conversation['other_user'];
            $lastMessageTime = $conversation['last_message_time'];
            $unreadCount = $conversation['unread_count'];
            $lastMessagePreview = Str::limit($conversation['last_message'], 60);
            $isFromCurrentUser = $conversation['is_from_current_user'];
        @endphp
        <a href="{{ route('messages.show', $otherUser) }}"
           class="flex items-center gap-4 p-4 hover:bg-cream-dk transition-smooth group
                  {{ $unreadCount > 0 ? 'bg-cream-pale/30' : '' }}
                  hover-lift"
            
            {{-- Avatar --}}
            <div class="w-12 h-12 rounded-full bg-olive text-white flex items-center justify-center
                        flex-shrink-0 text-sm font-semibold">
                {{ strtoupper(substr($otherUser->name, 0, 1)) }}
            </div>

            {{-- Info --}}
            <div class="flex-1 min-w-0">
                <div class="flex justify-between items-start mb-1">
                    <h3 class="font-medium text-olive {{ $unreadCount > 0 ? 'font-semibold' : '' }}">
                        {{ $otherUser->name }}
                    </h3>
                    <span class="text-[11px] text-stone whitespace-nowrap ml-2">
                        {{ $lastMessageTime->format('H:i') }}
                    </span>
                </div>
                <p class="text-sm text-muted truncate {{ $unreadCount > 0 ? 'font-medium' : 'font-light' }}">
                    @if ($isFromCurrentUser)
                    <span class="text-stone">Anda: </span>
                    @endif
                    {{ $lastMessagePreview }}
                </p>
            </div>

            {{-- Unread Badge --}}
            @if ($unreadCount > 0)
            <div class="w-6 h-6 rounded-full bg-red-600 text-white flex items-center justify-center
                        text-xs font-bold flex-shrink-0">
                {{ $unreadCount }}
            </div>
            @endif
        </a>
        @endforeach
    </div>
    @endif
</div>

{{-- Additional notes --}}
@if ($conversations->isNotEmpty())
<div class="mt-6 p-4 bg-olive/[.05] border border-olive/[.1] rounded-lg">
    <p class="text-xs text-olive font-light">
        💡 Klik pada percakapan untuk membuka chat atau kirim pesan baru
    </p>
</div>
@endif

@endsection
