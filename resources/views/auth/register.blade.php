@extends('layouts.auth')

@section('title', 'Daftar Member — Klub Nuka')

{{-- ── KIRI ─────────────────────────────────────────── --}}
@section('left-content')
<div>
    <h1 class="font-display text-5xl font-light leading-tight text-white/85 mb-5">
        Mulai<br>
        Perjalanan<br>
        <em class="italic">Sehat</em> Anda.
    </h1>
    <p class="text-sm text-white/40 font-light leading-relaxed max-w-xs">
        Bergabung dengan ratusan member Klub Nuka dan capai
        tubuh ideal bersama Coach berpengalaman kami.
    </p>
</div>
@endsection

{{-- ── KANAN ───────────────────────────────────────── --}}
@section('right-content')

<h2 class="font-display text-[30px] font-normal text-olive mb-1">
    Buat Akun Member
</h2>
<p class="text-sm text-stone font-light mb-7">
    Isi data di bawah untuk bergabung dengan Klub Nuka
</p>

{{-- Flash error --}}
@if ($errors->any())
    <div class="mb-5 px-4 py-3 bg-red-50 border border-red-200 rounded-lg">
        <p class="text-red-700 text-sm font-semibold mb-1">Terdapat kesalahan:</p>
        <ul class="text-red-600 text-xs space-y-0.5">
            @foreach ($errors->all() as $error)
                <li>• {{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('register') }}" class="space-y-4">
    @csrf

    {{-- Nama Lengkap --}}
    <div>
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="name" value="{{ old('name') }}"
               placeholder="Nama sesuai KTP"
               class="form-input @error('name') border-red-400 @enderror"
               required>
        @error('name')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Email --}}
    <div>
        <label class="form-label">Alamat Email</label>
        <input type="email" name="email" value="{{ old('email') }}"
               placeholder="nama@email.com"
               class="form-input @error('email') border-red-400 @enderror"
               required>
        @error('email')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- No HP --}}
    <div>
        <label class="form-label">Nomor HP / WhatsApp</label>
        <input type="text" name="phone" value="{{ old('phone') }}"
               placeholder="0812-xxxx-xxxx"
               class="form-input @error('phone') border-red-400 @enderror"
               required>
        @error('phone')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Tgl Lahir & Jenis Kelamin (2 kolom) --}}
    <div class="grid grid-cols-2 gap-3">
        <div>
            <label class="form-label">Tanggal Lahir</label>
            <input type="date" name="birth_date" value="{{ old('birth_date') }}"
                   class="form-input @error('birth_date') border-red-400 @enderror"
                   required>
            @error('birth_date')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="form-label">Jenis Kelamin</label>
            <select name="gender"
                    class="form-select @error('gender') border-red-400 @enderror"
                    required>
                <option value="">Pilih...</option>
                <option value="female" {{ old('gender') === 'female' ? 'selected' : '' }}>
                    Perempuan
                </option>
                <option value="male" {{ old('gender') === 'male' ? 'selected' : '' }}>
                    Laki-laki
                </option>
            </select>
            @error('gender')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- Tinggi Badan --}}
    <div>
        <label class="form-label">Tinggi Badan (cm)</label>
        <input type="number" name="height" value="{{ old('height') }}"
               placeholder="Contoh: 160"
               min="100" max="250" step="0.1"
               class="form-input @error('height') border-red-400 @enderror"
               required>
        <p class="mt-1 text-xs text-stone">
            Digunakan sebagai konstanta kalkulasi BMI
        </p>
        @error('height')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Password (2 kolom) --}}
    <div class="grid grid-cols-2 gap-3">
        <div>
            <label class="form-label">Password</label>
            <input type="password" name="password"
                   placeholder="Min. 8 karakter"
                   class="form-input @error('password') border-red-400 @enderror"
                   required>
            @error('password')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="form-label">Konfirmasi Password</label>
            <input type="password" name="password_confirmation"
                   placeholder="Ulangi password"
                   class="form-input"
                   required>
        </div>
    </div>

    {{-- Submit --}}
    <button type="submit"
            class="w-full py-3.5 bg-olive text-white font-semibold text-sm
                   rounded-lg tracking-wide shadow-olive/25 shadow-lg
                   hover:bg-olive-mid transition-all duration-200 hover:-translate-y-0.5 mt-2">
        Daftar Sekarang
    </button>
</form>

<p class="text-center text-sm text-stone mt-5">
    Sudah punya akun?
    <a href="{{ route('login') }}"
       class="text-olive font-semibold hover:text-olive-mid">
        Masuk di sini
    </a>
</p>

@endsection