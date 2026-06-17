        <!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Klub Nuka')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes blurInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
                filter: blur(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
                filter: blur(0);
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-40px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(40px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes fadeInScale {
            from {
                opacity: 0;
                transform: scale(0.95);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }

        @keyframes shimmer {
            0% {
                background-position: -1000px 0;
            }
            100% {
                background-position: 1000px 0;
            }
        }

        /* Left Panel Animations */
        body {
            opacity: 0;
            animation: fadeInUp 0.8s ease-out 0.2s both;
        }

        .bg-olive {
            animation: slideInLeft 0.9s ease-out both;
        }

        .bg-olive .font-display {
            animation: fadeInUp 0.8s ease-out 0.3s both;
        }

        .bg-olive > div:nth-child(2) {
            animation: fadeInUp 0.8s ease-out 0.4s both;
        }

        .bg-olive > div:last-child {
            animation: fadeInUp 0.8s ease-out 0.5s both;
        }

        .bg-olive > div:last-child > div {
            animation: fadeInScale 0.6s ease-out both;
        }

        .bg-olive > div:last-child > div:nth-child(1) { animation-delay: 0.6s; }
        .bg-olive > div:last-child > div:nth-child(2) { animation-delay: 0.7s; }
        .bg-olive > div:last-child > div:nth-child(3) { animation-delay: 0.8s; }
        .bg-olive > div:last-child > div:nth-child(4) { animation-delay: 0.9s; }

        /* Right Panel Animations */
        .bg-cream {
            animation: slideInRight 0.9s ease-out both;
        }

        .bg-cream > div {
            animation: blurInUp 1s ease-out 0.3s both;
        }

        /* Form Elements */
        h2 {
            animation: blurInUp 0.8s ease-out 0.4s both;
        }

        h2 + p {
            animation: blurInUp 0.8s ease-out 0.5s both;
        }

        .mb-5 {
            animation: blurInUp 0.8s ease-out 0.6s both;
        }

        form {
            animation: blurInUp 0.8s ease-out 0.7s both;
        }

        form > div {
            animation: blurInUp 0.8s ease-out both;
        }

        form > div:nth-child(1) { animation-delay: 0.8s; }
        form > div:nth-child(2) { animation-delay: 0.85s; }
        form > div:nth-child(3) { animation-delay: 0.9s; }
        form > button { animation-delay: 0.95s; }

        /* Form Input Animations */
        .form-input {
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
            overflow: hidden;
        }

        .form-input::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,.1), transparent);
            animation: shimmer 2s infinite;
        }

        .form-input:focus {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(61, 74, 32, 0.12);
        }

        .form-input:hover:not(:focus) {
            border-color: rgba(61, 74, 32, 0.3);
            box-shadow: 0 4px 12px rgba(61, 74, 32, 0.05);
        }

        /* Form Label */
        .form-label {
            animation: fadeInUp 0.6s ease-out both;
            display: block;
        }

        /* Flash Messages */
        .bg-red-50, .bg-green-50 {
            animation: blurInUp 0.6s ease-out both;
        }

        .bg-red-50 {
            animation-delay: 0.3s;
        }

        /* Divider */
        .my-6 {
            animation: fadeInScale 0.8s ease-out 1.1s both;
        }

        /* Register Link */
        .text-center {
            animation: blurInUp 0.8s ease-out 1.15s both;
        }

        /* Button Animations */
        button[type="submit"] {
            animation: blurInUp 0.8s ease-out 0.95s both;
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
            overflow: hidden;
        }

        button[type="submit"]::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.1);
            transition: left 0.3s ease;
        }

        button[type="submit"]:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 32px rgba(61, 74, 32, 0.3);
        }

        button[type="submit"]:hover::before {
            left: 100%;
        }

        button[type="submit"]:active {
            transform: scale(0.98);
        }

        /* Checkbox Animation */
        input[type="checkbox"] {
            transition: all 0.3s ease;
        }

        input[type="checkbox"]:checked {
            animation: fadeInScale 0.3s ease-out;
        }

        /* Link Hover Effects */
        a.text-olive {
            position: relative;
            transition: color 0.3s ease;
        }

        a.text-olive::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 1.5px;
            background: currentColor;
            transition: width 0.3s ease;
        }

        a.text-olive:hover::after {
            width: 100%;
        }

        /* Error Message */
        p.text-red-600 {
            animation: blurInUp 0.6s ease-out both;
        }

        /* Decorative circles */
        .absolute.inset-0 {
            animation: pulse 6s ease-in-out infinite;
        }

        .absolute.inset-0 > div:first-child {
            animation: pulse 6s ease-in-out 1s infinite;
        }

        .absolute.inset-0 > div:last-child {
            animation: pulse 8s ease-in-out 2s infinite;
        }

        @media (max-width: 768px) {
            .grid.grid-cols-2 {
                grid-template-columns: 1fr;
            }

            .bg-olive {
                display: none;
            }

            .bg-cream {
                animation: slideInUp 0.9s ease-out both;
            }
        }
    </style>
