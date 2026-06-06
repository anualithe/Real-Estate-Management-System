<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      x-data="{ darkMode: localStorage.getItem('darkMode') !== 'false', sidebarOpen: false }"
      x-init="$watch('darkMode', val => { localStorage.setItem('darkMode', val); document.documentElement.classList.toggle('dark', val); document.body.classList.toggle('light', !val); })"
      :class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'PropTech') }} — @yield('title', 'Dashboard')</title>

    <!-- Premium Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS (for pagination and component compatibility) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- AOS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js" defer></script>
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="dark:bg-luxury-black bg-gray-50 font-sans antialiased transition-colors duration-300" x-init="document.body.classList.toggle('light', !darkMode)">
    <!-- Mouse-follow gradient -->
    <div class="mouse-gradient" id="mouseGradient"></div>

    <!-- Mobile Overlay -->
    <div x-show="sidebarOpen" @@click="sidebarOpen = false" class="fixed inset-0 z-40 bg-black/70 backdrop-blur-sm lg:hidden" x-cloak></div>

    <div class="flex h-screen overflow-hidden relative z-10">
        <!-- Sidebar -->
        <aside class="fixed inset-y-0 left-0 z-50 w-64 lg:w-72 bg-luxury-dark/90 backdrop-blur-xl border-r border-white/5 transform transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:z-auto"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
            <!-- Brand -->
            <div class="flex items-center gap-3 px-6 h-16 border-b border-white/5">
                <div class="w-9 h-9 rounded-xl bg-accent-gradient flex items-center justify-center shadow-glow-accent">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                </div>
                <div>
                    <h1 class="text-lg font-bold text-white tracking-tight">PropTech</h1>
                    <p class="text-[10px] font-medium text-white/30 uppercase tracking-widest">Real Estate SaaS</p>
                </div>
            </div>

            <!-- Nav -->
            <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-6">
                <div>
                    <p class="px-3 text-[10px] font-semibold uppercase tracking-widest text-white/30 mb-2">Main</p>
                    <a href="{{ route('dashboard') }}" class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-accent/10 text-accent-light border border-accent/20' : 'text-white/50 hover:text-white hover:bg-white/5' }}">
                        <i class="bi bi-speedometer2 text-lg"></i> Dashboard
                    </a>
                </div>

                <div>
                    <p class="px-3 text-[10px] font-semibold uppercase tracking-widest text-white/30 mb-2">Management</p>
                    <div class="space-y-1">
                        <a href="{{ route('properties.index') }}" class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('properties.*') ? 'bg-accent/10 text-accent-light border border-accent/20' : 'text-white/50 hover:text-white hover:bg-white/5' }}">
                            <i class="bi bi-building text-lg"></i> Properties
                        </a>
                        <a href="{{ route('clients.index') }}" class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('clients.*') ? 'bg-accent/10 text-accent-light border border-accent/20' : 'text-white/50 hover:text-white hover:bg-white/5' }}">
                            <i class="bi bi-people text-lg"></i> Clients
                        </a>
                        <a href="{{ route('transactions.index') }}" class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('transactions.*') ? 'bg-accent/10 text-accent-light border border-accent/20' : 'text-white/50 hover:text-white hover:bg-white/5' }}">
                            <i class="bi bi-currency-exchange text-lg"></i> Transactions
                        </a>
                    </div>
                </div>

                <div>
                    <p class="px-3 text-[10px] font-semibold uppercase tracking-widest text-white/30 mb-2">Analytics</p>
                    <a href="{{ route('reports.index') }}" class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('reports.*') ? 'bg-accent/10 text-accent-light border border-accent/20' : 'text-white/50 hover:text-white hover:bg-white/5' }}">
                        <i class="bi bi-bar-chart-line text-lg"></i> Reports
                    </a>
                </div>

                @if(Auth::user()->role === 'admin')
                <div>
                    <p class="px-3 text-[10px] font-semibold uppercase tracking-widest text-white/30 mb-2">Administration</p>
                    <a href="{{ route('users.index') }}" class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('users.*') ? 'bg-accent/10 text-accent-light border border-accent/20' : 'text-white/50 hover:text-white hover:bg-white/5' }}">
                        <i class="bi bi-shield-check text-lg"></i> Users
                    </a>
                </div>
                @endif
            </nav>

            <!-- Sidebar Footer -->
            <div class="px-4 py-3 border-t border-white/5">
                <div class="flex items-center gap-2 px-3 py-2 text-xs text-white/30">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse-glow"></span>
                    <span>System Online</span>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Top Bar -->
            <header class="sticky top-0 z-30 flex-shrink-0 bg-luxury-dark/80 backdrop-blur-xl border-b border-white/5">
                <div class="flex items-center justify-between h-16 px-4 lg:px-8">
                    <div class="flex items-center gap-4">
                        <button @@click="sidebarOpen = !sidebarOpen" class="lg:hidden -ml-2 p-2 rounded-xl text-white/50 hover:bg-white/5 transition-colors">
                            <i class="bi bi-list text-xl"></i>
                        </button>
                        <div>
                            <h2 class="text-lg font-bold text-white">@yield('page-title', 'Dashboard')</h2>
                            <nav class="flex items-center gap-1.5 text-xs text-white/30">
                                <a href="{{ route('dashboard') }}" class="hover:text-accent-light transition-colors">Home</a>
                                @yield('breadcrumbs')
                            </nav>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <!-- Dark Mode Toggle -->
                        <button @@click="darkMode = !darkMode" class="p-2.5 rounded-xl text-white/50 hover:bg-white/5 transition-all duration-200" title="Toggle theme">
                            <template x-if="darkMode">
                                <i class="bi bi-sun text-lg text-gold"></i>
                            </template>
                            <template x-if="!darkMode">
                                <i class="bi bi-moon-stars text-lg"></i>
                            </template>
                        </button>

                        <!-- Role Badge -->
                        <span class="hidden md:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold {{ Auth::user()->role === 'admin' ? 'bg-accent/10 text-accent-light border border-accent/20' : 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' }}">
                            <i class="bi bi-shield-check"></i>
                            {{ ucfirst(Auth::user()->role) }}
                        </span>

                        <!-- Profile Dropdown -->
                        <div class="relative" x-data="{ open: false }">
                            <button @@click="open = !open" @@click.away="open = false" class="flex items-center gap-2 p-1.5 rounded-xl hover:bg-white/5 transition-colors">
                                <div class="w-8 h-8 rounded-lg bg-accent-gradient flex items-center justify-center text-white text-sm font-bold shadow-glow-accent">
                                    {{ substr(Auth::user()->name, 0, 2) }}
                                </div>
                                <span class="hidden md:block text-sm font-medium text-white/70">{{ Auth::user()->name }}</span>
                                <i class="bi bi-chevron-down text-xs text-white/30"></i>
                            </button>
                            <div x-show="open" x-cloak @@click="open = false" class="absolute right-0 mt-2 w-56 bg-luxury-dark/90 backdrop-blur-xl rounded-2xl shadow-glass-lg border border-white/10 py-2 transition-all">
                                <div class="px-4 py-2 border-b border-white/5">
                                    <p class="text-sm font-semibold text-white">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-white/40">{{ Auth::user()->email }}</p>
                                </div>
                                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-white/60 hover:text-white hover:bg-white/5 transition-colors">
                                    <i class="bi bi-person"></i> Profile Settings
                                </a>
                                <div class="border-t border-white/5 mt-1 pt-1">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 text-sm text-red-400 hover:text-red-300 hover:bg-red-500/10 transition-colors">
                                            <i class="bi bi-box-arrow-right"></i> Sign Out
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <main class="flex-1 overflow-y-auto">
                <div class="p-4 lg:p-8 space-y-6">
                    <!-- Toast Notification Container -->
                    <div id="toastContainer" class="fixed top-4 right-4 z-[9999] space-y-2 w-80 pointer-events-none"></div>

                    <!-- Alerts -->
                    @if (session('success'))
                        <div class="flex items-center gap-3 p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-300" x-data x-init="setTimeout(() => $el.remove(), 5000)">
                            <i class="bi bi-check-circle-fill text-emerald-400"></i>
                            <span class="text-sm font-medium flex-1">{{ session('success') }}</span>
                            <button @@click="$el.remove()" class="text-emerald-400/50 hover:text-emerald-300 transition-colors"><i class="bi bi-x"></i></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="flex items-center gap-3 p-4 rounded-2xl bg-red-500/10 border border-red-500/20 text-red-300">
                            <i class="bi bi-exclamation-circle-fill text-red-400"></i>
                            <span class="text-sm font-medium flex-1">{{ session('error') }}</span>
                            <button @@click="$el.remove()" class="text-red-400/50 hover:text-red-300 transition-colors"><i class="bi bi-x"></i></button>
                        </div>
                    @endif

                    @if (session('toast'))
                        <div class="flex items-center gap-3 p-4 rounded-2xl {{ session('toast')['type'] === 'success' ? 'bg-emerald-500/10 border-emerald-500/20 text-emerald-300' : 'bg-red-500/10 border-red-500/20 text-red-300' }}" x-data x-init="setTimeout(() => $el.remove(), 4000)">
                            <i class="bi {{ session('toast')['type'] === 'success' ? 'bi-check-circle-fill text-emerald-400' : 'bi-exclamation-circle-fill text-red-400' }}"></i>
                            <span class="text-sm font-medium flex-1">{{ session('toast')['message'] }}</span>
                            <button @@click="$el.remove()" class="opacity-50 hover:opacity-100 transition-opacity"><i class="bi bi-x"></i></button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="p-4 rounded-2xl bg-red-500/10 border border-red-500/20">
                            <div class="flex items-center gap-2 mb-2 text-red-300">
                                <i class="bi bi-exclamation-triangle-fill text-red-400"></i>
                                <span class="text-sm font-semibold">Please fix the following errors:</span>
                            </div>
                            <ul class="list-disc list-inside text-sm text-red-400/80 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @yield('content')
                </div>

                <footer class="px-4 lg:px-8 py-6 border-t border-white/5">
                    <p class="text-center text-xs text-white/20">
                        &copy; {{ date('Y') }} PropTech SaaS. <span class="hidden sm:inline">Empowering real estate with AI</span>
                    </p>
                </footer>
            </main>
        </div>
    </div>

    <!-- Lightbox -->
    <div x-data="{ show: false, src: '' }" x-show="show" @@keydown.escape.window="show = false"
         class="fixed inset-0 z-[9999] bg-black/90 backdrop-blur-sm flex items-center justify-center" x-cloak>
        <button @@click="show = false" class="absolute top-4 right-4 text-white/60 hover:text-white text-3xl transition-colors">&times;</button>
        <img :src="src" alt="Preview" class="max-w-[90vw] max-h-[90vh] rounded-2xl shadow-2xl">
    </div>

    <script>
        // Lightbox handler
        function openLightbox(src) {
            window.dispatchEvent(new CustomEvent('open-lightbox', { detail: { src } }));
        }
        document.addEventListener('DOMContentLoaded', () => {
            document.addEventListener('open-lightbox', (e) => {
                const el = document.querySelector('[x-data]');
                if (el?.__x) { el.__x.$data.show = true; el.__x.$data.src = e.detail.src; }
            });
        });

        // Mouse-follow gradient
        document.addEventListener('mousemove', (e) => {
            const el = document.getElementById('mouseGradient');
            if (el) {
                el.style.setProperty('--mouse-x', e.clientX + 'px');
                el.style.setProperty('--mouse-y', e.clientY + 'px');
            }
        });
    </script>

    <!-- Libraries -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <!-- jQuery & DataTables -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <script>
        AOS.init({ duration: 600, once: true, offset: 30, easing: 'ease-out-cubic' });
        document.addEventListener('DOMContentLoaded', () => AOS.refresh());

        // Confirm Delete with SweetAlert2
        function confirmDelete(event, message) {
            event.preventDefault();
            const form = event.target.closest('form');
            Swal.fire({
                title: 'Are you sure?',
                text: message || "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#EF4444',
                cancelButtonColor: '#6366F1',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel',
                reverseButtons: true,
                background: document.documentElement.classList.contains('dark') ? '#0F172A' : '#FFFFFF',
                color: document.documentElement.classList.contains('dark') ? '#F8FAFC' : '#1E293B',
            }).then((r) => { if (r.isConfirmed) form.submit(); });
        }

        // Counter animation
        function animateCounter(el, target) {
            let cur = 0;
            const inc = target / 30;
            const t = setInterval(() => {
                cur += inc;
                if (cur >= target) { el.textContent = target.toLocaleString(); clearInterval(t); }
                else el.textContent = Math.floor(cur).toLocaleString();
            }, 40);
        }
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.count-up').forEach(el => {
                const t = parseFloat(el.dataset.target) || 0;
                if (t > 0) animateCounter(el, t);
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
