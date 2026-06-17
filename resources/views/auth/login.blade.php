@extends('layouts.auth')

@section('title', 'Masuk — Klub Nuka')

{{-- ── KIRI ─────────────────────────────────────────── --}}
@section('left-content')
<div>
    <h1 class="font-display text-5xl font-light leading-tight text-white/85 mb-5">
        Monitor<br>
        <em class="italic font-light">Kesehatan</em><br>
        Anda.
    </h1>
    <p class="text-sm text-white/40 font-light leading-relaxed max-w-xs">
        Platform monitoring berbasis data dari Cafe Herbalife Jambi.
        Setiap angka adalah langkah menuju diri terbaik Anda.
    </p>
</div>
@endsection

{{-- ── KANAN ───────────────────────────────────────── --}}
@section('right-content')

<div class="w-full">
    {{-- Judul --}}
    <h2 class="font-display text-[34px] font-normal text-olive mb-1">
        Selamat Datang
    </h2>
    <p class="text-sm text-stone font-light mb-9">
        Masuk untuk melanjutkan perjalanan sehat Anda
    </p>

    {{-- Flash error / success --}}
    @if (session('error'))
        <div class="mb-5 px-4 py-3 bg-red-50 border border-red-200 rounded-lg
                    text-red-700 text-sm font-medium">
            {{ session('error') }}
        </div>
    @endif
    @if (session('success'))
        <div class="mb-5 px-4 py-3 bg-green-50 border border-green-200 rounded-lg
                    text-green-800 text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    {{-- Form --}}
    <form id="auth-login-form" method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        {{-- Email --}}
        <div>
            <label class="form-label">Alamat Email</label>
            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="nama@email.com"
                autocomplete="email"
                class="form-input @error('email') border-red-400 @enderror"
                required
            >
            @error('email')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Password --}}
        <div>
            <label class="form-label">Password</label>
            <input
                type="password"
                name="password"
                placeholder="Masukkan password"
                autocomplete="current-password"
                class="form-input @error('password') border-red-400 @enderror"
                required
            >
            @error('password')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Remember & Forgot --}}
        <div class="flex justify-between items-center">
            <label class="flex items-center gap-2 text-sm text-stone cursor-pointer">
                <input type="checkbox" name="remember" class="accent-olive">
                Ingat saya
            </label>
            <a href="#" class="text-sm text-olive font-medium hover:text-olive-mid">
                Lupa password?
            </a>
        </div>

        {{-- Submit Button --}}
        <button type="submit" class="w-full py-3.5 bg-olive text-white font-semibold text-sm rounded-lg tracking-wide shadow-olive/25 shadow-lg hover:bg-olive-mid transition-all duration-200 hover:-translate-y-0.5">
            Masuk
        </button>
    </form>

    {{-- Divider --}}
    <div class="flex items-center gap-3 my-6">
        <div class="flex-1 h-px bg-cream-deep"></div>
        <span class="text-xs text-stone">atau</span>
        <div class="flex-1 h-px bg-cream-deep"></div>
    </div>

    {{-- Register link --}}
    <p class="text-center text-sm text-stone">
        Belum punya akun?
        <a href="{{ route('register') }}"
           class="text-olive font-semibold hover:text-olive-mid">
            Daftar sekarang
        </a>
    </p>
</div>

@endsection