</head>
<body class="font-body antialiased">

<div class="min-h-screen grid grid-cols-2">

    {{-- ── KIRI: Panel Olive ─────────────────────────── --}}
    <div class="bg-olive relative overflow-hidden flex flex-col justify-between p-16">

        {{-- Dekorasi latar --}}
        <div class="absolute inset-0 pointer-events-none">
            <div class="absolute -top-32 -right-32 w-96 h-96 bg-olive-mid/30 rounded-full"></div>
            <div class="absolute -bottom-20 -left-20 w-64 h-64 bg-white/[.03] rounded-full"></div>
        </div>

        {{-- Logo --}}
        <div class="relative z-10">
            <a href="{{ route('home') }}"
               class="font-display text-3xl font-normal text-white/90 tracking-wide">
                nuka
            </a>
        </div>

        {{-- Konten tengah --}}
        <div class="relative z-10">
            @yield('left-content')
        </div>

        {{-- Fitur list --}}
        <div class="relative z-10 space-y-3.5">
            @foreach ([
                'Dashboard progres kesehatan real-time',
                'Kalkulasi BMI & BMR otomatis',
                'Rapor kesehatan mingguan (PDF)',
                'Dipantau Coach berpengalaman',
            ] as $feat)
            <div class="flex items-center gap-3.5 text-white/55 text-sm font-light">
                <div class="w-7 h-7 shrink-0 border border-white/15 rounded-lg
                            flex items-center justify-center">
                    <svg width="13" height="13" viewBox="0 0 13 13" fill="none">
                        <path d="M2 6.5l3 3 6-6" stroke="rgba(255,255,255,.6)"
                              stroke-width="1.5" stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>
                </div>
                {{ $feat }}
            </div>
            @endforeach
        </div>
    </div>

    {{-- ── KANAN: Panel Form ──────────────────────────── --}}
    <div class="bg-cream flex items-center justify-start flex-col p-16 overflow-y-auto pb-32" style="min-height: 100vh;">
        <div class="w-full max-w-sm flex-1 flex flex-col justify-center">
            @yield('right-content')
        </div>
    </div>

</div>

