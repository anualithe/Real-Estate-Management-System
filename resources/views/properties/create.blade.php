<x-app-layout>
    @section('page-title', 'Add Property')
    @section('breadcrumbs')
        <li class="breadcrumb-item text-gray-400">Dashboard</li>
        <li class="breadcrumb-item text-gray-400">Properties</li>
        <li class="breadcrumb-item active text-gray-500 dark:text-gray-400">Add Property</li>
    @endsection

    @section('content')
    <div class="max-w-4xl mx-auto" data-aos="fade-up">
        <div class="glass-card p-6 lg:p-8">
            <div class="flex items-center gap-3 mb-6 pb-6 border-b border-gray-100 dark:border-gray-700/50">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-cyan-500 flex items-center justify-center text-white">
                    <i class="bi bi-plus-circle"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">New Property</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Fill in the details to list a new property</p>
                </div>
            </div>

            <form action="{{ route('properties.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 lg:gap-6">
                    <!-- Title -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Title <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <i class="bi bi-house-door absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <input type="text" name="title" class="glass-input pl-10 @error('title') border-red-300 ring-red-500/20 @enderror" value="{{ old('title') }}" placeholder="e.g., Modern Villa in Kacyiru" required>
                        </div>
                        @error('title') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <!-- Type -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Type <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <i class="bi bi-tag absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <select name="type" class="glass-input pl-10 @error('type') border-red-300 ring-red-500/20 @enderror" required>
                                <option value="">Select Type</option>
                                <option value="House" {{ old('type') === 'House' ? 'selected' : '' }}>House</option>
                                <option value="Apartment" {{ old('type') === 'Apartment' ? 'selected' : '' }}>Apartment</option>
                                <option value="Villa" {{ old('type') === 'Villa' ? 'selected' : '' }}>Villa</option>
                                <option value="Commercial Building" {{ old('type') === 'Commercial Building' ? 'selected' : '' }}>Commercial Building</option>
                                <option value="Land" {{ old('type') === 'Land' ? 'selected' : '' }}>Land</option>
                            </select>
                        </div>
                        @error('type') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <!-- Price -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Price <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm font-bold text-blue-600 dark:text-blue-400">RWF</span>
                            <input type="number" name="price" class="glass-input pl-14 @error('price') border-red-300 ring-red-500/20 @enderror" value="{{ old('price') }}" step="0.01" placeholder="100000000" required>
                        </div>
                        @error('price') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <!-- Location -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Location <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <i class="bi bi-geo-alt absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <input type="text" name="location" class="glass-input pl-10 @error('location') border-red-300 ring-red-500/20 @enderror" value="{{ old('location') }}" placeholder="e.g., Kacyiru, Kigali" required>
                        </div>
                        @error('location') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <!-- Coordinates (for map) -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Latitude <span class="text-gray-400 font-normal">(optional)</span></label>
                        <div class="relative">
                            <i class="bi bi-crosshair absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <input type="text" name="latitude" class="glass-input pl-10" value="{{ old('latitude') }}" placeholder="-1.9706">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Longitude <span class="text-gray-400 font-normal">(optional)</span></label>
                        <div class="relative">
                            <i class="bi bi-crosshair absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <input type="text" name="longitude" class="glass-input pl-10" value="{{ old('longitude') }}" placeholder="30.1044">
                        </div>
                    </div>

                    <!-- Bedrooms, Bathrooms, Size -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Bedrooms</label>
                        <div class="relative">
                            <i class="bi bi-door-open absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <input type="number" name="bedrooms" class="glass-input pl-10" value="{{ old('bedrooms') }}" min="0" placeholder="3">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Bathrooms</label>
                        <div class="relative">
                            <i class="bi bi-droplet absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <input type="number" name="bathrooms" class="glass-input pl-10" value="{{ old('bathrooms') }}" min="0" placeholder="2">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Size (sqm)</label>
                        <div class="relative">
                            <i class="bi bi-arrows-angle-expand absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <input type="number" name="size" class="glass-input pl-10" value="{{ old('size') }}" step="0.01" min="0" placeholder="200">
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Description</label>
                        <textarea name="description" class="glass-input @error('description') border-red-300 ring-red-500/20 @enderror" rows="4" placeholder="Describe the property...">{{ old('description') }}</textarea>
                        @error('description') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <!-- Image Upload -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Main Image</label>
                        <div class="relative border-2 border-dashed border-gray-200 dark:border-gray-700 rounded-2xl p-6 text-center hover:border-blue-400 dark:hover:border-blue-500 transition-colors cursor-pointer" onclick="document.getElementById('mainImage').click()">
                            <i class="bi bi-image text-3xl text-gray-300 dark:text-gray-600 block mb-2"></i>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Click to upload main image</p>
                            <p class="text-[10px] text-gray-400 dark:text-gray-500 mt-1">JPEG, PNG, WebP (Max 5MB)</p>
                            <input type="file" id="mainImage" name="image" class="hidden" accept="image/*" onchange="previewMainImage(event)">
                        </div>
                        <div id="mainPreview" class="hidden mt-2 relative">
                            <img id="mainPreviewImg" src="" alt="Preview" class="w-full h-32 object-cover rounded-xl">
                            <button type="button" onclick="clearMainImage()" class="absolute top-1 right-1 w-6 h-6 rounded-full bg-red-500 text-white text-xs flex items-center justify-center hover:bg-red-600 transition-colors">&times;</button>
                        </div>
                        @error('image') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <!-- Gallery Images (Dropzone style) -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Gallery Images <span class="text-gray-400 font-normal">(optional)</span></label>
                        <div class="relative border-2 border-dashed border-gray-200 dark:border-gray-700 rounded-2xl p-6 text-center hover:border-blue-400 dark:hover:border-blue-500 transition-colors cursor-pointer" onclick="document.getElementById('galleryInput').click()">
                            <i class="bi bi-images text-3xl text-gray-300 dark:text-gray-600 block mb-2"></i>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Click to upload multiple images</p>
                            <p class="text-[10px] text-gray-400 dark:text-gray-500 mt-1">JPEG, PNG, WebP (Max 5MB each)</p>
                            <input type="file" id="galleryInput" name="gallery_images[]" class="hidden" accept="image/*" multiple onchange="previewGallery(event)">
                        </div>
                        <div id="galleryPreview" class="grid grid-cols-3 gap-2 mt-2"></div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 mt-8 pt-6 border-t border-gray-100 dark:border-gray-700/50">
                    <a href="{{ route('properties.index') }}" class="btn-ghost-premium">Cancel</a>
                    <button type="submit" class="btn-primary-premium">
                        <i class="bi bi-check-lg"></i> Create Property
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endsection

    @push('scripts')
    <script>
        function previewMainImage(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('mainPreview').classList.remove('hidden');
                    document.getElementById('mainPreviewImg').src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        }

        function clearMainImage() {
            document.getElementById('mainImage').value = '';
            document.getElementById('mainPreview').classList.add('hidden');
        }

        function previewGallery(event) {
            const container = document.getElementById('galleryPreview');
            container.innerHTML = '';
            Array.from(event.target.files).forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const div = document.createElement('div');
                    div.className = 'relative rounded-xl overflow-hidden aspect-square';
                    div.innerHTML = `
                        <img src="${e.target.result}" class="w-full h-full object-cover">
                        <span class="absolute top-1 right-1 w-5 h-5 rounded-full bg-gray-900/60 text-white text-[10px] flex items-center justify-center">${index + 1}</span>
                    `;
                    container.appendChild(div);
                };
                reader.readAsDataURL(file);
            });
        }
    </script>
    @endpush
</x-app-layout>
