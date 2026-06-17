@extends('layouts.dashboard')

@section('title', 'Edit ' . $user->name . ' — Klub Nuka')

@section('content')

{{-- ── BREADCRUMB + HEADER ─────────────────────────────── --}}
<div class="mb-7">
    <div class="flex items-center gap-2.5 mb-2 text-sm">
        <a href="{{ route('coach.dashboard') }}"
           class="text-stone hover:text-olive transition-colors">Dashboard</a>
        <span class="text-stone/50">/</span>
        <a href="{{ route('coach.members.index') }}"
           class="text-stone hover:text-olive transition-colors">Data Member</a>
        <span class="text-stone/50">/</span>
        <a href="{{ route('coach.members.show', $user->id) }}"
           class="text-stone hover:text-olive transition-colors">{{ $user->name }}</a>
        <span class="text-stone/50">/</span>
        <span class="text-olive font-medium">Edit</span>
    </div>
    <h1 class="font-display text-[30px] font-normal text-olive">
        Edit Data <em class="italic font-light">{{ $user->name }}</em>
    </h1>
</div>

{{-- ── FORM EDIT ────────────────────────────────────────── --}}
<div class="card max-w-2xl">
    <form action="{{ route('coach.members.update', $user->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- Nama --}}
        <div>
            <label for="name" class="block text-sm font-semibold text-olive mb-2">
                Nama Lengkap
            </label>
            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                   class="w-full px-4 py-2.5 border border-stone/20 rounded-lg
                          focus:outline-none focus:ring-2 focus:ring-olive/20 focus:border-olive
                          @error('name') border-red-500 @enderror"
                   placeholder="Masukkan nama lengkap" required>
            @error('name')
                <span class="text-red-600 text-sm mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        {{-- Email --}}
        <div>
            <label for="email" class="block text-sm font-semibold text-olive mb-2">
                Email
            </label>
            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                   class="w-full px-4 py-2.5 border border-stone/20 rounded-lg
                          focus:outline-none focus:ring-2 focus:ring-olive/20 focus:border-olive
                          @error('email') border-red-500 @enderror"
                   placeholder="Masukkan email" required>
            @error('email')
                <span class="text-red-600 text-sm mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        {{-- No. HP --}}
        <div>
            <label for="phone" class="block text-sm font-semibold text-olive mb-2">
                No. Handphone
            </label>
            <input type="tel" id="phone" name="phone" value="{{ old('phone', $user->phone) }}"
                   class="w-full px-4 py-2.5 border border-stone/20 rounded-lg
                          focus:outline-none focus:ring-2 focus:ring-olive/20 focus:border-olive
                          @error('phone') border-red-500 @enderror"
                   placeholder="Masukkan nomor handphone">
            @error('phone')
                <span class="text-red-600 text-sm mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        {{-- Tanggal Lahir & Jenis Kelamin --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="birth_date" class="block text-sm font-semibold text-olive mb-2">
                    Tanggal Lahir
                </label>
                <input type="date" id="birth_date" name="birth_date"
                       value="{{ old('birth_date', $user->birth_date?->format('Y-m-d')) }}"
                       class="w-full px-4 py-2.5 border border-stone/20 rounded-lg
                              focus:outline-none focus:ring-2 focus:ring-olive/20 focus:border-olive
                              @error('birth_date') border-red-500 @enderror">
                @error('birth_date')
                    <span class="text-red-600 text-sm mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="gender" class="block text-sm font-semibold text-olive mb-2">
                    Jenis Kelamin
                </label>
                <select id="gender" name="gender"
                        class="w-full px-4 py-2.5 border border-stone/20 rounded-lg
                               focus:outline-none focus:ring-2 focus:ring-olive/20 focus:border-olive
                               @error('gender') border-red-500 @enderror">
                    <option value="">Pilih jenis kelamin</option>
                    <option value="male" @selected(old('gender', $user->gender) === 'male')>Laki-laki</option>
                    <option value="female" @selected(old('gender', $user->gender) === 'female')>Perempuan</option>
                </select>
                @error('gender')
                    <span class="text-red-600 text-sm mt-1 block">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- Tinggi Badan --}}
        <div>
            <label for="height" class="block text-sm font-semibold text-olive mb-2">
                Tinggi Badan (cm)
            </label>
            <input type="number" id="height" name="height" step="0.01"
                   value="{{ old('height', $user->height) }}"
                   class="w-full px-4 py-2.5 border border-stone/20 rounded-lg
                          focus:outline-none focus:ring-2 focus:ring-olive/20 focus:border-olive
                          @error('height') border-red-500 @enderror"
                   placeholder="Masukkan tinggi badan dalam cm">
            @error('height')
                <span class="text-red-600 text-sm mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        {{-- Buttons --}}
        <div class="flex gap-3 pt-4 border-t border-stone/10">
            <a href="{{ route('coach.members.show', $user->id) }}"
               class="btn-outline px-6 py-2.5 rounded-lg">
                Batal
            </a>
            <button type="submit"
                    class="btn-primary px-6 py-2.5 rounded-lg">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

@endsection
