<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Klub Nuka')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-body antialiased bg-cream-dark">

<div class="flex flex-col min-h-screen md:flex-row">

    {{-- ════════════════════════════════════════════════
         SIDEBAR
         ════════════════════════════════════════════════ --}}
    <aside class="w-full md:w-[236px] shrink-0 bg-olive flex flex-col py-6 px-[18px]
                 md:sticky md:top-0 md:h-screen overflow-y-auto">

        {{-- Logo --}}
        <div class="flex items-center gap-2.5 px-2.5 pb-6
                    border-b border-white/[.08] mb-2">
            <div class="w-8 h-8 shrink-0 border border-white/20
                        rounded-[7px] flex items-center justify-center">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <path d="M8 13C8 8.5 5 6.5 5 6.5C7.5 6.5 10 8 8 13Z"
                          fill="rgba(255,255,255,.75)"/>
                    <path d="M8 13C8 8.5 11 6.5 11 6.5C8.5 6.5 6 8 8 13Z"
                          fill="rgba(255,255,255,.45)"/>
                    <line x1="8" y1="13" x2="8" y2="5"
                          stroke="rgba(255,255,255,.25)" stroke-width="1"
                          stroke-linecap="round"/>
                </svg>
            </div>
            <div>
                <div class="font-display text-[19px] font-semibold
                            text-white/90 tracking-wide leading-none">nuka</div>
                <div class="text-[9.5px] text-white/30 mt-0.5 font-light">
                    @auth
                        {{ auth()->user()->isCoach() ? 'Coach Panel' : 'Klub Kesehatan' }}
                    @endauth
                </div>
            </div>
        </div>

        {{-- ── MENU MEMBER ──────────────────────────── --}}
        @auth
        @if(auth()->user()->isMember())

        <div class="text-[9.5px] font-bold tracking-[.14em] uppercase
                    text-white/25 px-2.5 pt-5 pb-2">Menu Utama</div>

        <a href="{{ route('member.dashboard') }}"
           class="sidebar-item {{ request()->routeIs('member.dashboard') ? 'active' : '' }}">
            @include('components.icons.grid') Dashboard
        </a>
        <a href="{{ route('member.trend') }}"
           class="sidebar-item {{ request()->routeIs('member.trend') ? 'active' : '' }}">
            @include('components.icons.chart') Tren Kesehatan
        </a>
        <a href="{{ route('member.history') }}"
           class="sidebar-item {{ request()->routeIs('member.history') ? 'active' : '' }}">
            @include('components.icons.list') Riwayat Data
        </a>
        <a href="{{ route('member.news.index') }}"
           class="sidebar-item {{ request()->routeIs('member.news.*') ? 'active' : '' }}">
            @include('components.icons.news') Berita
        </a>
        <a href="{{ route('member.questionnaires.index') }}"
           class="sidebar-item {{ request()->routeIs('member.questionnaires.*') ? 'active' : '' }}">
            @include('components.icons.questionnaire') Kuesioner
        </a>
        <button type="button"
           class="sidebar-item {{ request()->routeIs('member.report*') ? 'active' : '' }} text-left w-full"
           onclick="openDownloadConfirmModal()">
            @include('components.icons.download') Unduh Rapor
        </button>

        <div class="text-[9.5px] font-bold tracking-[.14em] uppercase
                    text-white/25 px-2.5 pt-5 pb-2">Akun</div>

        <a href="{{ route('member.profile.edit') }}"
           class="sidebar-item {{ request()->routeIs('member.profile*') ? 'active' : '' }}">
            @include('components.icons.user') Profil Saya
        </a>

        @endif

        {{-- ── MENU COACH ─────────────── --}}
        @if(auth()->user()->isCoach())

        <div class="text-[9.5px] font-bold tracking-[.14em] uppercase text-white/25 px-2.5 pt-5 pb-2">Monitoring</div>
        <a href="{{ route('coach.dashboard') }}"
           class="sidebar-item {{ request()->routeIs('coach.dashboard') ? 'active' : '' }}">
            @include('components.icons.grid') Dashboard
        </a>
        <a href="{{ route('coach.members.index') }}"
           class="sidebar-item {{ request()->routeIs('coach.members.*') ? 'active' : '' }}">
            @include('components.icons.users') Data Member
        </a>
        <a href="{{ route('coach.metrics.create') }}"
           class="sidebar-item {{ request()->routeIs('coach.metrics.*') ? 'active' : '' }}">
            @include('components.icons.plus') Input Data Baru
        </a>
        <a href="{{ route('coach.report') }}"
           class="sidebar-item {{ request()->routeIs('coach.report') ? 'active' : '' }}">
            @include('components.icons.chart') Laporan Global
        </a>
        <a href="{{ route('coach.news.index') }}"
           class="sidebar-item {{ request()->routeIs('coach.news.*') ? 'active' : '' }}">
            @include('components.icons.news') Berita & Pengumuman
        </a>
        <a href="{{ route('coach.profile.edit') }}"
           class="sidebar-item {{ request()->routeIs('coach.profile.*') || request()->routeIs('coach.profile.edit') ? 'active' : '' }}">
            @include('components.icons.user') Profil Saya
        </a>
        <a href="{{ route('coach.questionnaires.index') }}"
           class="sidebar-item {{ request()->routeIs('coach.questionnaires.*') ? 'active' : '' }}">
            @include('components.icons.questionnaire') Kuesioner
        </a>

        @endif
        @endauth

        {{-- ── USER INFO & LOGOUT ───────────────────── --}}
        <div class="mt-auto pt-4 border-t border-white/[.08]">
            @auth
            <div class="flex items-center gap-2.5 px-2.5 py-2 mb-1">
                <div class="w-8 h-8 rounded-full flex items-center justify-center
                            text-[11px] font-bold text-white shrink-0
                            {{ auth()->user()->isCoach() ? 'bg-gold' : 'bg-olive-mid' }}">
                    {{ auth()->user()->initials }}
                </div>
                <div>
                    <div class="text-[13px] font-medium text-white/85 truncate max-w-[140px]">
                        {{ auth()->user()->name }}
                    </div>
                    <div class="text-[10px] text-white/35">
                        {{ auth()->user()->isCoach() ? 'Coach / Admin' : 'Member' }}
                    </div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="sidebar-item w-full text-left text-white/40
                               hover:text-red-400">
                    @include('components.icons.logout')
                    Keluar
                </button>
            </form>
            @endauth
        </div>

    </aside>

    {{-- ════════════════════════════════════════════════
         MAIN CONTENT
         ════════════════════════════════════════════════ --}}
    <main class="flex-1 min-w-0 p-4 md:p-8 overflow-y-auto">

        {{-- Flash messages with animation --}}
        @if (session('success'))
            <div class="mb-6 px-5 py-3.5 bg-green-50 border border-green-200
                        rounded-lg text-green-800 text-sm font-medium animate-slide-in-left">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="mb-6 px-5 py-3.5 bg-red-50 border border-red-200
                        rounded-lg text-red-700 text-sm font-medium animate-slide-in-left">
                {{ session('error') }}
            </div>
        @endif

        {{-- Content with page transition animation --}}
        <div class="animate-slide-in-left">
            @yield('content')
        </div>
    </main>
