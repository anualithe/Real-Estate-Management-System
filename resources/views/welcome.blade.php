<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PropTech — Premium Real Estate SaaS Platform</title>

    <!-- Premium Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- AOS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Swiper -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    @vite(['resources/css/app.css'])
</head>
<body class="bg-luxury-black text-white font-sans antialiased overflow-x-hidden">
    <!-- Floating Gradient Orbs -->
    <div class="gradient-orb-1 fixed"></div>
    <div class="gradient-orb-2 fixed"></div>
    <div class="gradient-orb-3 fixed"></div>

    <!-- Mouse-follow gradient -->
    <div class="mouse-gradient fixed"></div>

    <!-- Navbar -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-luxury-dark/80 backdrop-blur-xl border-b border-white/5" x-data="{ scrolled: false }" x-init="window.addEventListener('scroll', () => scrolled = window.scrollY > 50)">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 lg:h-20">
                <a href="/" class="flex items-center gap-3 group">
                    <div class="w-9 h-9 rounded-xl bg-accent-gradient flex items-center justify-center shadow-glow-accent group-hover:scale-105 transition-transform">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    </div>
                    <div>
                        <h1 class="text-lg font-bold text-white tracking-tight">PropTech</h1>
                        <p class="text-[10px] font-medium text-white/30 uppercase tracking-widest">Real Estate SaaS</p>
                    </div>
                </a>

                <div class="flex items-center gap-3">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn-accent text-sm px-5 py-2.5">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn-ghost-luxury text-sm px-4 py-2 hidden sm:inline-flex">
                                <i class="bi bi-box-arrow-in-right"></i> Log in
                            </a>
                            <a href="{{ route('register') }}" class="btn-accent text-sm px-5 py-2.5">
                                <i class="bi bi-person-plus"></i> Get Started
                            </a>
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- ===== HERO ===== -->
    <section class="relative min-h-screen flex items-center overflow-hidden pt-20">
        <!-- Cinematic background -->
        <div class="absolute inset-0">
            <div class="absolute inset-0 bg-gradient-to-b from-luxury-black/60 via-luxury-black/40 to-luxury-black z-10"></div>
            <div class="absolute inset-0" style="background: url('https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=1920&h=1080&fit=crop') center/cover no-repeat; transform: scale(1.1); animation: slowZoom 30s ease-in-out infinite alternate;"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-accent/10 via-transparent to-gold/5 z-10"></div>
        </div>

        <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
            <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 items-center">
                <!-- Left Content -->
                <div class="text-center lg:text-left" data-aos="fade-up" data-aos-duration="1000">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/5 backdrop-blur-md border border-white/10 text-sm text-white/70 mb-6">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse-glow"></span>
                        <span>Enterprise-Grade Real Estate Platform</span>
                    </div>

                    <h1 class="text-4xl sm:text-5xl lg:text-7xl font-extrabold text-white leading-tight tracking-tight mb-6">
                        Transform Your
                        <span class="text-gradient-accent">Real Estate</span>
                        Business
                    </h1>

                    <p class="text-lg sm:text-xl text-white/60 max-w-xl mx-auto lg:mx-0 mb-8 leading-relaxed">
                        The all-in-one SaaS platform for property management, client relations, 
                        transaction tracking, and actionable analytics — built for modern real estate agencies.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-3 justify-center lg:justify-start">
                        @guest
                            <a href="{{ route('register') }}" class="btn-accent text-base px-8 py-3.5">
                                <i class="bi bi-rocket-takeoff"></i> Start Free Trial
                            </a>
                            <a href="#features" class="btn-ghost-luxury text-base px-8 py-3.5">
                                <i class="bi bi-play-circle"></i> See How It Works
                            </a>
                        @else
                            <a href="{{ route('dashboard') }}" class="btn-accent text-base px-8 py-3.5">
                                <i class="bi bi-speedometer2"></i> Go to Dashboard
                            </a>
                        @endguest
                    </div>

                    <!-- Stats row -->
                    <div class="flex items-center gap-6 sm:gap-10 mt-10 justify-center lg:justify-start">
                        <div>
                            <p class="text-2xl sm:text-3xl font-extrabold text-white">50+</p>
                            <p class="text-xs text-white/40">Properties Listed</p>
                        </div>
                        <div class="w-px h-10 bg-white/10"></div>
                        <div>
                            <p class="text-2xl sm:text-3xl font-extrabold text-white">100+</p>
                            <p class="text-xs text-white/40">Happy Clients</p>
                        </div>
                        <div class="w-px h-10 bg-white/10"></div>
                        <div>
                            <p class="text-2xl sm:text-3xl font-extrabold text-white">200+</p>
                            <p class="text-xs text-white/40">Transactions</p>
                        </div>
                    </div>
                </div>

                <!-- Right - Floating Glass Demo Card -->
                <div class="hidden lg:block relative" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                    <div class="glass-card p-8 relative animate-float">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-12 h-12 rounded-xl bg-accent-gradient flex items-center justify-center shadow-glow-accent">
                                <i class="bi bi-building text-white text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-white font-bold text-lg">Premium Dashboard</h3>
                                <p class="text-white/40 text-sm">Real-time analytics at your fingertips</p>
                            </div>
                        </div>

                        <!-- Mini chart bars -->
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-white/50 text-sm">Monthly Revenue</span>
                                <span class="text-emerald-400 text-sm font-semibold">+24.5%</span>
                            </div>
                            <div class="h-2 bg-white/5 rounded-full overflow-hidden">
                                <div class="h-full w-3/4 bg-accent-gradient rounded-full animate-pulse-glow"></div>
                            </div>
                            <div class="flex items-center justify-between mt-4">
                                <span class="text-white/50 text-sm">Active Listings</span>
                                <span class="text-accent-light text-sm font-semibold">42</span>
                            </div>
                            <div class="h-2 bg-white/5 rounded-full overflow-hidden">
                                <div class="h-full w-1/2 bg-gold-gradient rounded-full"></div>
                            </div>
                            <div class="flex items-center justify-between mt-4">
                                <span class="text-white/50 text-sm">Client Satisfaction</span>
                                <span class="text-emerald-400 text-sm font-semibold">98%</span>
                            </div>
                            <div class="h-2 bg-white/5 rounded-full overflow-hidden">
                                <div class="h-full w-[98%] bg-emerald-500 rounded-full"></div>
                            </div>
                        </div>

                        <div class="mt-6 pt-6 border-t border-white/5 flex items-center justify-between">
                            <div class="flex -space-x-2">
                                <div class="w-8 h-8 rounded-full bg-accent-gradient border-2 border-luxury-dark flex items-center justify-center text-white text-xs font-bold">JD</div>
                                <div class="w-8 h-8 rounded-full bg-gold-gradient border-2 border-luxury-dark flex items-center justify-center text-white text-xs font-bold">AK</div>
                                <div class="w-8 h-8 rounded-full bg-emerald-500 border-2 border-luxury-dark flex items-center justify-center text-white text-xs font-bold">SM</div>
                                <div class="w-8 h-8 rounded-full bg-white/10 border-2 border-luxury-dark flex items-center justify-center text-white text-xs">+12</div>
                            </div>
                            <span class="text-white/30 text-xs">Active now</span>
                        </div>
                    </div>

                    <!-- Floating badge -->
                    <div class="absolute -bottom-4 -right-4 glass-card-static px-4 py-3 animate-float" style="animation-delay: 2s;">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-lg bg-emerald-500/10 flex items-center justify-center">
                                <i class="bi bi-shield-check text-emerald-400"></i>
                            </div>
                            <div>
                                <p class="text-white text-sm font-semibold">Enterprise Ready</p>
                                <p class="text-white/30 text-[10px]">SOC 2 Compliant</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Scroll indicator -->
        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 z-20 flex flex-col items-center gap-2 text-white/30" data-aos="fade-up" data-aos-delay="600">
            <span class="text-xs uppercase tracking-widest">Scroll</span>
            <i class="bi bi-chevron-down animate-bounce"></i>
        </div>
    </section>

    <!-- ===== FEATURES ===== -->
    <section id="features" class="section-padding relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16" data-aos="fade-up">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-accent/10 border border-accent/20 text-accent-light text-xs font-semibold mb-4">
                    <i class="bi bi-star"></i> Platform Features
                </span>
                <h2 class="section-title text-3xl lg:text-5xl mb-4">Everything You Need to <span class="text-gradient-accent">Scale</span></h2>
                <p class="text-white/40 max-w-2xl mx-auto">A complete property management ecosystem designed for modern real estate agencies</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Feature 1 -->
                <div class="glass-card p-8 group" data-aos="fade-up" data-aos-delay="50">
                    <div class="w-14 h-14 rounded-2xl bg-accent/10 flex items-center justify-center text-accent-light text-2xl mb-5 group-hover:scale-110 transition-transform">
                        <i class="bi bi-building"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Property Management</h3>
                    <p class="text-white/50 leading-relaxed">Manage listings with rich details, high-res images, gallery uploads, and real-time status tracking. Full CRUD with powerful search.</p>
                </div>

                <!-- Feature 2 -->
                <div class="glass-card p-8 group" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-14 h-14 rounded-2xl bg-emerald-500/10 flex items-center justify-center text-emerald-400 text-2xl mb-5 group-hover:scale-110 transition-transform">
                        <i class="bi bi-people"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Client Relations</h3>
                    <p class="text-white/50 leading-relaxed">Build a 360° view of every client. Track preferences, budgets, interaction history, and match them with ideal properties.</p>
                </div>

                <!-- Feature 3 -->
                <div class="glass-card p-8 group" data-aos="fade-up" data-aos-delay="150">
                    <div class="w-14 h-14 rounded-2xl bg-gold/10 flex items-center justify-center text-gold text-2xl mb-5 group-hover:scale-110 transition-transform">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Transactions & Payments</h3>
                    <p class="text-white/50 leading-relaxed">Record sales and rentals with automatic property status updates. Track payment status and generate invoices.</p>
                </div>

                <!-- Feature 4 -->
                <div class="glass-card p-8 group" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-14 h-14 rounded-2xl bg-cyan-500/10 flex items-center justify-center text-cyan-400 text-2xl mb-5 group-hover:scale-110 transition-transform">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Advanced Analytics</h3>
                    <p class="text-white/50 leading-relaxed">Interactive charts, revenue trends, property type distribution, and monthly comparisons with exportable reports.</p>
                </div>

                <!-- Feature 5 -->
                <div class="glass-card p-8 group" data-aos="fade-up" data-aos-delay="250">
                    <div class="w-14 h-14 rounded-2xl bg-purple-500/10 flex items-center justify-center text-purple-400 text-2xl mb-5 group-hover:scale-110 transition-transform">
                        <i class="bi bi-file-earmark-pdf"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">PDF & Excel Exports</h3>
                    <p class="text-white/50 leading-relaxed">Generate professional reports with one click. Export property listings, client data, and revenue reports in PDF and Excel.</p>
                </div>

                <!-- Feature 6 -->
                <div class="glass-card p-8 group" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-14 h-14 rounded-2xl bg-rose-500/10 flex items-center justify-center text-rose-400 text-2xl mb-5 group-hover:scale-110 transition-transform">
                        <i class="bi bi-map"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Interactive Maps</h3>
                    <p class="text-white/50 leading-relaxed">Integrated Leaflet maps on every property. Visualize locations, explore neighborhoods, and make data-driven decisions.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== STATS SECTION ===== -->
    <section class="section-padding relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-b from-accent/5 via-transparent to-emerald/5"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="glass-card p-8 lg:p-16">
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12">
                    <div class="text-center" data-aos="fade-up" data-aos-delay="50">
                        <p class="text-4xl lg:text-5xl font-extrabold text-gradient-accent">50+</p>
                        <p class="text-white/50 text-sm mt-2">Properties Listed</p>
                    </div>
                    <div class="text-center" data-aos="fade-up" data-aos-delay="150">
                        <p class="text-4xl lg:text-5xl font-extrabold text-gradient-gold">100+</p>
                        <p class="text-white/50 text-sm mt-2">Happy Clients</p>
                    </div>
                    <div class="text-center" data-aos="fade-up" data-aos-delay="250">
                        <p class="text-4xl lg:text-5xl font-extrabold text-emerald-400">200+</p>
                        <p class="text-white/50 text-sm mt-2">Transactions</p>
                    </div>
                    <div class="text-center" data-aos="fade-up" data-aos-delay="350">
                        <p class="text-4xl lg:text-5xl font-extrabold text-accent-light">RWF 1B+</p>
                        <p class="text-white/50 text-sm mt-2">In Revenue</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== FEATURED PROPERTIES ===== -->
    <section class="section-padding relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12" data-aos="fade-up">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs font-semibold mb-4">
                    <i class="bi bi-star-fill"></i> Featured
                </span>
                <h2 class="section-title text-3xl lg:text-5xl mb-4">Premium <span class="text-gradient-gold">Properties</span></h2>
                <p class="text-white/40 max-w-xl mx-auto">Discover our curated selection of premium real estate listings</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Property Card 1 -->
                <div class="property-card" data-aos="fade-up" data-aos-delay="50">
                    <div class="card-image">
                        <img src="https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=600&h=400&fit=crop" alt="Modern Villa">
                        <div class="card-overlay"></div>
                        <span class="card-price">RWF 850M</span>
                        <button class="card-fav"><i class="bi bi-heart"></i></button>
                    </div>
                    <div class="card-body">
                        <div class="flex items-center gap-2 text-xs text-white/30 mb-2">
                            <i class="bi bi-geo-alt"></i>
                            <span>Kacyiru, Kigali</span>
                        </div>
                        <h3 class="text-lg font-bold text-white mb-2">Modern Luxury Villa</h3>
                        <div class="flex items-center gap-4 text-sm text-white/50">
                            <span><i class="bi bi-door-open"></i> 5 Beds</span>
                            <span><i class="bi bi-droplet"></i> 4 Baths</span>
                            <span><i class="bi bi-square"></i> 450 m²</span>
                        </div>
                    </div>
                </div>

                <!-- Property Card 2 -->
                <div class="property-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="card-image">
                        <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=600&h=400&fit=crop" alt="Apartment">
                        <div class="card-overlay"></div>
                        <span class="card-price">RWF 320M</span>
                        <button class="card-fav"><i class="bi bi-heart"></i></button>
                    </div>
                    <div class="card-body">
                        <div class="flex items-center gap-2 text-xs text-white/30 mb-2">
                            <i class="bi bi-geo-alt"></i>
                            <span>Kimihurura, Kigali</span>
                        </div>
                        <h3 class="text-lg font-bold text-white mb-2">Executive Apartment</h3>
                        <div class="flex items-center gap-4 text-sm text-white/50">
                            <span><i class="bi bi-door-open"></i> 3 Beds</span>
                            <span><i class="bi bi-droplet"></i> 2 Baths</span>
                            <span><i class="bi bi-square"></i> 200 m²</span>
                        </div>
                    </div>
                </div>

                <!-- Property Card 3 -->
                <div class="property-card" data-aos="fade-up" data-aos-delay="150">
                    <div class="card-image">
                        <img src="https://images.unsplash.com/photo-1600047509807-ba8f99d2cdde?w=600&h=400&fit=crop" alt="Commercial Building">
                        <div class="card-overlay"></div>
                        <span class="card-price">RWF 1.2B</span>
                        <button class="card-fav"><i class="bi bi-heart"></i></button>
                    </div>
                    <div class="card-body">
                        <div class="flex items-center gap-2 text-xs text-white/30 mb-2">
                            <i class="bi bi-geo-alt"></i>
                            <span>CBD, Kigali</span>
                        </div>
                        <h3 class="text-lg font-bold text-white mb-2">Commercial Tower</h3>
                        <div class="flex items-center gap-4 text-sm text-white/50">
                            <span><i class="bi bi-door-open"></i> 12 Floors</span>
                            <span><i class="bi bi-people"></i> Office Space</span>
                            <span><i class="bi bi-square"></i> 2,500 m²</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== TESTIMONIALS ===== -->
    <section class="section-padding relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12" data-aos="fade-up">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-accent/10 border border-accent/20 text-accent-light text-xs font-semibold mb-4">
                    <i class="bi bi-chat-quote"></i> Testimonials
                </span>
                <h2 class="section-title text-3xl lg:text-5xl mb-4">Trusted by <span class="text-gradient-accent">Industry Leaders</span></h2>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="glass-card p-6" data-aos="fade-up" data-aos-delay="50">
                    <div class="flex items-center gap-1 text-gold mb-3">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                    </div>
                    <p class="text-white/60 text-sm leading-relaxed mb-4">"PropTech transformed how we manage our portfolio. The analytics dashboard alone saves us 10 hours a week."</p>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-accent-gradient flex items-center justify-center text-white text-sm font-bold">JD</div>
                        <div>
                            <p class="text-sm font-semibold text-white">Jean Damascene</p>
                            <p class="text-xs text-white/30">CEO, Kigali Properties</p>
                        </div>
                    </div>
                </div>

                <div class="glass-card p-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="flex items-center gap-1 text-gold mb-3">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                    </div>
                    <p class="text-white/60 text-sm leading-relaxed mb-4">"The client management and property matching features are game-changers. Highly recommended for any agency."</p>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-emerald-500 flex items-center justify-center text-white text-sm font-bold">AK</div>
                        <div>
                            <p class="text-sm font-semibold text-white">Alice Kagame</p>
                            <p class="text-xs text-white/30">Founder, HomeFind Rwanda</p>
                        </div>
                    </div>
                </div>

                <div class="glass-card p-6" data-aos="fade-up" data-aos-delay="150">
                    <div class="flex items-center gap-1 text-gold mb-3">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                    </div>
                    <p class="text-white/60 text-sm leading-relaxed mb-4">"From property listings to revenue reports, everything is seamless. The export feature is incredibly useful for our board meetings."</p>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-gold-gradient flex items-center justify-center text-white text-sm font-bold">PM</div>
                        <div>
                            <p class="text-sm font-semibold text-white">Patrick Mugabo</p>
                            <p class="text-xs text-white/30">Director, Prime Estates</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== CTA ===== -->
    <section class="section-padding relative">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="glass-card p-8 lg:p-16 text-center relative overflow-hidden" data-aos="zoom-in">
                <div class="gradient-orb-1" style="position: absolute;"></div>
                <div class="relative z-10">
                    <h2 class="section-title text-3xl lg:text-5xl mb-4">Ready to <span class="text-gradient-accent">Transform</span> Your Business?</h2>
                    <p class="text-white/50 text-lg max-w-xl mx-auto mb-8">Join hundreds of real estate professionals already using PropTech to grow their business.</p>
                    <div class="flex flex-col sm:flex-row gap-3 justify-center">
                        @guest
                            <a href="{{ route('register') }}" class="btn-accent text-base px-8 py-3.5">
                                <i class="bi bi-rocket-takeoff"></i> Get Started Free
                            </a>
                            <a href="{{ route('login') }}" class="btn-ghost-luxury text-base px-8 py-3.5">
                                <i class="bi bi-box-arrow-in-right"></i> Sign In
                            </a>
                        @else
                            <a href="{{ route('dashboard') }}" class="btn-accent text-base px-8 py-3.5">
                                <i class="bi bi-speedometer2"></i> Go to Dashboard
                            </a>
                        @endguest
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== FOOTER ===== -->
    <footer class="border-t border-white/5 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded-lg bg-accent-gradient flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    </div>
                    <span class="text-white/50 text-sm font-semibold">PropTech</span>
                </div>
                <p class="text-white/20 text-xs text-center">
                    &copy; {{ date('Y') }} PropTech SaaS. All rights reserved. — Empowering real estate with AI
                </p>
                <div class="flex items-center gap-4 text-white/20 text-sm">
                    <a href="#" class="hover:text-accent-light transition-colors"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="hover:text-accent-light transition-colors"><i class="bi bi-linkedin"></i></a>
                    <a href="#" class="hover:text-accent-light transition-colors"><i class="bi bi-github"></i></a>
                </div>
            </div>
        </div>
    </footer>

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

    <style>
        @keyframes slowZoom {
            0% { transform: scale(1.1); }
            100% { transform: scale(1.2); }
        }
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(8px); }
        }
        .animate-bounce { animation: bounce 2s ease-in-out infinite; }
    </style>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 700, once: true, offset: 40, easing: 'ease-out-cubic' });
    </script>
</body>
</html>
