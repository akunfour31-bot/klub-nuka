{{-- Animation Showcase & Testing Page --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Animations Demo — Klub Nuka</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-cream">
<div class="min-h-screen"
<div class="bg-gradient-to-b from-cream to-cream-pale min-h-screen py-16">
    <div class="max-w-6xl mx-auto px-6">
        <!-- Header -->
        <div class="text-center mb-16 animate-fade-in">
            <h1 class="font-display text-5xl font-normal text-olive mb-4">
                ✨ Animation <em class="italic font-light">Showcase</em>
            </h1>
            <p class="text-lg text-stone font-light">
                Explore all smooth transitions and animations available in Klub Nuka
            </p>
        </div>

        <!-- Section 1: Fade Animations -->
        <div class="mb-16 animate-fade-in-up">
            <h2 class="font-display text-3xl font-normal text-olive mb-8">
                Fade Animations
            </h2>
            <div class="grid grid-cols-3 gap-6">
                <!-- Fade In -->
                <div class="bg-white border border-cream-deep rounded-xl p-8 animate-fade-in">
                    <div class="w-12 h-12 bg-olive/10 rounded-lg mb-4"></div>
                    <h3 class="font-semibold text-olive mb-2">Fade In</h3>
                    <p class="text-sm text-stone font-light">
                        Smooth opacity transition · 0.3s
                    </p>
                    <code class="text-xs bg-cream-dark p-2 rounded mt-4 block">
                        .animate-fade-in
                    </code>
                </div>

                <!-- Fade In Up -->
                <div class="bg-white border border-cream-deep rounded-xl p-8 animate-fade-in-up">
                    <div class="w-12 h-12 bg-olive/10 rounded-lg mb-4 transform translate-y-2"></div>
                    <h3 class="font-semibold text-olive mb-2">Fade In Up</h3>
                    <p class="text-sm text-stone font-light">
                        Slide up + fade · 0.4s (elegant entrance)
                    </p>
                    <code class="text-xs bg-cream-dark p-2 rounded mt-4 block">
                        .animate-fade-in-up
                    </code>
                </div>

                <!-- Fade In Scale -->
                <div class="bg-white border border-cream-deep rounded-xl p-8 animate-fade-in-scale">
                    <div class="w-12 h-12 bg-olive/10 rounded-lg mb-4 scale-95"></div>
                    <h3 class="font-semibold text-olive mb-2">Fade In Scale</h3>
                    <p class="text-sm text-stone font-light">
                        Scale + fade · 0.3s (growth effect)
                    </p>
                    <code class="text-xs bg-cream-dark p-2 rounded mt-4 block">
                        .animate-fade-in-scale
                    </code>
                </div>
            </div>
        </div>

        <!-- Section 2: Stagger Animation -->
        <div class="mb-16 animate-fade-in-up">
            <h2 class="font-display text-3xl font-normal text-olive mb-8">
                Staggered Items
            </h2>
            <p class="text-stone font-light mb-6">
                Perfect for sequential item reveal. Each child has 50ms delay:
            </p>
            <div class="space-y-4 animate-stagger">
                <div class="bg-olive/10 border-l-4 border-olive p-4 rounded-r-lg">
                    <p class="font-semibold text-olive">Item 1</p>
                    <p class="text-sm text-stone">Delay: 0ms</p>
                </div>
                <div class="bg-olive/10 border-l-4 border-olive p-4 rounded-r-lg">
                    <p class="font-semibold text-olive">Item 2</p>
                    <p class="text-sm text-stone">Delay: 50ms</p>
                </div>
                <div class="bg-olive/10 border-l-4 border-olive p-4 rounded-r-lg">
                    <p class="font-semibold text-olive">Item 3</p>
                    <p class="text-sm text-stone">Delay: 100ms</p>
                </div>
                <div class="bg-olive/10 border-l-4 border-olive p-4 rounded-r-lg">
                    <p class="font-semibold text-olive">Item 4</p>
                    <p class="text-sm text-stone">Delay: 150ms</p>
                </div>
                <div class="bg-olive/10 border-l-4 border-olive p-4 rounded-r-lg">
                    <p class="font-semibold text-olive">Item 5</p>
                    <p class="text-sm text-stone">Delay: 200ms</p>
                </div>
            </div>
            <code class="text-xs bg-cream-dark p-3 rounded mt-6 block overflow-auto">
                &lt;div class="animate-stagger"&gt;
                &nbsp;&nbsp;&lt;div&gt;Item 1&lt;/div&gt; &lt;!-- delay: 0ms --&gt;
                &nbsp;&nbsp;&lt;div&gt;Item 2&lt;/div&gt; &lt;!-- delay: 50ms --&gt;
                &lt;/div&gt;
            </code>
        </div>

        <!-- Section 3: Hover Effects -->
        <div class="mb-16 animate-fade-in-up">
            <h2 class="font-display text-3xl font-normal text-olive mb-8">
                Hover Effects
            </h2>
            <div class="grid grid-cols-2 gap-6">
                <!-- Hover Lift -->
                <div class="bg-white border border-cream-deep rounded-xl p-8 hover-lift cursor-pointer">
                    <div class="w-16 h-16 bg-olive/10 rounded-lg mb-4"></div>
                    <h3 class="font-semibold text-olive mb-2">Hover Lift</h3>
                    <p class="text-sm text-stone font-light">
                        Hover to see card lift up with shadow
                    </p>
                    <p class="text-xs text-olive font-semibold mt-4">
                        Transform: translateY(-4px)
                    </p>
                </div>

                <!-- Scale Hover -->
                <div class="bg-white border border-cream-deep rounded-xl p-8 scale-hover cursor-pointer">
                    <div class="w-16 h-16 bg-olive/10 rounded-lg mb-4"></div>
                    <h3 class="font-semibold text-olive mb-2">Scale Hover</h3>
                    <p class="text-sm text-stone font-light">
                        Hover to see subtle scale effect
                    </p>
                    <p class="text-xs text-olive font-semibold mt-4">
                        Transform: scale(1.05)
                    </p>
                </div>
            </div>
        </div>

        <!-- Section 4: Transition Classes -->
        <div class="mb-16 animate-fade-in-up">
            <h2 class="font-display text-3xl font-normal text-olive mb-8">
                Smooth Transitions
            </h2>
            <div class="grid grid-cols-2 gap-6">
                <div class="bg-white border border-cream-deep rounded-xl p-8 transition-smooth hover:bg-olive/5 hover:border-olive cursor-pointer">
                    <h3 class="font-semibold text-olive mb-2">Transition Smooth</h3>
                    <p class="text-sm text-stone font-light">
                        All properties · 0.3s cubic-bezier · Hover to see effect
                    </p>
                    <code class="text-xs bg-cream-dark p-2 rounded mt-4 block">
                        .transition-smooth
                    </code>
                </div>

                <div class="bg-white border border-cream-deep rounded-xl p-8 transition-colors-smooth hover:bg-olive hover:text-white hover:border-olive cursor-pointer">
                    <h3 class="font-semibold text-olive mb-2">Transition Colors Smooth</h3>
                    <p class="text-sm text-stone font-light">
                        Only colors · 0.3s cubic-bezier · Hover to see effect
                    </p>
                    <code class="text-xs bg-cream-dark p-2 rounded mt-4 block">
                        .transition-colors-smooth
                    </code>
                </div>
            </div>
        </div>

        <!-- Section 5: Interactive Elements -->
        <div class="mb-16 animate-fade-in-up">
            <h2 class="font-display text-3xl font-normal text-olive mb-8">
                Interactive Elements
            </h2>
            <div class="space-y-4">
                <!-- Button with Scale Active -->
                <div class="flex gap-4">
                    <button class="px-6 py-3 bg-olive text-white rounded-lg font-semibold scale-active hover:bg-olive-mid transition-smooth">
                        Click Me (Scale Active)
                    </button>
                    <p class="text-stone font-light self-center text-sm">
                        Press to see scale(0.98) effect on click
                    </p>
                </div>

                <!-- Pulse Animation -->
                <div class="flex gap-4 items-center">
                    <div class="w-8 h-8 bg-red-600 rounded-full animate-pulse-subtle"></div>
                    <p class="text-stone font-light text-sm">
                        Subtle pulse animation (2s, infinite)
                    </p>
                </div>

                <!-- Badge Bounce -->
                <div class="flex gap-4 items-center">
                    <div class="inline-block px-4 py-2 bg-red-600 text-white rounded-full font-semibold animate-badge-bounce">
                        1
                    </div>
                    <p class="text-stone font-light text-sm">
                        Badge bounce animation (notification effect)
                    </p>
                </div>
            </div>
        </div>

        <!-- Section 6: Usage Guide -->
        <div class="mb-16 animate-fade-in-up bg-olive/5 border border-olive/20 rounded-xl p-8">
            <h2 class="font-display text-2xl font-normal text-olive mb-6">
                📖 Usage Guide
            </h2>
            <div class="space-y-4 text-stone font-light">
                <div>
                    <h3 class="font-semibold text-olive mb-2">In Blade Templates:</h3>
                    <code class="bg-cream-dark p-3 rounded block text-xs">
                        &lt;div class="animate-fade-in"&gt;Content&lt;/div&gt;
                        <br/>&lt;div class="animate-stagger"&gt;
                        <br/>&nbsp;&nbsp;&lt;div&gt;Item 1&lt;/div&gt;
                        <br/>&nbsp;&nbsp;&lt;div&gt;Item 2&lt;/div&gt;
                        <br/>&lt;/div&gt;
                    </code>
                </div>
                <div>
                    <h3 class="font-semibold text-olive mb-2">Combining Animations:</h3>
                    <code class="bg-cream-dark p-3 rounded block text-xs">
                        &lt;div class="animate-fade-in-up hover-lift scale-active"&gt;
                        <br/>&nbsp;&nbsp;Interactive Card
                        <br/>&lt;/div&gt;
                    </code>
                </div>
                <div>
                    <h3 class="font-semibold text-olive mb-2">Available Animation Classes:</h3>
                    <div class="grid grid-cols-2 gap-2 mt-2">
                        <div class="text-xs bg-white p-2 rounded border border-cream-deep">
                            • animate-fade-in
                        </div>
                        <div class="text-xs bg-white p-2 rounded border border-cream-deep">
                            • animate-fade-in-up
                        </div>
                        <div class="text-xs bg-white p-2 rounded border border-cream-deep">
                            • animate-fade-in-scale
                        </div>
                        <div class="text-xs bg-white p-2 rounded border border-cream-deep">
                            • animate-slide-in
                        </div>
                        <div class="text-xs bg-white p-2 rounded border border-cream-deep">
                            • animate-stagger
                        </div>
                        <div class="text-xs bg-white p-2 rounded border border-cream-deep">
                            • animate-pulse-subtle
                        </div>
                        <div class="text-xs bg-white p-2 rounded border border-cream-deep">
                            • hover-lift
                        </div>
                        <div class="text-xs bg-white p-2 rounded border border-cream-deep">
                            • scale-hover
                        </div>
                        <div class="text-xs bg-white p-2 rounded border border-cream-deep">
                            • transition-smooth
                        </div>
                        <div class="text-xs bg-white p-2 rounded border border-cream-deep">
                            • transition-colors-smooth
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 7: Animation Timing Reference -->
        <div class="animate-fade-in-up bg-cream border border-cream-deep rounded-xl p-8">
            <h2 class="font-display text-2xl font-normal text-olive mb-6">
                ⏱️ Animation Timing
            </h2>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-cream-dark">
                        <tr>
                            <th class="text-left p-3 font-semibold text-olive">Animation</th>
                            <th class="text-left p-3 font-semibold text-olive">Duration</th>
                            <th class="text-left p-3 font-semibold text-olive">Easing</th>
                            <th class="text-left p-3 font-semibold text-olive">Use Case</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-cream-deep">
                        <tr class="hover:bg-cream-pale/50 transition-smooth">
                            <td class="p-3 font-mono text-xs">fadeIn</td>
                            <td class="p-3">0.3s</td>
                            <td class="p-3">ease-in-out</td>
                            <td class="p-3">Smooth visibility change</td>
                        </tr>
                        <tr class="hover:bg-cream-pale/50 transition-smooth">
                            <td class="p-3 font-mono text-xs">fadeInUp</td>
                            <td class="p-3">0.4s</td>
                            <td class="p-3">ease-out</td>
                            <td class="p-3">Content entrance from below</td>
                        </tr>
                        <tr class="hover:bg-cream-pale/50 transition-smooth">
                            <td class="p-3 font-mono text-xs">fadeInScale</td>
                            <td class="p-3">0.3s</td>
                            <td class="p-3">ease-out</td>
                            <td class="p-3">Growth effect on cards</td>
                        </tr>
                        <tr class="hover:bg-cream-pale/50 transition-smooth">
                            <td class="p-3 font-mono text-xs">Stagger (per item)</td>
                            <td class="p-3">0.4s</td>
                            <td class="p-3">ease-out</td>
                            <td class="p-3">Sequential list reveal (50ms delay each)</td>
                        </tr>
                        <tr class="hover:bg-cream-pale/50 transition-smooth">
                            <td class="p-3 font-mono text-xs">hover-lift</td>
                            <td class="p-3">0.3s</td>
                            <td class="p-3">cubic-bezier</td>
                            <td class="p-3">Interactive card hover</td>
                        </tr>
                        <tr class="hover:bg-cream-pale/50 transition-smooth">
                            <td class="p-3 font-mono text-xs">pulse</td>
                            <td class="p-3">2s</td>
                            <td class="p-3">cubic-bezier</td>
                            <td class="p-3">Loading/notification states</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center mt-16 animate-fade-in-up">
            <p class="text-stone font-light">
                All animations built with pure CSS · No external libraries · Optimized for performance
            </p>
            <p class="text-xs text-stone/50 mt-2">
                Updated: {{ now()->format('d M Y, H:i') }}
            </p>
        </div>
    </div>
</div>

<style>
    /* Ensure all animations are visible */
    @media (prefers-reduced-motion: no-preference) {
        /* Animation visibility improvements */
    }
</style>
@endsection
