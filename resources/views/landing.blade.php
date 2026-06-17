<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klub Nuka — Cafe Herbalife Jambi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --olive: #3D4A20;
            --olive-mid: #5C6E2E;
            --olive-soft: #8A9E52;
            --olive-pale: #C8D4A8;
            --cream: #FAF7F2;
            --cream-dk: #F0EBE0;
            --cream-deep: #E3DBD0;
            --stone: #C9BFB3;
            --gold: #B8966E;
            --gold-lt: #D4B48C;
            --text: #1A1A14;
            --muted: #6B6B5A;
            --faint: #9E9E8C;
            --ok: #2D6A4F;
            --warn: #B57A2D;
            --danger: #8B2635;
            --danger-s: #C0392B;
            --white: #FFFFFF;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: var(--cream);
            color: var(--text);
            -webkit-font-smoothing: antialiased;
            line-height: 1.5;
            opacity: 0;
            animation: fadeInUp 0.8s ease-out 0.2s both;
            overflow-x: hidden;
        }

        a { text-decoration: none; }

        .btn-fill {
            font-size: 13.5px;
            font-weight: 600;
            color: #fff;
            background: var(--olive);
            border: 1.5px solid var(--olive);
            padding: 9px 22px;
            border-radius: 100px;
            cursor: pointer;
            transition: all .22s;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            box-shadow: 0 4px 18px rgba(61,74,32,.24);
        }

        .btn-fill:hover {
            background: var(--olive-mid);
            transform: translateY(-1px);
        }

        .btn-ghost {
            font-size: 13.5px;
            font-weight: 500;
            color: var(--olive);
            background: transparent;
            border: 1.5px solid var(--cream-deep);
            padding: 9px 22px;
            border-radius: 100px;
            cursor: pointer;
            transition: all .2s;
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .btn-ghost:hover {
            border-color: var(--olive);
        }

        /* LANDING PAGE */
        .land { background: var(--cream); min-height: 100vh; }

        .land-nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 56px;
            height: 70px;
            border-bottom: 1px solid var(--cream-deep);
        }

        .land-logo {
            display: flex;
            align-items: center;
            gap: 11px;
            font-family: 'Cormorant Garamond', serif;
            font-size: 26px;
            font-weight: 600;
            color: var(--olive);
            letter-spacing: .02em;
        }

        .land-logo-box {
            width: 38px;
            height: 38px;
            border: 1.5px solid var(--olive);
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .nav-links {
            display: flex;
            gap: 34px;
            list-style: none;
        }

        .nav-links a {
            font-size: 13.5px;
            font-weight: 400;
            color: var(--muted);
            transition: color .2s;
        }

        .nav-links a:hover {
            color: var(--olive);
        }

        /* HERO */
        .hero {
            display: grid;
            grid-template-columns: 54% 46%;
            min-height: calc(100vh - 70px);
        }

        .hero-l {
            padding: 72px 72px 72px 56px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .hero-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 70px;
            line-height: 1.05;
            font-weight: 300;
            color: var(--olive);
            margin-bottom: 22px;
        }

        .hero-title em {
            font-style: italic;
            font-weight: 400;
        }

        .hero-title strong {
            font-weight: 700;
            display: block;
        }

        .hero-body {
            font-size: 15px;
            line-height: 1.78;
            color: var(--muted);
            max-width: 430px;
            margin-bottom: 40px;
            font-weight: 300;
        }

        .hero-ctas {
            display: flex;
            gap: 13px;
            align-items: center;
            margin-bottom: 52px;
        }

        .hero-stats {
            display: flex;
            gap: 0;
            padding-top: 36px;
            border-top: 1px solid var(--cream-deep);
        }

        .stat-b {
            padding-right: 36px;
            margin-right: 36px;
            border-right: 1px solid var(--cream-deep);
        }

        .stat-b:last-child {
            border-right: none;
            padding-right: 0;
            margin-right: 0;
        }

        .stat-n {
            font-family: 'Cormorant Garamond', serif;
            font-size: 38px;
            font-weight: 600;
            line-height: 1;
            color: var(--olive);
        }

        .stat-l {
            font-size: 11.5px;
            color: var(--faint);
            margin-top: 5px;
            letter-spacing: .02em;
        }

        .hero-r {
            background: linear-gradient(135deg, var(--olive) 0%, #4a5e28 50%, #2d3815 100%);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: fadeInScale 0.8s ease-out 0.2s both;
            background-attachment: fixed;
        }

        .hero-r::before {
            content: '';
            position: absolute;
            width: 480px;
            height: 480px;
            border: 1px solid rgba(255,255,255,.06);
            border-radius: 50%;
            top: 50%;
            left: 50%;
            transform: translate(-50%,-50%);
            animation: pulse 6s ease-in-out infinite;
        }

        .hero-r::after {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            border: 1px solid rgba(255,255,255,.09);
            border-radius: 50%;
            top: 50%;
            left: 50%;
            transform: translate(-50%,-50%);
            animation: pulse 8s ease-in-out 1s infinite;
        }

        .h-card {
            position: relative;
            z-index: 2;
            background: rgba(250,247,242,.09);
            border: 1.5px solid rgba(255,255,255,.3);
            backdrop-filter: blur(30px);
            -webkit-backdrop-filter: blur(30px);
            border-radius: 32px;
            padding: 38px 36px;
            width: 340px;
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.5), inset 1px 1px 0 rgba(255,255,255,.2), inset -1px -1px 0 rgba(0,0,0,.1);
            transition: all 0.3s ease;
        }

        .h-card:hover {
            background: rgba(250,247,242,.12);
            border-color: rgba(255, 255, 255, 0.5);
            box-shadow: 0 35px 100px rgba(0, 0, 0, 0.6), inset 1px 1px 0 rgba(255,255,255,.25), inset -1px -1px 0 rgba(0,0,0,.15);
        }

        .hc-head {
            display: flex;
            align-items: center;
            gap: 11px;
            padding-bottom: 18px;
            border-bottom: 1px solid rgba(255,255,255,.15);
            margin-bottom: 20px;
            animation: fadeInLeft 0.6s ease-out 1.4s both;
        }

        .hc-av {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(255,255,255,.2), rgba(255,255,255,.1));
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1.5px solid rgba(255,255,255,.2);
            animation: pulse 2s ease-in-out 1.6s infinite;
            box-shadow: 0 8px 20px rgba(0,0,0,.2), inset 1px 1px 0 rgba(255,255,255,.3);
        }

        .hc-name {
            font-size: 15.5px;
            font-weight: 700;
            color: #fff;
            letter-spacing: .01em;
        }

        .hc-sub {
            font-size: 11.5px;
            color: rgba(255,255,255,.55);
            margin-top: 2px;
            font-weight: 400;
        }

        .hc-metrics {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 14px;
            margin-bottom: 22px;
            animation: fadeInUp 0.6s ease-out 1.6s both;
        }

        .hc-mv {
            font-family: 'Cormorant Garamond', serif;
            font-size: 28px;
            font-weight: 700;
            line-height: 1;
            color: #fff;
            letter-spacing: .02em;
        }

        .hc-ml {
            font-size: 10px;
            color: rgba(255,255,255,.45);
            margin-top: 4px;
            letter-spacing: .05em;
            font-weight: 500;
            text-transform: uppercase;
        }

        .hc-bar {
            height: 4px;
            background: rgba(255,255,255,.1);
            border-radius: 3px;
            overflow: hidden;
            margin-top: 16px;
            animation: fadeInUp 0.6s ease-out 1.8s both;
            box-shadow: inset 0 2px 4px rgba(0,0,0,.2);
        }

        .hc-bar-fill {
            height: 100%;
            border-radius: 3px;
            background: linear-gradient(90deg, rgba(160,210,140,.6), rgba(160,210,140,.95), rgba(190,240,160,1));
            animation: shimmer 2s linear 2s infinite;
            background-size: 200% 100%;
            box-shadow: 0 0 10px rgba(160,210,140,.4);
        }

        .hc-bar-row {
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            color: rgba(255,255,255,.45);
            margin-top: 6px;
            animation: fadeInUp 0.6s ease-out 2s both;
            font-weight: 500;
        }

        /* Responsive fixes to prevent horizontal overflow and improve mobile layout */
        @media (max-width: 1200px) {
            .land-nav { padding: 0 28px; }
            .hero { grid-template-columns: 1fr; min-height: auto; }
            .hero-l { padding: 48px 28px; }
            .hero-r { padding: 40px 20px; background-attachment: initial; }
            .h-card { width: min(340px, 92%); padding: 28px; }
            .hero-title { font-size: 44px; }
            .hero-body { max-width: 100%; }
        }

        @media (max-width: 640px) {
            .land-nav { padding: 0 16px; height: 64px; }
            .nav-links { display: none; }
            .hero-l { padding: 34px 16px; }
            .hero-title { font-size: 34px; margin-bottom: 14px; }
            .hero-ctas { flex-direction: column; align-items: stretch; gap: 10px; }
            .btn-fill, .btn-ghost { width: 100%; justify-content: center; }
            .hc-metrics { grid-template-columns: 1fr; }
            .hc-mv { font-size: 22px; }
            .svc-grid { grid-template-columns: 1fr; }
        }

        .fc {
            position: absolute;
            z-index: 3;
            background: rgba(250,247,242,.10);
            border: 1.5px solid rgba(255,255,255,.25);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border-radius: 18px;
            padding: 16px 20px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.4), inset 1px 1px 0 rgba(255,255,255,.15);
            transition: all 0.3s ease;
        }

        .fc:hover {
            background: rgba(250,247,242,.14);
            border-color: rgba(255, 255, 255, 0.4);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5), inset 1px 1px 0 rgba(255,255,255,.2);
        }

        .fc-lbl {
            font-size: 10px;
            color: rgba(255,255,255,.45);
            letter-spacing: .08em;
            text-transform: uppercase;
            margin-bottom: 4px;
            animation: slideInDown 0.5s ease-out 0.4s both;
            font-weight: 600;
        }

        .fc-val {
            font-family: 'Cormorant Garamond', serif;
            font-size: 26px;
            font-weight: 700;
            color: #fff;
            line-height: 1;
            animation: slideInDown 0.5s ease-out 0.5s both;
            letter-spacing: .01em;
        }

        .fc-ch {
            font-size: 11px;
            color: rgba(160,210,140,.85);
            margin-top: 4px;
            font-weight: 600;
            animation: slideInDown 0.5s ease-out 0.6s both;
        }

        /* SERVICES */
        .services {
            padding: 96px 56px;
            background: var(--cream-dk);
        }

        .sec-hd {
            margin-bottom: 60px;
        }

        .eyebrow {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 16px;
        }

        .ey-line {
            width: 28px;
            height: 1px;
            background: var(--olive-mid);
        }

        .tag {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--olive-mid);
        }

        .sec-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 48px;
            font-weight: 300;
            color: var(--olive);
            line-height: 1.1;
            max-width: 520px;
        }

        .sec-title em {
            font-style: italic;
        }

        .svc-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .svc-card {
            background: var(--cream);
            border-radius: 20px;
            padding: 34px 30px;
            border: 1px solid transparent;
            transition: all .3s;
            cursor: default;
        }

        .svc-card:hover {
            border-color: var(--cream-deep);
            box-shadow: 0 4px 16px rgba(61,74,32,.08);
            transform: translateY(-3px);
        }

        .svc-num {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .14em;
            color: var(--stone);
            margin-bottom: 18px;
            display: block;
        }

        .svc-ico {
            width: 46px;
            height: 46px;
            border: 1.5px solid var(--cream-deep);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px;
        }

        .svc-name {
            font-size: 15px;
            font-weight: 600;
            color: var(--olive);
            margin-bottom: 9px;
        }

        .svc-desc {
            font-size: 13px;
            color: var(--muted);
            line-height: 1.65;
            font-weight: 300;
        }

        /* HOW IT WORKS */
        .how-sec {
            padding: 88px 56px;
            background: var(--cream);
        }

        .steps-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 0;
            margin-top: 52px;
            position: relative;
        }

        .steps-grid::before {
            content: '';
            position: absolute;
            top: 30px;
            left: 12%;
            right: 12%;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--olive-pale), transparent);
            z-index: 0;
        }

        .step {
            text-align: center;
            position: relative;
            z-index: 1;
            padding: 0 16px;
        }

        .step-num {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            border: 1.5px solid var(--olive-pale);
            background: var(--cream);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px;
            font-family: 'Cormorant Garamond', serif;
            font-size: 22px;
            font-weight: 600;
            color: var(--olive);
        }

        .step-name {
            font-size: 14px;
            font-weight: 600;
            color: var(--olive);
            margin-bottom: 8px;
        }

        .step-desc {
            font-size: 12.5px;
            color: var(--muted);
            line-height: 1.6;
            font-weight: 300;
        }

        /* Testimonials removed */

        /* FOOTER */
        .land-foot {
            background: #2A3416;
            padding: 48px 56px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            animation: slideInUp 0.8s ease-out both;
        }

        .foot-logo {
            font-family: 'Cormorant Garamond', serif;
            font-size: 24px;
            font-weight: 400;
            color: rgba(255,255,255,.85);
            animation: slideInLeft 0.8s ease-out 0.1s both;
        }

        .foot-links {
            display: flex;
            gap: 24px;
            animation: slideInDown 0.8s ease-out 0.2s both;
        }

        .foot-links a {
            font-size: 12px;
            color: rgba(255,255,255,.35);
            transition: all 0.3s ease;
            position: relative;
        }

        .foot-links a::before {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 1px;
            background: rgba(255,255,255,.7);
            transition: width 0.3s ease;
        }

        .foot-links a:hover {
            color: rgba(255,255,255,.7);
        }

        .foot-links a:hover::before {
            width: 100%;
        }

        .foot-copy {
            font-size: 11.5px;
            color: rgba(255,255,255,.25);
            animation: slideInRight 0.8s ease-out 0.3s both;
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ────────────────────────────────────────
           ANIMATIONS & KEYFRAMES
           ──────────────────────────────────────── */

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

        @keyframes countUp {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }

        @keyframes drawLine {
            from {
                width: 0;
                opacity: 0;
            }
            to {
                width: 100%;
                opacity: 1;
            }
        }

        @keyframes rotateIn {
            from {
                opacity: 0;
                transform: rotate(-5deg);
            }
            to {
                opacity: 1;
                transform: rotate(0deg);
            }
        }

        @keyframes floatCard {
            0% {
                transform: translateY(0px) rotate(0deg);
                opacity: 0;
            }
            50% {
                transform: translateY(-20px) rotate(1deg);
            }
            100% {
                transform: translateY(-15px) rotate(0deg);
                opacity: 1;
            }
        }

        @keyframes floatSmooth {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-12px);
            }
        }

        @keyframes floatTopLeft {
            0% {
                transform: translate(-50px, 50px) scale(0.8);
                opacity: 0;
            }
            60% {
                transform: translate(0, -5px) scale(1);
                opacity: 1;
            }
            100% {
                transform: translate(0, -8px) scale(1);
                opacity: 1;
            }
        }

        @keyframes floatBottomRight {
            0% {
                transform: translate(50px, -50px) scale(0.8);
                opacity: 0;
            }
            60% {
                transform: translate(0, 5px) scale(1);
                opacity: 1;
            }
            100% {
                transform: translate(0, 8px) scale(1);
                opacity: 1;
            }
        }

        @keyframes glowPulse {
            0%, 100% {
                box-shadow: 0 0 0 0 rgba(255, 255, 255, 0);
            }
            50% {
                box-shadow: 0 0 30px 10px rgba(255, 255, 255, 0.1);
            }
        }

        @keyframes shimmer {
            0% {
                background-position: -1000px 0;
            }
            100% {
                background-position: 1000px 0;
            }
        }

        @keyframes glow {
            0%, 100% {
                text-shadow: 0 0 10px rgba(160, 210, 140, 0);
            }
            50% {
                text-shadow: 0 0 20px rgba(160, 210, 140, 0.5);
            }
        }

        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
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

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes fadeInScaleUp {
            from {
                opacity: 0;
                transform: scale(0.9);
                filter: blur(5px);
            }
            to {
                opacity: 1;
                transform: scale(1);
                filter: blur(0);
            }
        }

        @keyframes textFlow {
            from {
                opacity: 0;
                transform: translateY(20px);
                filter: blur(8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
                filter: blur(0);
            }
        }

        @keyframes wiggle {
            0%, 100% { transform: rotate(0deg); }
            25% { transform: rotate(-1deg); }
            75% { transform: rotate(1deg); }
        }

        @keyframes cardBounce {
            0% {
                transform: translateY(30px);
                opacity: 0;
            }
            60% {
                transform: translateY(-5px);
                opacity: 1;
            }
            100% {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* Hero Section Animations */
        .hero-title {
            animation: blurInUp 1s ease-out 0.2s both;
            letter-spacing: -.01em;
        }

        .hero-body {
            animation: blurInUp 1s ease-out 0.4s both;
            line-height: 1.85;
        }

        .hero-ctas {
            animation: blurInUp 1s ease-out 0.6s both;
        }

        .btn-fill, .btn-ghost {
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
            overflow: hidden;
        }

        .btn-fill::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: rgba(255,255,255,.1);
            transition: left 0.3s ease;
            z-index: -1;
        }

        .btn-fill:hover::before {
            left: 100%;
        }

        .btn-fill:hover, .btn-ghost:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(61,74,32,.2);
        }

        .btn-fill:active, .btn-ghost:active {
            transform: scale(0.97);
        }

        .hero-stats {
            animation: blurInUp 1s ease-out 0.8s both;
        }

        .stat-b {
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            cursor: pointer;
            position: relative;
        }

        .stat-b::before {
            content: '';
            position: absolute;
            inset: -8px;
            background: radial-gradient(circle, rgba(61,74,32,.05) 0%, transparent 70%);
            border-radius: 12px;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .stat-b:hover::before {
            opacity: 1;
        }

        .stat-b:hover {
            transform: translateY(-8px) scale(1.04);
        }

        .stat-n {
            transition: all 0.3s ease;
            background: linear-gradient(135deg, var(--olive), var(--olive-mid));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stat-b:hover .stat-n {
            -webkit-text-fill-color: var(--olive);
            transform: scale(1.08);
        }

        .h-card {
            animation: cardBounce 1.4s cubic-bezier(0.34, 1.56, 0.64, 1) forwards, floatSmooth 4s ease-in-out 1.4s infinite;
        }

        .h-card:hover {
            animation-play-state: paused;
        }

        .fc {
            position: absolute;
            z-index: 3;
            background: rgba(250,247,242,.10);
            border: 1.5px solid rgba(255,255,255,.25);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border-radius: 18px;
            padding: 16px 20px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.4), inset 1px 1px 0 rgba(255,255,255,.15);
            transition: all 0.3s ease;
            animation-duration: 1s, 4.5s;
            animation-timing-function: cubic-bezier(0.34, 1.56, 0.64, 1), ease-in-out;
            animation-fill-mode: forwards, infinite;
            animation-delay: 0s, 1s;
        }

        .fc:hover {
            background: rgba(250,247,242,.14);
            border-color: rgba(255, 255, 255, 0.4);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5), inset 1px 1px 0 rgba(255,255,255,.2);
        }

        .fc:first-of-type {
            animation-name: floatTopLeft, floatSmooth;
            animation-delay: 0.3s, 1.3s;
        }

        .fc:last-of-type {
            animation-name: floatBottomRight, floatSmooth;
            animation-delay: 0.6s, 1.6s;
        }

        /* Services Section Animations */
        .svc-card {
            opacity: 0;
            animation: cardBounce 0.8s ease-out both;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
            overflow: hidden;
        }

        .svc-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(61,74,32,.05) 0%, transparent 50%);
            opacity: 0;
            transition: opacity 0.3s ease;
            pointer-events: none;
        }

        .svc-card:hover::before {
            opacity: 1;
        }

        .svc-card:nth-child(1) { animation-delay: 0.15s; }
        .svc-card:nth-child(2) { animation-delay: 0.25s; }
        .svc-card:nth-child(3) { animation-delay: 0.35s; }
        .svc-card:nth-child(4) { animation-delay: 0.2s; }
        .svc-card:nth-child(5) { animation-delay: 0.3s; }
        .svc-card:nth-child(6) { animation-delay: 0.4s; }

        .svc-card:hover {
            transform: translateY(-14px) scale(1.03);
            box-shadow: 0 20px 60px rgba(61,74,32,.18);
            border-color: var(--olive-pale);
        }

        .svc-ico {
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            animation: fadeInScaleUp 0.6s ease-out 0.4s both;
            animation-delay: calc(0.1s * var(--card-index, 1) + 0.4s);
        }

        .svc-card:hover .svc-ico {
            transform: rotate(12deg) scale(1.15);
            background: linear-gradient(135deg, var(--olive-pale), var(--olive-soft));
            border-color: var(--olive);
        }

        .svc-name {
            animation: textFlow 0.8s ease-out 0.5s both;
        }

        .svc-desc {
            animation: textFlow 0.8s ease-out 0.6s both;
        }

        .svc-num {
            animation: textFlow 0.8s ease-out 0.3s both;
        }

        /* How It Works Animations */
        .step {
            opacity: 0;
            transition: all 0.4s ease;
        }

        .step-num {
            animation: fadeInScaleUp 0.7s cubic-bezier(0.34, 1.56, 0.64, 1) both;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .step-num::before {
            content: '';
            position: absolute;
            inset: -8px;
            border: 2px solid transparent;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--olive-pale), transparent) border-box;
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .step:hover .step-num::before {
            opacity: 1;
        }

        .step:nth-child(1) .step-num { animation-delay: 0.25s; }
        .step:nth-child(2) .step-num { animation-delay: 0.45s; }
        .step:nth-child(3) .step-num { animation-delay: 0.65s; }
        .step:nth-child(4) .step-num { animation-delay: 0.85s; }

        .step-name {
            animation: blurInUp 0.7s ease-out both;
        }

        .step:nth-child(1) .step-name { animation-delay: 0.35s; }
        .step:nth-child(2) .step-name { animation-delay: 0.55s; }
        .step:nth-child(3) .step-name { animation-delay: 0.75s; }
        .step:nth-child(4) .step-name { animation-delay: 0.95s; }

        .step-desc {
            animation: blurInUp 0.7s ease-out both;
        }

        .step:nth-child(1) .step-desc { animation-delay: 0.45s; }
        .step:nth-child(2) .step-desc { animation-delay: 0.65s; }
        .step:nth-child(3) .step-desc { animation-delay: 0.85s; }
        .step:nth-child(4) .step-desc { animation-delay: 1.05s; }

        .step:hover .step-num {
            transform: scale(1.2);
            color: var(--white);
            background: var(--olive);
        }

        .steps-grid::before {
            animation: drawLine 1.2s ease-out 0.4s both;
        }

        /* Testimonials animations removed */

        .nav-links a {
            position: relative;
            transition: color 0.3s ease;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--olive);
            transition: width 0.3s ease;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        /* Sticky nav fade-in */
        .land-nav {
            transition: all 0.3s ease;
            animation: slideInDown 0.6s ease-out both;
        }

        .land-logo {
            animation: slideInRight 0.8s ease-out 0.1s both;
        }

        .nav-links {
            animation: slideInDown 0.8s ease-out 0.2s both;
        }

        .land-nav > div:last-child {
            animation: slideInDown 0.8s ease-out 0.3s both;
        }

        /* Eye Brow Animation */
        .eyebrow {
            animation: fadeInUp 0.8s ease-out 0.1s both;
        }

        .sec-title {
            animation: blurInUp 1s ease-out 0.3s both;
        }

        /* State Classes for Intersection Observer */
        .fade-in-up-visible {
            animation: fadeInUp 0.8s ease-out forwards !important;
        }

        .fade-in-visible {
            opacity: 1 !important;
        }

        .blur-fade-in {
            animation: blurInUp 0.8s ease-out forwards !important;
        }

        @media (max-width: 768px) {
            .hero { grid-template-columns: 1fr; }
            .hero-l { padding: 48px 32px; }
            .hero-r { min-height: 400px; }
            .hero-title { font-size: 48px; }
            .svc-grid { grid-template-columns: 1fr; }
            .steps-grid { grid-template-columns: repeat(2, 1fr); }
            /* testi-grid removed */
            .hero-stats { flex-direction: column; gap: 20px; border: none; padding-top: 0; }
            .stat-b { padding-right: 0; margin-right: 0; border-right: none; }
        }
    </style>