</div>

{{-- ════════════════════════════════════════════════
     MODAL KONFIRMASI UNDUH RAPOR
     ════════════════════════════════════════════════ --}}
<div id="downloadConfirmModal" class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl shadow-xl max-w-sm mx-4 overflow-hidden animate-in fade-in zoom-in-95 duration-300">
        {{-- Header --}}
        <div class="bg-gradient-to-r from-olive to-olive-mid px-6 py-6">
            <h2 class="text-lg font-semibold text-white">Konfirmasi Unduhan</h2>
        </div>

        {{-- Content --}}
        <div class="px-6 py-6">
            <p class="text-[13px] text-stone leading-relaxed">
                Unduh <strong class="text-olive">Rapor PDF</strong> dengan data kesehatan Anda?
            </p>
        </div>

        {{-- Footer --}}
        <div class="bg-cream-dark px-6 py-4 flex gap-3 justify-end border-t border-cream-deep">
            <button type="button" 
                    class="px-5 py-2 rounded-lg text-[12.5px] font-medium
                           text-stone border border-cream-deep hover:bg-cream-deep
                           transition-colors"
                    onclick="closeDownloadConfirmModal()">
                Batal
            </button>
            <button type="button" 
                    class="px-5 py-2 rounded-lg text-[12.5px] font-medium
                           bg-olive text-white hover:bg-olive-mid
                           transition-colors flex items-center gap-2"
                    onclick="confirmDownloadPdf()">
                <svg width="13" height="13" viewBox="0 0 13 13" fill="none">
                    <path d="M6.5 1.5v7M4 6l2.5 2.5L9 6" stroke="white"
                          stroke-width="1.4" stroke-linecap="round"
                          stroke-linejoin="round"/>
                    <path d="M1.5 10.5h10" stroke="white"
                          stroke-width="1.4" stroke-linecap="round"/>
                </svg>
                Unduh Sekarang
            </button>
        </div>
    </div>
</div>

<script>
// Modal Konfirmasi Unduh Rapor
function openDownloadConfirmModal() {
    const modal = document.getElementById('downloadConfirmModal');
    if (modal) {
        modal.classList.remove('hidden');
        // Menambahkan event listener untuk menutup modal saat klik di luar modal
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                closeDownloadConfirmModal();
            }
        });
    }
}

function closeDownloadConfirmModal() {
    const modal = document.getElementById('downloadConfirmModal');
    if (modal) {
        modal.classList.add('hidden');
    }
}

function confirmDownloadPdf() {
    closeDownloadConfirmModal();
    // Mengarahkan langsung ke route generate untuk download
    window.location.href = "{{ route('member.report.generate') }}";
}

// Close modal dengan tombol Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeDownloadConfirmModal();
    }
});
</script>

@stack('scripts')
</body>
</html>