<script>
    // ════════════════════════════════════════════════════════
    // INPUT FOCUS ANIMATIONS
    // ════════════════════════════════════════════════════════
    document.querySelectorAll('.form-input').forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.style.animation = 'none';
            this.style.transform = 'translateY(-2px)';
        });

        input.addEventListener('blur', function() {
            this.style.transform = 'translateY(0)';
        });

        // Add ripple effect on focus
        input.addEventListener('focus', function() {
            this.style.boxShadow = '0 8px 24px rgba(61, 74, 32, 0.15)';
        });

        input.addEventListener('blur', function() {
            this.style.boxShadow = '';
        });
    });

    // ════════════════════════════════════════════════════════
    // FORM SUBMISSION ANIMATION
    // ════════════════════════════════════════════════════════
    document.querySelector('form')?.addEventListener('submit', function(e) {
        const button = this.querySelector('button[type="submit"]');
        if (button) {
            button.style.opacity = '0.8';
            button.style.transform = 'scale(0.95)';
        }
    });

    // ════════════════════════════════════════════════════════
    // STAGGER ANIMATIONS FOR FORM ELEMENTS
    // ════════════════════════════════════════════════════════
    const formDivs = document.querySelectorAll('form > div');
    formDivs.forEach((div, index) => {
        div.style.setProperty('--stagger-delay', `${0.8 + index * 0.05}s`);
    });

    // ════════════════════════════════════════════════════════
    // ERROR MESSAGE ANIMATION
    // ════════════════════════════════════════════════════════
    document.querySelectorAll('.text-red-600').forEach((msg, index) => {
        msg.style.animation = `blurInUp 0.6s ease-out ${0.6 + index * 0.1}s both`;
    });

    // ════════════════════════════════════════════════════════
    // CHECKBOX LABEL INTERACTION
    // ════════════════════════════════════════════════════════
    document.querySelector('input[type="checkbox"]')?.addEventListener('change', function() {
        const label = this.closest('label');
        if (label) {
            label.style.transform = 'scale(1.02)';
            setTimeout(() => {
                label.style.transform = 'scale(1)';
            }, 200);
        }
    });

    // ════════════════════════════════════════════════════════
    // DECORATIVE ELEMENT PARALLAX
    // ════════════════════════════════════════════════════════
    document.addEventListener('mousemove', (e) => {
        const circles = document.querySelectorAll('.absolute.inset-0 > div');
        circles.forEach((circle, i) => {
            const x = (e.clientX / window.innerWidth - 0.5) * 20;
            const y = (e.clientY / window.innerHeight - 0.5) * 20;
            circle.style.transform = `translate(${x * (i + 1)}px, ${y * (i + 1)}px)`;
        });
    });

    // ════════════════════════════════════════════════════════
    // LINK HOVER EFFECTS
    // ════════════════════════════════════════════════════════
    document.querySelectorAll('a.text-olive').forEach(link => {
        link.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
        });

        link.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });

    // ════════════════════════════════════════════════════════
    // BUTTON CLICK RIPPLE EFFECT
    // ════════════════════════════════════════════════════════
    document.querySelector('button[type="submit"]')?.addEventListener('click', function(e) {
        const rect = this.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;

        const ripple = document.createElement('div');
        ripple.style.position = 'absolute';
        ripple.style.width = '20px';
        ripple.style.height = '20px';
        ripple.style.background = 'rgba(255, 255, 255, 0.5)';
        ripple.style.borderRadius = '50%';
        ripple.style.left = x + 'px';
        ripple.style.top = y + 'px';
        ripple.style.pointerEvents = 'none';
        ripple.style.animation = 'rippleEffect 0.6s ease-out';

        this.style.position = 'relative';
        this.style.overflow = 'hidden';
        this.appendChild(ripple);

        setTimeout(() => ripple.remove(), 600);
    });

    // Add ripple animation to stylesheet
    const style = document.createElement('style');
    style.textContent = `
        @keyframes rippleEffect {
            from {
                width: 20px;
                height: 20px;
                opacity: 1;
                transform: scale(1);
            }
            to {
                width: 400px;
                height: 400px;
                opacity: 0;
                transform: scale(1);
            }
        }
    `;
    document.head.appendChild(style);

    // ════════════════════════════════════════════════════════
    // PAGE TRANSITION SMOOTH LOADING
    // ════════════════════════════════════════════════════════
    window.addEventListener('load', () => {
        document.body.style.opacity = '1';
    });
</script>