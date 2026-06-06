<x-app-layout>
    @section('page-title', 'Edit: ' . $property->property_code)
    @section('breadcrumbs')
        <li class="breadcrumb-item text-gray-400">Dashboard</li>
        <li class="breadcrumb-item text-gray-400">Properties</li>
        <li class="breadcrumb-item active text-gray-500 dark:text-gray-400">Edit: {{ $property->property_code }}</li>
    @endsection

    @section('content')
    <div class="max-w-4xl mx-auto" data-aos="fade-up">
        <div class="glass-card p-6 lg:p-8">
            <div class="flex items-center gap-3 mb-6 pb-6 border-b border-gray-100 dark:border-gray-700/50">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-500 to-orange-500 flex items-center justify-center text-white">
                    <i class="bi bi-pencil-square"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Edit Property</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $property->property_code }} · {{ $property->title }}</p>
                </div>
            </div>

            <form action="{{ route('properties.update', $property) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 lg:gap-6">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Title <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <i class="bi bi-house-door absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <input type="text" name="title" class="glass-input pl-10 @error('title') border-red-300 ring-red-500/20 @enderror" value="{{ old('title', $property->title) }}" required>
                        </div>
                        @error('title') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Type <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <i class="bi bi-tag absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <select name="type" class="glass-input pl-10 @error('type') border-red-300 ring-red-500/20 @enderror" required>
                                <option value="House" {{ old('type', $property->type) === 'House' ? 'selected' : '' }}>House</option>
                                <option value="Apartment" {{ old('type', $property->type) === 'Apartment' ? 'selected' : '' }}>Apartment</option>
                                <option value="Villa" {{ old('type', $property->type) === 'Villa' ? 'selected' : '' }}>Villa</option>
                                <option value="Commercial Building" {{ old('type', $property->type) === 'Commercial Building' ? 'selected' : '' }}>Commercial Building</option>
                                <option value="Land" {{ old('type', $property->type) === 'Land' ? 'selected' : '' }}>Land</option>
                            </select>
                        </div>
                        @error('type') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Price <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm font-bold text-blue-600 dark:text-blue-400">RWF</span>
                            <input type="number" name="price" class="glass-input pl-14 @error('price') border-red-300 ring-red-500/20 @enderror" value="{{ old('price', $property->price) }}" step="0.01" required>
                        </div>
                        @error('price') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Location <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <i class="bi bi-geo-alt absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <input type="text" name="location" class="glass-input pl-10 @error('location') border-red-300 ring-red-500/20 @enderror" value="{{ old('location', $property->location) }}" required>
                        </div>
                        @error('location') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Latitude</label>
                        <div class="relative">
                            <i class="bi bi-crosshair absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <input type="text" name="latitude" class="glass-input pl-10" value="{{ old('latitude', $property->latitude) }}" placeholder="-1.9706">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Longitude</label>
                        <div class="relative">
                            <i class="bi bi-crosshair absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <input type="text" name="longitude" class="glass-input pl-10" value="{{ old('longitude', $property->longitude) }}" placeholder="30.1044">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Bedrooms</label>
                        <div class="relative">
                            <i class="bi bi-door-open absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <input type="number" name="bedrooms" class="glass-input pl-10" value="{{ old('bedrooms', $property->bedrooms) }}" min="0">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Bathrooms</label>
                        <div class="relative">
                            <i class="bi bi-droplet absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <input type="number" name="bathrooms" class="glass-input pl-10" value="{{ old('bathrooms', $property->bathrooms) }}" min="0">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Size (sqm)</label>
                        <div class="relative">
                            <i class="bi bi-arrows-angle-expand absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <input type="number" name="size" class="glass-input pl-10" value="{{ old('size', $property->size) }}" step="0.01" min="0">
                        </div>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Description</label>
                        <textarea name="description" class="glass-input @error('description') border-red-300 ring-red-500/20 @enderror" rows="4">{{ old('description', $property->description) }}</textarea>
                        @error('description') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Image</label>
                        @if($property->image)
                        <div class="mb-2 relative inline-block">
                            <img src="{{ asset('storage/properties/' . $property->image) }}" alt="Current" class="h-20 rounded-xl border border-gray-200 dark:border-gray-700">
                        </div>
                        @endif
                        <input type="file" name="image" class="glass-input text-sm" accept="image/*">
                        <p class="text-[10px] text-gray-400 mt-1">Leave empty to keep current image.</p>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 mt-8 pt-6 border-t border-gray-100 dark:border-gray-700/50">
                    <a href="{{ route('properties.index') }}" class="btn-ghost-premium">Cancel</a>
                    <button type="submit" class="btn-primary-premium">
                        <i class="bi bi-check-lg"></i> Update Property
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endsection
</x-app-layout>