</head>
<body class="antialiased">
    <div class="land">
        <!-- NAVIGATION -->
        <nav class="land-nav">
            <div class="land-logo">
                <div class="land-logo-box">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M10 16 C10 11 6 8 6 8 C9 8 12 10 10 16Z" fill="var(--olive)"/>
                        <path d="M10 16 C10 11 14 8 14 8 C11 8 8 10 10 16Z" fill="var(--olive-mid)"/>
                        <line x1="10" y1="16" x2="10" y2="6" stroke="var(--olive)" stroke-width="1" stroke-linecap="round" opacity=".5"/>
                    </svg>
                </div>
                nuka
            </div>
            <ul class="nav-links">
                <li><a href="#beranda">Beranda</a></li>
                <li><a href="#layanan">Layanan</a></li>
                <li><a href="#cara-kerja">Cara Kerja</a></li>
                <li><a href="#kontak">Kontak</a></li>
            </ul>
            <div style="display:flex;gap:12px;align-items:center;">
                <a class="btn-ghost" href="{{ route('login') }}">Masuk</a>
                <a class="btn-fill" href="{{ route('register') }}">Daftar Sekarang</a>
            </div>
        </nav>

        <!-- HERO SECTION -->
        <section class="hero" id="beranda">
            <div class="hero-l">
                <div class="eyebrow">
                    <div class="ey-line"></div>
                    <span class="tag">Cafe Herbalife Jambi</span>
                </div>
                <h1 class="hero-title">
                    Perjalanan<br>
                    <em>Sehat</em> Anda<br>
                    <strong>Dimulai Disini</strong>
                </h1>
                <p class="hero-body">Platform monitoring kesehatan berbasis data — dirancang untuk membantu Anda mencapai tubuh ideal, dipandu Coach berpengalaman setiap langkahnya.</p>
                <div class="hero-ctas">
                    <a class="btn-fill" href="{{ route('register') }}">Mulai Perjalanan</a>
                    <a class="btn-ghost" href="#layanan">Pelajari Lebih</a>
                </div>
                <div class="hero-stats">
                    <div class="stat-b">
                        <div class="stat-n">500+</div>
                        <div class="stat-l">Member Aktif</div>
                    </div>
                    <div class="stat-b">
                        <div class="stat-n">98%</div>
                        <div class="stat-l">Kepuasan Member</div>
                    </div>
                    <div class="stat-b">
                        <div class="stat-n">5+</div>
                        <div class="stat-l">Tahun Pengalaman</div>
                    </div>
                </div>
            </div>
            <!-- hero right column removed (floating cards) -->
        </section>

        <!-- SERVICES SECTION -->
        <section class="services" id="layanan">
            <div class="sec-hd">
                <div class="eyebrow">
                    <div class="ey-line"></div>
                    <span class="tag">Layanan Unggulan</span>
                </div>
                <h2 class="sec-title">Semua yang Anda Butuhkan<br>dalam <em>Satu Platform</em></h2>
            </div>
            <div class="svc-grid">
                <div class="svc-card">
                    <span class="svc-num">01</span>
                    <div class="svc-ico">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M4 14h4v-6H4zM8 10h4v4H8zM12 7h4v7h-4z" stroke="var(--olive)" stroke-width="1.3" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div class="svc-name">Monitoring Berat Badan</div>
                    <div class="svc-desc">Pantau perkembangan setiap minggu dengan grafik tren yang mudah dipahami dan dianalisis.</div>
                </div>
                <div class="svc-card">
                    <span class="svc-num">02</span>
                    <div class="svc-ico">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <circle cx="10" cy="10" r="7" stroke="var(--olive)" stroke-width="1.3"/>
                            <path d="M10 6v4l2.5 2" stroke="var(--olive-mid)" stroke-width="1.3" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div class="svc-name">Analisis Komposisi Tubuh</div>
                    <div class="svc-desc">Data lengkap lemak, otot, tulang, visceral, kadar air, dan usia metabolisme.</div>
                </div>
                <div class="svc-card">
                    <span class="svc-num">03</span>
                    <div class="svc-ico">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <rect x="3" y="3" width="14" height="14" rx="3" stroke="var(--olive)" stroke-width="1.3"/>
                            <path d="M7 10l2 2 4-4" stroke="var(--olive-mid)" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div class="svc-name">Kalkulasi BMI & BMR</div>
                    <div class="svc-desc">Kalkulasi otomatis BMI dan Basal Metabolic Rate dengan rumus Mifflin-St Jeor yang akurat.</div>
                </div>
                <div class="svc-card">
                    <span class="svc-num">04</span>
                    <div class="svc-ico">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M3 14 L6 9 L9 11 L12 6 L15 8 L18 4" stroke="var(--olive)" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div class="svc-name">Visualisasi Tren Kesehatan</div>
                    <div class="svc-desc">Grafik interaktif perkembangan kesehatan dari awal bergabung hingga saat ini.</div>
                </div>
                <div class="svc-card">
                    <span class="svc-num">05</span>
                    <div class="svc-ico">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <circle cx="8" cy="6" r="3" stroke="var(--olive)" stroke-width="1.3"/>
                            <path d="M3 16 c0-3 2.5-4.5 5-4.5s5 1.5 5 4.5" stroke="var(--olive)" stroke-width="1.3" stroke-linecap="round"/>
                            <path d="M14 9 l2 2 3-3" stroke="var(--olive-mid)" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div class="svc-name">Bimbingan Coach Profesional</div>
                    <div class="svc-desc">Coach memantau, menginput data, dan memberikan arahan di setiap sesi timbang rutin.</div>
                </div>
                <div class="svc-card">
                    <span class="svc-num">06</span>
                    <div class="svc-ico">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M6 2H13L17 6V18a1 1 0 01-1 1H5a1 1 0 01-1-1V3a1 1 0 011-1Z" stroke="var(--olive)" stroke-width="1.3" stroke-linejoin="round"/>
                            <path d="M13 2v5h4" stroke="var(--olive)" stroke-width="1.2" stroke-linejoin="round"/>
                            <path d="M8 11h5M8 14h3" stroke="var(--olive-mid)" stroke-width="1.2" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div class="svc-name">Rapor Kesehatan PDF</div>
                    <div class="svc-desc">Ekspor rapor mingguan lengkap dengan seluruh riwayat dan grafik progres untuk dibawa pulang.</div>
                </div>
            </div>
        </section>

        <!-- HOW IT WORKS SECTION -->
        <section class="how-sec" id="cara-kerja">
            <div class="sec-hd" style="margin-bottom:0;">
                <div class="eyebrow">
                    <div class="ey-line"></div>
                    <span class="tag">Cara Kerja</span>
                </div>
                <h2 class="sec-title">Mulai dalam <em>4 Langkah</em> Mudah</h2>
            </div>
            <div class="steps-grid">
                <div class="step">
                    <div class="step-num">01</div>
                    <div class="step-name">Daftar Member</div>
                    <div class="step-desc">Isi data diri dan informasi kesehatan dasar Anda saat bergabung.</div>
                </div>
                <div class="step">
                    <div class="step-num">02</div>
                    <div class="step-name">Sesi Timbang</div>
                    <div class="step-desc">Datang ke Cafe Nuka untuk sesi timbang rutin bersama Coach.</div>
                </div>
                <div class="step">
                    <div class="step-num">03</div>
                    <div class="step-name">Pantau Progres</div>
                    <div class="step-desc">Lihat grafik perkembangan kesehatan Anda di dashboard kapan saja.</div>
                </div>
                <div class="step">
                    <div class="step-num">04</div>
                    <div class="step-name">Unduh Rapor</div>
                    <div class="step-desc">Ekspor rapor kesehatan mingguan dalam format PDF yang rapi.</div>
                </div>
            </div>
        </section>

        <!-- testimonials removed -->

    </div>

    <script>
        // ════════════════════════════════════════════════════════
        // PAGE LOAD ANIMATION - Fade in the entire page smoothly
        // ════════════════════════════════════════════════════════
        window.addEventListener('load', () => {
            document.body.style.opacity = '1';
        });

        // ════════════════════════════════════════════════════════
        // SMOOTH SCROLL BEHAVIOR
        // ════════════════════════════════════════════════════════
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // ════════════════════════════════════════════════════════
        // PARALLAX EFFECT ON SCROLL - Enhanced version
        // ════════════════════════════════════════════════════════
        let ticking = false;

        window.addEventListener('scroll', () => {
            if (!ticking) {
                window.requestAnimationFrame(() => {
                    const scrollY = window.scrollY;
                    const heroR = document.querySelector('.hero-r');
                    const heroL = document.querySelector('.hero-l');

                    // Hero right section moves slower (parallax effect)
                    if (heroR && scrollY < window.innerHeight * 1.5) {
                        heroR.style.transform = `translateY(${scrollY * 0.3}px)`;
                    }

                    // Hero left section slight parallax
                    if (heroL && scrollY < window.innerHeight * 1.5) {
                        heroL.style.transform = `translateY(${scrollY * 0.15}px)`;
                    }

                    // Floating cards parallax
                    const floatingCards = document.querySelectorAll('.fc');
                    floatingCards.forEach((card, i) => {
                        if (scrollY < window.innerHeight * 1.5) {
                            const speed = 0.2 + (i * 0.05);
                            card.style.transform = `translateY(${scrollY * speed}px)`;
                        }
                    });

                    // Services section parallax
                    const servicesSection = document.querySelector('.services');
                    if (servicesSection) {
                        const sectionTop = servicesSection.offsetTop;
                        const distance = sectionTop - window.scrollY;
                        
                        if (distance < window.innerHeight && distance > -servicesSection.offsetHeight) {
                            servicesSection.style.opacity = Math.max(0.8, 1 - Math.abs(distance) / (window.innerHeight * 2));
                        }
                    }

                    ticking = false;
                });
                ticking = true;
            }
        });

        // ════════════════════════════════════════════════════════
        // INTERSECTION OBSERVER FOR SCROLL ANIMATIONS
        // ════════════════════════════════════════════════════════
        const observerOptions = {
            threshold: [0.1, 0.5],
            rootMargin: '0px 0px -100px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const element = entry.target;

                    // Service cards with enhanced stagger
                    if (element.classList.contains('svc-card')) {
                        element.style.opacity = '1';
                        element.classList.add('fade-in-up-visible');
                    }

                    // Step elements
                    if (element.classList.contains('step')) {
                        element.style.opacity = '1';
                        element.classList.add('fade-in-up-visible');
                    }

                    // Testimonial cards (removed)

                    // Stats counter animation
                    if (element.classList.contains('stat-n')) {
                        animateCounter(element);
                    }

                    // Stop observing once animated
                    observer.unobserve(element);
                }
            });
        }, observerOptions);

        // Observe all animated elements
        document.querySelectorAll('.svc-card, .step, .stat-n').forEach(el => {
            observer.observe(el);
        });

        // ════════════════════════════════════════════════════════
        // NUMBER COUNTER ANIMATION - Smooth counting effect
        // ════════════════════════════════════════════════════════
        function animateCounter(element) {
            const finalValue = element.textContent.trim();
            const numericValue = parseInt(finalValue);
            
            if (!isNaN(numericValue) && numericValue > 0) {
                let currentValue = 0;
                const increment = numericValue / 40;
                const duration = 2000;
                const steps = 40;
                const stepDuration = duration / steps;
                let currentStep = 0;

                const counter = setInterval(() => {
                    currentStep++;
                    currentValue += increment;

                    if (currentStep >= steps) {
                        element.textContent = finalValue;
                        clearInterval(counter);
                    } else {
                        element.textContent = Math.floor(currentValue) + (finalValue.includes('+') ? '+' : (finalValue.includes('%') ? '%' : ''));
                    }
                }, stepDuration);
            }
        }

        // ════════════════════════════════════════════════════════
        // SCROLL REVEAL FOR SECTIONS - Enhanced reveal animations
        // ════════════════════════════════════════════════════════
        const revealOptions = {
            threshold: [0, 0.15, 0.5],
            rootMargin: '0px 0px -50px 0px'
        };

        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const section = entry.target;
                    
                    // Animate section eyebrows
                    const eyebrows = section.querySelectorAll('.eyebrow');
                    eyebrows.forEach((el, i) => {
                        el.style.animation = `blurInUp 0.8s ease-out ${i * 0.15}s both`;
                    });
                    
                    // Animate section titles with blur effect
                    const titles = section.querySelectorAll('.sec-title');
                    titles.forEach((el, i) => {
                        el.style.animation = `blurInUp 1s ease-out ${i * 0.2 + 0.3}s both`;
                    });

                    // Apply opacity fade for content
                    section.style.opacity = '1';

                    revealObserver.unobserve(section);
                }
            });
        }, revealOptions);

        // Observe section containers
        document.querySelectorAll('.services, .how-sec').forEach(section => {
            section.style.opacity = '0';
            revealObserver.observe(section);
        });

        // ════════════════════════════════════════════════════════
        // INITIAL HERO SECTION ANIMATIONS
        // ════════════════════════════════════════════════════════
        window.addEventListener('load', () => {
            const hero = document.querySelector('.hero');
            if (hero) {
                hero.style.opacity = '1';
            }
        });

        // ════════════════════════════════════════════════════════
        // PREVENT MULTIPLE COUNTER ANIMATIONS
        // ════════════════════════════════════════════════════════
        let hasAnimatedStats = false;

        const statsObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !hasAnimatedStats) {
                    hasAnimatedStats = true;
                    const stats = document.querySelectorAll('.stat-n');
                    stats.forEach((stat, i) => {
                        setTimeout(() => {
                            animateCounter(stat);
                        }, i * 100);
                    });
                    statsObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        const statsSection = document.querySelector('.hero-stats');
        if (statsSection) {
            statsObserver.observe(statsSection);
        }

        // hero profile card removed: mouse-tracking for .h-card omitted

        // ════════════════════════════════════════════════════════
        // RESPONSIVE PARALLAX ADJUSTMENT
        // ════════════════════════════════════════════════════════
        function adjustForMobile() {
            const isMobile = window.innerWidth < 768;
            const heroR = document.querySelector('.hero-r');
            const floatingCards = document.querySelectorAll('.fc');

            if (isMobile) {
                if (heroR) heroR.style.transform = 'none';
                floatingCards.forEach(card => {
                    card.style.transform = 'none';
                });
            }
        }

        window.addEventListener('resize', adjustForMobile);
        adjustForMobile();

        // ════════════════════════════════════════════════════════
        // ADD ANIMATION WHEN ELEMENTS BECOME VISIBLE
        // ════════════════════════════════════════════════════════
        const visibilityObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.visibility = 'visible';
                }
            });
        });

        document.querySelectorAll('.svc-card, .step-num').forEach(el => {
            el.style.visibility = 'hidden';
            visibilityObserver.observe(el);
        });
    </script>
</body>
</html>