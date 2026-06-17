@extends('layouts.dashboard')

@section('title', 'Chat dengan ' . $otherUser->name . ' — Klub Nuka')

@section('content')

{{-- ── HEADER/TOP BAR ──────────────────────────────────────── --}}
<div class="flex items-center justify-between mb-6 pb-6 border-b border-cream-deep">
    <div class="flex items-center gap-3">
        <a href="{{ route('messages.inbox') }}" class="text-olive hover:text-olive-mid transition">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                <path d="M12 16l-6-6 6-6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </a>
        <div class="w-10 h-10 rounded-full bg-olive text-white flex items-center justify-center text-sm font-semibold">
            {{ strtoupper(substr($otherUser->name, 0, 1)) }}
        </div>
        <div>
            <h2 class="font-semibold text-olive">{{ $otherUser->name }}</h2>
            <p class="text-xs text-stone font-light">{{ ucfirst($otherUser->role) }}</p>
        </div>
    </div>
</div>

{{-- ── MESSAGES CONTAINER ──────────────────────────────────── --}}
<div class="bg-cream-dk rounded-xl p-6 mb-6 h-[500px] overflow-y-auto space-y-4 animate-fade-in" id="messagesContainer">
    @forelse ($messages as $message)
    @php
        $isFromAuthUser = $message->sender_id === auth()->id();
    @endphp
    <div class="flex {{ $isFromAuthUser ? 'justify-end' : 'justify-start' }} animate-fade-in-up">
        <div class="max-w-md {{ $isFromAuthUser ? 'bg-olive text-white' : 'bg-white border border-cream-deep' }} 
                    rounded-lg p-4 transition-smooth">
            <p class="text-sm {{ $isFromAuthUser ? 'text-white' : 'text-text' }} break-words">
                {{ $message->content }}
            </p>
            <div class="flex items-center gap-2 mt-2 {{ $isFromAuthUser ? 'justify-end' : 'justify-start' }}">
                <span class="text-xs {{ $isFromAuthUser ? 'text-white/60' : 'text-stone' }}">
                    {{ $message->created_at->format('H:i') }}
                </span>
                @if ($isFromAuthUser)
                <svg width="14" height="14" viewBox="0 0 16 16" fill="none"
                     class="{{ $message->is_read ? 'text-white/80' : 'text-white/40' }}">
                    <path d="M2 8l3.5 3.5 8-8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                @endif
            </div>
        </div>
    </div>
    @empty
    <x-empty-state 
        icon="message"
        title="Mulai percakapan"
        description="Tidak ada pesan yet. Ketik pesan pertama Anda di bawah."
    />
    @endforelse
</div>

{{-- ── MESSAGE FORM ────────────────────────────────────────── --}}
<form action="{{ route('messages.store', $otherUser) }}" method="POST"
      class="flex items-end gap-3">
    @csrf

    <div class="flex-1">
        <textarea name="content"
                  placeholder="Ketik pesan Anda..."
                  class="w-full p-4 border border-cream-deep rounded-lg bg-white text-sm
                         placeholder-stone/40 resize-none focus:border-olive focus:ring-2
                         focus:ring-olive/20 transition"
                  rows="3"
                  required></textarea>
        @error('content')
        <p class="text-red-600 text-xs mt-1.5">{{ $message }}</p>
        @enderror
    </div>

    <button type="submit"
            class="bg-olive hover:bg-olive-mid text-white px-6 py-4 rounded-lg
                   font-medium transition-smooth flex items-center gap-2 flex-shrink-0 scale-active">
        <span>Kirim</span>
        <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
            <path d="M1 15l14-7-14-7" stroke="white" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </button>
</form>

{{-- ── SUCCESS MESSAGE ────────────────────────────────────── --}}
@if (session('success'))
<div class="mt-6 p-4 bg-green-100 border border-green-300 rounded-lg">
    <p class="text-green-700 text-sm font-medium">
        ✓ {{ session('success') }}
    </p>
</div>
@endif

{{-- ── AUTO SCROLL TO BOTTOM ────────────────────────────────– --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.getElementById('messagesContainer');
        container.scrollTop = container.scrollHeight;
    });
</script>

@endsection
