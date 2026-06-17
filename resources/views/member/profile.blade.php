@extends('layouts.dashboard')
@section('title', 'Profil Saya — Klub Nuka')

@section('content')

@php
    $profileUpdateRoute = auth()->user()->isCoach()
        ? route('coach.profile.update')
        : route('member.profile.update');
    $passwordUpdateRoute = auth()->user()->isCoach()
        ? route('coach.profile.password')
        : route('member.profile.password');
@endphp

{{-- ── HEADER ──────────────────────────────────────────── --}}
<div class="flex justify-between items-start mb-8">
    <div>
        <h1 class="font-display text-[30px] font-normal text-olive">
            Profil <em class="italic font-light">Saya</em>
        </h1>
        <p class="text-[12.5px] text-stone font-light mt-1">
            Kelola data diri dan keamanan akun Anda
        </p>
    </div>
</div>

{{-- ── LAYOUT DUA KOLOM ─────────────────────────────────── --}}
<div class="grid grid-cols-1 xl:grid-cols-[268px_1fr] gap-5 items-start">

    {{-- ════ KIRI — Kartu Profil ════════════════════════ --}}
    <div class="space-y-4">

        {{-- Foto + Info --}}
        <div class="card text-center animate-scale-in-fade">

            {{-- Avatar dengan tombol upload --}}
            <div class="relative w-20 h-20 mx-auto mb-4 group cursor-pointer"
                 onclick="document.getElementById('photoInput').click()">

                @if ($user->profile_photo_url)
                    <img id="avatarPreview"
                         src="{{ $user->profile_photo_url }}"
                         alt="Foto profil"
                         class="w-20 h-20 rounded-full object-cover">
                @else
                    <div id="avatarInitials"
                         class="w-20 h-20 rounded-full bg-olive-mid flex items-center
                                justify-center text-2xl font-bold text-white">
                        {{ $user->initials }}
                    </div>
                @endif

                {{-- Overlay hover --}}
                <div class="absolute inset-0 bg-black/30 rounded-full opacity-0
                            group-hover:opacity-100 transition-opacity
                            flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none">
                        <path d="M9 2a7 7 0 100 14A7 7 0 009 2Z"
                              fill="rgba(255,255,255,.2)"/>
                        <path d="M6.5 7L9 4.5 11.5 7M9 4.5V11"
                              stroke="white" stroke-width="1.3"
                              stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M5 13.5h8" stroke="white"
                              stroke-width="1.3" stroke-linecap="round"/>
                    </svg>
                </div>
            </div>

            <div class="font-display text-[22px] font-normal text-olive mb-1">
                {{ $user->name }}
            </div>
            <div class="text-[12.5px] text-stone font-light mb-3">
                {{ $user->email }}
            </div>
            <span class="chip chip-green px-4 py-1 text-[11px]">
                {{ auth()->user()->isCoach() ? 'Coach Aktif' : 'Member Aktif' }}
            </span>

            {{-- Quick stats --}}
            <div class="grid grid-cols-2 gap-3 mt-5 pt-5 border-t border-cream-deep">
                @php
                $stats = [
                    ['Sesi Timbang',   $user->healthMetrics()->count()],
                    ['Berat Saat Ini', $latestMetric ? number_format($latestMetric->weight,1).' kg' : '—'],
                    ['BMI',            $latestMetric?->bmi ?? '—'],
                    ['Bergabung',      $user->created_at->format('M Y')],
                ];
                @endphp
                @foreach ($stats as [$lbl, $val])
                <div>
                    <div class="font-display text-[20px] font-semibold text-olive">
                        {{ $val }}
                    </div>
                    <div class="text-[11px] text-stone mt-0.5">{{ $lbl }}</div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Navigasi profil --}}
        <div class="card">
            <div class="space-y-0.5">
                @php
                $navItems = [
                    ['#data-diri',  'Edit Data Diri'],
                    ['#password',   'Ganti Password'],
                ];
                @endphp
                @foreach ($navItems as [$href, $label])
                <a href="{{ $href }}"
                   class="flex items-center px-3 py-2.5 rounded-lg text-[13px]
                          text-muted font-light hover:bg-cream-dark hover:text-olive
                          transition-colors">
                    {{ $label }}
                </a>
                @endforeach
                <button onclick="if(confirm('Yakin ingin keluar?')){
                            document.getElementById('logoutForm').submit()}"
                        class="w-full text-left flex items-center px-3 py-2.5
                               rounded-lg text-[13px] text-red-700 font-light
                               hover:bg-red-50 transition-colors">
                    Keluar dari Akun
                </button>
            </div>
        </div>

    </div>

    {{-- ════ KANAN — Form ════════════════════════════════ --}}
    <div class="space-y-5">

        {{-- Flash messages --}}
        @if (session('success'))
        <div class="px-5 py-3.5 bg-green-50 border border-green-200 rounded-xl
                    text-green-800 text-sm font-medium">
            {{ session('success') }}
        </div>
        @endif
        @if (session('success_password'))
        <div class="px-5 py-3.5 bg-green-50 border border-green-200 rounded-xl
                    text-green-800 text-sm font-medium">
            {{ session('success_password') }}
        </div>
        @endif

        {{-- ── PANEL: Edit Data Diri ─────────────────── --}}
        <div class="card" id="data-diri">
            <div class="text-[14.5px] font-semibold text-olive mb-5">
                Data Pribadi
            </div>

            {{-- Form upload foto (hidden, disubmit bersama form utama) --}}
            <form method="POST" action="{{ $profileUpdateRoute }}"
                  enctype="multipart/form-data" id="profileForm">
                @csrf @method('PUT')

                {{-- Input foto tersembunyi --}}
                <input type="file" id="photoInput" name="photo"
                       accept="image/jpg,image/jpeg,image/png,image/webp"
                       class="hidden" onchange="previewPhoto(this)">

                <div class="grid grid-cols-2 gap-4 mb-5">
                    <div>
                        <label class="form-label">
                            Nama Lengkap <span class="text-red-600">*</span>
                        </label>
                        <input type="text" name="name"
                               value="{{ old('name', $user->name) }}"
                               class="form-input @error('name') border-red-400 @enderror"
                               required>
                        @error('name')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="form-label">
                            Alamat Email <span class="text-red-600">*</span>
                        </label>
                        <input type="email" name="email"
                               value="{{ old('email', $user->email) }}"
                               class="form-input @error('email') border-red-400 @enderror"
                               required>
                        @error('email')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="form-label">Nomor HP / WhatsApp</label>
                        <input type="text" name="phone"
                               value="{{ old('phone', $user->phone) }}"
                               placeholder="0812-xxxx-xxxx"
                               class="form-input @error('phone') border-red-400 @enderror">
                        @error('phone')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="date" name="birth_date"
                               value="{{ old('birth_date',
                                   $user->birth_date?->format('Y-m-d')) }}"
                               class="form-input @error('birth_date') border-red-400 @enderror">
                        @error('birth_date')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="form-label">Jenis Kelamin</label>
                        <div class="relative">
                            <select name="gender"
                                    class="form-select pr-8
                                           @error('gender') border-red-400 @enderror">
                                <option value="">— Pilih —</option>
                                <option value="female"
                                    {{ old('gender', $user->gender) === 'female' ? 'selected' : '' }}>
                                    Perempuan
                                </option>
                                <option value="male"
                                    {{ old('gender', $user->gender) === 'male' ? 'selected' : '' }}>
                                    Laki-laki
                                </option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0
                                        right-3 flex items-center">
                                <svg width="12" height="12" viewBox="0 0 12 12" fill="none">
                                    <path d="M2 4l4 4 4-4" stroke="#9E9E8C"
                                          stroke-width="1.3" stroke-linecap="round"
                                          stroke-linejoin="round"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="form-label">Tinggi Badan (cm)</label>
                        <input type="number" name="height"
                               value="{{ old('height', $user->height) }}"
                               class="form-input @error('height') border-red-400 @enderror"
                               min="50" max="250" step="0.1">
                        @error('height')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-[10.5px] text-stone">Dapat diubah oleh Anda</p>
                    </div>
                </div>

                <div class="flex justify-end pt-4 border-t border-cream-deep">
                    <button type="submit"
                            class="btn-primary text-sm px-7 py-2.5 rounded-lg">
                        <svg width="13" height="13" viewBox="0 0 13 13" fill="none">
                            <path d="M2 6.5l3.5 3.5 5.5-6" stroke="white"
                                  stroke-width="1.5" stroke-linecap="round"
                                  stroke-linejoin="round"/>
                        </svg>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        {{-- ── PANEL: Ganti Password ─────────────────── --}}
        <div class="card" id="password">
            <div class="text-[14.5px] font-semibold text-olive mb-5">
                Ganti Password
            </div>

            <form method="POST"
                  action="{{ $passwordUpdateRoute }}">
                @csrf @method('PUT')

                <div class="space-y-4 mb-5">
                    <div>
                        <label class="form-label">
                            Password Lama <span class="text-red-600">*</span>
                        </label>
                        <input type="password" name="current_password"
                               placeholder="Masukkan password lama"
                               class="form-input
                                      @error('current_password') border-red-400 @enderror">
                        @error('current_password')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">
                                Password Baru <span class="text-red-600">*</span>
                            </label>
                            <input type="password" name="password"
                                   placeholder="Minimal 8 karakter"
                                   class="form-input
                                          @error('password') border-red-400 @enderror">
                            @error('password')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="form-label">
                                Konfirmasi Password <span class="text-red-600">*</span>
                            </label>
                            <input type="password" name="password_confirmation"
                                   placeholder="Ulangi password baru"
                                   class="form-input">
                        </div>
                    </div>
                </div>

                {{-- Syarat password --}}
                <div class="flex flex-wrap gap-2 mb-5">
                    @foreach ([
                        'Minimal 8 karakter',
                        'Huruf besar & kecil disarankan',
                        'Kombinasi angka disarankan',
                    ] as $rule)
                    <span class="text-[10.5px] text-stone bg-cream-dark
                                 px-3 py-1 rounded-full border border-cream-deep">
                        {{ $rule }}
                    </span>
                    @endforeach
                </div>

                <div class="flex justify-end pt-4 border-t border-cream-deep">
                    <button type="submit"
                            class="btn-primary text-sm px-7 py-2.5 rounded-lg">
                        <svg width="13" height="13" viewBox="0 0 13 13" fill="none">
                            <rect x="3" y="6" width="7" height="5.5" rx="1.2"
                                  stroke="white" stroke-width="1.3"/>
                            <path d="M4.5 6V4.5a2 2 0 014 0V6"
                                  stroke="white" stroke-width="1.3"
                                  stroke-linecap="round"/>
                        </svg>
                        Perbarui Password
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

{{-- Form logout tersembunyi --}}
<form id="logoutForm" method="POST" action="{{ route('logout') }}" class="hidden">
    @csrf
</form>

@endsection

@push('scripts')
<script>
function previewPhoto(input) {
    if (!input.files || !input.files[0]) return;

    const file = input.files[0];

    // Validasi ukuran (2MB)
    if (file.size > 2 * 1024 * 1024) {
        alert('Ukuran foto maksimal 2MB.');
        input.value = '';
        return;
    }

    const reader = new FileReader();
    reader.onload = function (e) {
        // Tampilkan preview
        const initials = document.getElementById('avatarInitials');
        const preview  = document.getElementById('avatarPreview');

        if (initials) {
            // Ganti div inisial dengan img
            const img = document.createElement('img');
            img.id        = 'avatarPreview';
            img.src       = e.target.result;
            img.alt       = 'Foto profil';
            img.className = 'w-20 h-20 rounded-full object-cover';
            initials.replaceWith(img);
        } else if (preview) {
            preview.src = e.target.result;
        }
    };
    reader.readAsDataURL(file);

    // Submit form otomatis setelah foto dipilih
    document.getElementById('profileForm').submit();
}
</script>
@endpush