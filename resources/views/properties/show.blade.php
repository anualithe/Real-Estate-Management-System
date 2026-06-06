<x-app-layout>
    @section('title', $property->title)
    @section('page-title', $property->title)
    @section('breadcrumbs')
        <li class="breadcrumb-item text-gray-400">Dashboard</li>
        <li class="breadcrumb-item text-gray-400">Properties</li>
        <li class="breadcrumb-item active text-gray-500 dark:text-gray-400">{{ $property->property_code }}</li>
    @endsection

    @section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 lg:gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-4 lg:space-y-6">
            <!-- Gallery / Image Section -->
            <div class="glass-card overflow-hidden" data-aos="fade-up">
                @php
                    $allImages = $property->gallery->pluck('image_url')->toArray();
                    if ($property->image) {
                        array_unshift($allImages, asset('storage/properties/' . $property->image));
                    }
                    if (empty($allImages)) {
                        $allImages = [asset('images/no-image.svg')];
                    }
                @endphp

                @if(count($allImages) > 1)
                <!-- Swiper Gallery Carousel -->
                <div class="swiper propertyGallery swiper-fade relative">
                    <div class="swiper-wrapper">
                        @foreach($allImages as $img)
                        <div class="swiper-slide">
                            <img src="{{ $img }}" alt="{{ $property->title }}" class="w-full h-64 md:h-96 object-cover cursor-pointer" onclick="openLightbox('{{ $img }}')" onerror="this.src='{{ asset('images/no-image.svg') }}'">
                        </div>
                        @endforeach
                    </div>
                    <div class="swiper-button-next !text-white !w-10 !h-10 !rounded-full !bg-black/30 hover:!bg-black/50 !backdrop-blur-sm"></div>
                    <div class="swiper-button-prev !text-white !w-10 !h-10 !rounded-full !bg-black/30 hover:!bg-black/50 !backdrop-blur-sm"></div>
                    <div class="swiper-pagination !bottom-3"></div>
                </div>

                <!-- Thumbnail Grid -->
                <div class="grid grid-cols-5 gap-2 p-3">
                    @foreach($allImages as $index => $img)
                    <button onclick="slideTo({{ $index }})" class="gallery-thumb rounded-lg overflow-hidden border-2 border-transparent hover:border-blue-500 transition-all {{ $index === 0 ? 'border-blue-500' : '' }} focus:outline-none">
                        <img src="{{ $img }}" alt="" class="w-full h-16 object-cover" onerror="this.src='{{ asset('images/no-image.svg') }}'">
                    </button>
                    @endforeach
                </div>
                @else
                <!-- Single Image -->
                <img src="{{ $allImages[0] }}" alt="{{ $property->title }}" class="w-full h-64 md:h-96 object-cover cursor-pointer" onclick="openLightbox('{{ $allImages[0] }}')" onerror="this.src='{{ asset('images/no-image.svg') }}'">
                @endif
            </div>

            <!-- Property Details -->
            <div class="glass-card p-6 lg:p-8" data-aos="fade-up" data-aos-delay="50">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-1">{{ $property->title }}</h2>
                        <div class="flex items-center gap-3 text-sm text-gray-500 dark:text-gray-400">
                            <span><i class="bi bi-geo-alt text-blue-500"></i> {{ $property->location }}</span>
                            <span class="w-1 h-1 rounded-full bg-gray-300"></span>
                            <span class="font-mono text-[11px] text-gray-400">{{ $property->property_code }}</span>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-2xl font-extrabold text-blue-600 dark:text-blue-400">{{ $property->formatted_price }}</p>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-semibold
                            {{ $property->status === 'Available' ? 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-300' : '' }}
                            {{ $property->status === 'Sold' ? 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300' : '' }}
                            {{ $property->status === 'Rented' ? 'bg-cyan-50 dark:bg-cyan-500/10 text-cyan-700 dark:text-cyan-300' : '' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $property->status === 'Available' ? 'bg-emerald-500' : ($property->status === 'Sold' ? 'bg-gray-400' : 'bg-cyan-500') }}"></span>
                            {{ $property->status }}
                        </span>
                    </div>
                </div>

                <!-- Specs Grid -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
                    <div class="bg-gray-50 dark:bg-gray-800/50 rounded-xl p-4 text-center">
                        <i class="bi bi-tag text-blue-500 text-lg"></i>
                        <p class="text-[11px] text-gray-500 dark:text-gray-400 mt-1">Type</p>
                        <p class="text-sm font-bold text-gray-900 dark:text-white">{{ $property->type }}</p>
                    </div>
                    <div class="bg-gray-50 dark:bg-gray-800/50 rounded-xl p-4 text-center">
                        <i class="bi bi-door-open text-emerald-500 text-lg"></i>
                        <p class="text-[11px] text-gray-500 dark:text-gray-400 mt-1">Bedrooms</p>
                        <p class="text-sm font-bold text-gray-900 dark:text-white">{{ $property->bedrooms ?? 0 }}</p>
                    </div>
                    <div class="bg-gray-50 dark:bg-gray-800/50 rounded-xl p-4 text-center">
                        <i class="bi bi-droplet text-cyan-500 text-lg"></i>
                        <p class="text-[11px] text-gray-500 dark:text-gray-400 mt-1">Bathrooms</p>
                        <p class="text-sm font-bold text-gray-900 dark:text-white">{{ $property->bathrooms ?? 0 }}</p>
                    </div>
                    <div class="bg-gray-50 dark:bg-gray-800/50 rounded-xl p-4 text-center">
                        <i class="bi bi-arrows-angle-expand text-amber-500 text-lg"></i>
                        <p class="text-[11px] text-gray-500 dark:text-gray-400 mt-1">Size</p>
                        <p class="text-sm font-bold text-gray-900 dark:text-white">{{ $property->size ?? 0 }} sqm</p>
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <h4 class="text-base font-bold text-gray-900 dark:text-white mb-3 flex items-center gap-2">
                        <i class="bi bi-text-paragraph text-blue-500"></i> Description
                    </h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">{{ $property->description ?: 'No description provided.' }}</p>
                </div>
            </div>

            <!-- Map -->
            <div class="glass-card overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                <div class="flex items-center justify-between p-4 border-b border-gray-100 dark:border-gray-700/50">
                    <div>
                        <h4 class="text-sm font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <i class="bi bi-geo-alt text-blue-500"></i> Location Map
                        </h4>
                    </div>
                    <span class="text-[10px] text-gray-400">{{ $property->location }}</span>
                </div>
                <div id="propertyMap" class="w-full h-72" data-lat="{{ $property->latitude ?? $defaultLat }}" data-lng="{{ $property->longitude ?? $defaultLng }}" data-title="{{ $property->title }}" data-price="{{ $property->formatted_price }}"></div>
            </div>

            <!-- Transaction History -->
            <div class="glass-card overflow-hidden" data-aos="fade-up" data-aos-delay="150">
                <div class="flex items-center justify-between p-4 lg:p-6 border-b border-gray-100 dark:border-gray-700/50">
                    <div>
                        <h4 class="text-sm font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <i class="bi bi-clock-history text-blue-500"></i> Transaction History
                        </h4>
                        <p class="text-xs text-gray-500 dark:text-gray-400">All transactions for this property</p>
                    </div>
                    <span class="badge-premium bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300">{{ $property->transactions->count() }} Records</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-50 dark:border-gray-800">
                                <th class="px-4 py-3 text-left text-[10px] font-semibold uppercase tracking-wider text-gray-500">Date</th>
                                <th class="px-4 py-3 text-left text-[10px] font-semibold uppercase tracking-wider text-gray-500">Client</th>
                                <th class="px-4 py-3 text-left text-[10px] font-semibold uppercase tracking-wider text-gray-500">Type</th>
                                <th class="px-4 py-3 text-right text-[10px] font-semibold uppercase tracking-wider text-gray-500">Amount</th>
                                <th class="px-4 py-3 text-center text-[10px] font-semibold uppercase tracking-wider text-gray-500">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($property->transactions as $transaction)
                            <tr class="border-b border-gray-50 dark:border-gray-800 hover:bg-blue-50/30 dark:hover:bg-blue-500/5 transition-colors">
                                <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">{{ $transaction->transaction_date->format('d M Y') }}</td>
                                <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-white">{{ $transaction->client->name ?? 'N/A' }}</td>
                                <td class="px-4 py-3">
                                    <span class="badge-premium {{ $transaction->transaction_type === 'Sale' ? 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700' : 'bg-cyan-50 dark:bg-cyan-500/10 text-cyan-700' }}">
                                        {{ $transaction->transaction_type }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-sm font-bold text-right text-gray-900 dark:text-white">{{ $transaction->formatted_amount }}</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md text-[10px] font-semibold {{ $transaction->payment_status === 'Paid' ? 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700' : 'bg-amber-50 dark:bg-amber-500/10 text-amber-700' }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $transaction->payment_status === 'Paid' ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                        {{ $transaction->payment_status }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-8 text-sm text-gray-400">No transactions for this property</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-4 lg:space-y-6">
            <!-- Primary Image Card -->
            <div class="glass-card p-5 text-center" data-aos="fade-left" data-aos-delay="50">
                <img src="{{ $allImages[0] }}" alt="{{ $property->title }}" class="w-full h-48 object-cover rounded-xl mb-4" onerror="this.src='{{ asset('images/no-image.svg') }}'">
                <div class="flex items-center justify-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                    <i class="bi bi-camera"></i>
                    <span>{{ count($allImages) }} Photo{{ count($allImages) !== 1 ? 's' : '' }}</span>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="glass-card p-5" data-aos="fade-left" data-aos-delay="100">
                <h4 class="text-sm font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                    <i class="bi bi-gear text-gray-400"></i> Actions
                </h4>
                <div class="space-y-2.5">
                    <a href="{{ route('properties.edit', $property) }}" class="btn-primary-premium w-full justify-center">
                        <i class="bi bi-pencil"></i> Edit Property
                    </a>
                    <a href="{{ route('properties.index') }}" class="btn-ghost-premium w-full justify-center">
                        <i class="bi bi-arrow-left"></i> Back to List
                    </a>
                    <form action="{{ route('properties.destroy', $property) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="button" class="btn-danger-premium w-full justify-center" onclick="confirmDelete(event, 'Delete this property permanently?')">
                            <i class="bi bi-trash"></i> Delete Property
                        </button>
                    </form>
                </div>
            </div>

            <!-- Gallery Upload (Dropzone) -->
            <div class="glass-card p-5" data-aos="fade-left" data-aos-delay="150">
                <h4 class="text-sm font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                    <i class="bi bi-images text-emerald-500"></i> Gallery Manager
                </h4>
                <form action="{{ route('properties.gallery.upload', $property) }}" method="POST" enctype="multipart/form-data" class="dropzone-upload">
                    @csrf
                    <div class="border-2 border-dashed border-gray-200 dark:border-gray-700 rounded-xl p-4 text-center hover:border-emerald-400 transition-colors cursor-pointer" onclick="document.getElementById('dzInput').click()">
                        <i class="bi bi-cloud-arrow-up text-2xl text-gray-300 dark:text-gray-600 block mb-1"></i>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Upload gallery images</p>
                        <input type="file" id="dzInput" name="file" accept="image/*" class="hidden" onchange="this.form.submit()">
                    </div>
                </form>
                <div class="mt-3 space-y-2">
                    @foreach($property->gallery as $img)
                    <div class="flex items-center gap-3 px-3 py-2 rounded-xl bg-gray-50 dark:bg-gray-800/50">
                        <img src="{{ $img->image_url }}" class="w-10 h-10 rounded-lg object-cover flex-shrink-0">
                        <span class="text-xs text-gray-500 dark:text-gray-400 flex-1 truncate">Photo {{ $img->sort_order }}</span>
                        <form action="{{ route('properties.gallery.delete', [$property, $img]) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="button" class="text-red-400 hover:text-red-600 transition-colors text-sm p-1" onclick="confirmDelete(event, 'Delete this gallery image?')">
                                <i class="bi bi-x"></i>
                            </button>
                        </form>
                    </div>
                    @endforeach
                </div>
                @if($property->gallery->count() === 0)
                <p class="text-xs text-gray-400 text-center py-3">No gallery images yet</p>
                @endif
            </div>
        </div>
    </div>
    @endsection

    @push('styles')
    <style>
        .swiper-button-next::after, .swiper-button-prev::after { font-size: 14px !important; }
        .swiper-pagination-bullet { background: white !important; opacity: 0.5; }
        .swiper-pagination-bullet-active { opacity: 1; }
        .gallery-thumb.active { border-color: #3b82f6; }
    </style>
    @endpush

    @push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Initialize Gallery Swiper
        const gallerySwiper = new Swiper('.propertyGallery', {
            slidesPerView: 1,
            loop: true,
            fadeEffect: { crossFade: true },
            navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
            pagination: { el: '.swiper-pagination', clickable: true },
        });

        function slideTo(index) {
            gallerySwiper.slideToLoop(index);
            document.querySelectorAll('.gallery-thumb').forEach((el, i) => {
                el.classList.toggle('border-blue-500', i === index);
            });
        }

        // Initialize Leaflet Map
        const mapEl = document.getElementById('propertyMap');
        if (mapEl) {
            const lat = parseFloat(mapEl.dataset.lat);
            const lng = parseFloat(mapEl.dataset.lng);
            const map = L.map('propertyMap').setView([lat, lng], 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '© OpenStreetMap'
            }).addTo(map);
            L.marker([lat, lng]).addTo(map)
                .bindPopup(`<strong>${mapEl.dataset.title}</strong><br>${mapEl.dataset.price}`);
        }
    </script>
    @endpush
</x-app-layout>
