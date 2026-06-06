<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'PropTech') }} — Authentication</title>

    <!-- Premium Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- AOS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-luxury-black text-white font-sans antialiased min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 relative overflow-hidden">
    <!-- Gradient Orbs -->
    <div class="gradient-orb-1 fixed"></div>
    <div class="gradient-orb-2 fixed"></div>

    <!-- Mouse-follow gradient -->
    <div class="mouse-gradient fixed"></div>

    <!-- Brand -->
    <div class="mb-8 text-center relative z-10" data-aos="fade-down">
        <a href="/" class="inline-flex items-center gap-3 group">
            <div class="w-10 h-10 rounded-xl bg-accent-gradient flex items-center justify-center shadow-glow-accent group-hover:scale-105 transition-transform">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            </div>
            <div>
                <h1 class="text-xl font-bold text-white tracking-tight">PropTech</h1>
                <p class="text-[10px] font-medium text-white/30 uppercase tracking-widest">Real Estate SaaS</p>
            </div>
        </a>
    </div>

    <!-- Card -->
    <div class="w-full max-w-md px-6 py-8 relative z-10" data-aos="fade-up" data-aos-duration="600">
        <div class="glass-card p-8">
            {{ $slot }}
        </div>
    </div>

    <!-- Footer -->
    <p class="mt-6 text-center text-xs text-white/20 relative z-10">
        &copy; {{ date('Y') }} PropTech SaaS. All rights reserved.
    </p>

    <script>
        // Mouse-follow gradient
        document.addEventListener('mousemove', (e) => {
            const el = document.querySelector('.mouse-gradient');
            if (el) {
                el.style.setProperty('--mouse-x', e.clientX + 'px');
                el.style.setProperty('--mouse-y', e.clientY + 'px');
            }
        });
    </script>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init({ duration: 600, once: true });</script>

</body>
</html>
