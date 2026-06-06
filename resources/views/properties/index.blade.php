<x-app-layout>
    @section('page-title', 'All Properties')
    @section('breadcrumbs')
        <li class="breadcrumb-item text-gray-400">Dashboard</li>
        <li class="breadcrumb-item active text-gray-500 dark:text-gray-400">Properties</li>
    @endsection

    @section('content')
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4" data-aos="fade-up">
        <div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white">All Properties</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400">Manage your property listings</p>
        </div>
        <a href="{{ route('properties.create') }}" class="btn-primary-premium">
            <i class="bi bi-plus-lg"></i> Add Property
        </a>
    </div>

    <!-- Filters -->
    <div class="filter-bar" data-aos="fade-up" data-aos-delay="50">
        <form method="GET" action="{{ route('properties.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div class="sm:col-span-2">
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-1.5">Search</label>
                <input type="text" name="search" class="glass-input" placeholder="Search by title, code, location..." value="{{ request('search') }}">
            </div>
            <div>
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-1.5">Type</label>
                <select name="type" class="glass-input">
                    <option value="">All Types</option>
                    <option value="House" {{ request('type') === 'House' ? 'selected' : '' }}>House</option>
                    <option value="Apartment" {{ request('type') === 'Apartment' ? 'selected' : '' }}>Apartment</option>
                    <option value="Villa" {{ request('type') === 'Villa' ? 'selected' : '' }}>Villa</option>
                    <option value="Commercial Building" {{ request('type') === 'Commercial Building' ? 'selected' : '' }}>Commercial Building</option>
                    <option value="Land" {{ request('type') === 'Land' ? 'selected' : '' }}>Land</option>
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-1.5">Status</label>
                <select name="status" class="glass-input">
                    <option value="">All Status</option>
                    <option value="Available" {{ request('status') === 'Available' ? 'selected' : '' }}>Available</option>
                    <option value="Sold" {{ request('status') === 'Sold' ? 'selected' : '' }}>Sold</option>
                    <option value="Rented" {{ request('status') === 'Rented' ? 'selected' : '' }}>Rented</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <input type="number" name="price_min" class="glass-input" placeholder="Min RWF" value="{{ request('price_min') }}">
                <input type="number" name="price_max" class="glass-input" placeholder="Max RWF" value="{{ request('price_max') }}">
                <button type="submit" class="btn-primary-premium px-4 h-[42px]"><i class="bi bi-funnel"></i></button>
            </div>
        </form>
    </div>

    <!-- Properties Table -->
    <div class="table-wrap" data-aos="fade-up" data-aos-delay="100">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr>
                        <th>Property</th>
                        <th class="hidden md:table-cell">Type</th>
                        <th>Price</th>
                        <th class="hidden lg:table-cell">Location</th>
                        <th>Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($properties as $property)
                    <tr>
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl flex-shrink-0 overflow-hidden bg-gray-100 dark:bg-gray-700">
                                    <img src="{{ $property->primary_image }}" alt="{{ $property->title }}" class="w-full h-full object-cover" onerror="this.src='{{ asset('images/no-image.svg') }}'">
                                </div>
                                <div class="min-w-0">
                                    <a href="{{ route('properties.show', $property) }}" class="text-sm font-semibold text-gray-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400 transition-colors truncate block">
                                        {{ $property->title }}
                                    </a>
                                    <span class="text-[11px] font-mono text-gray-400 dark:text-gray-500">{{ $property->property_code }}</span>
                                    <span class="text-[11px] text-gray-400 dark:text-gray-500 md:hidden">
                                        {{ $property->location }}
                                    </span>
                                </div>
                            </div>
                        </td>
                        <td class="hidden md:table-cell">
                            <span class="badge-premium bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300">{{ $property->type }}</span>
                        </td>
                        <td>
                            <span class="text-sm font-bold text-blue-600 dark:text-blue-400">{{ $property->formatted_price }}</span>
                            <br class="hidden">
                            <span class="text-[10px] text-gray-400 dark:text-gray-500">{{ $property->bedrooms ?? 0 }} bed · {{ $property->size ?? 0 }} sqm</span>
                        </td>
                        <td class="hidden lg:table-cell text-sm text-gray-600 dark:text-gray-400">
                            <i class="bi bi-geo-alt text-gray-400"></i> {{ $property->location }}
                        </td>
                        <td>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] font-semibold
                                {{ $property->status === 'Available' ? 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-300' : '' }}
                                {{ $property->status === 'Sold' ? 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300' : '' }}
                                {{ $property->status === 'Rented' ? 'bg-cyan-50 dark:bg-cyan-500/10 text-cyan-700 dark:text-cyan-300' : '' }}">
                                <span class="w-1.5 h-1.5 rounded-full
                                    {{ $property->status === 'Available' ? 'bg-emerald-500' : '' }}
                                    {{ $property->status === 'Sold' ? 'bg-gray-400' : '' }}
                                    {{ $property->status === 'Rented' ? 'bg-cyan-500' : '' }}">
                                </span>
                                {{ $property->status }}
                            </span>
                        </td>
                        <td>
                            <div class="flex items-center justify-end gap-1">
                                <a href="{{ route('properties.show', $property) }}" class="p-2 rounded-lg text-gray-400 hover:text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-500/10 transition-all" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('properties.edit', $property) }}" class="p-2 rounded-lg text-gray-400 hover:text-amber-600 hover:bg-amber-50 dark:hover:bg-amber-500/10 transition-all" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('properties.destroy', $property) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="button" class="p-2 rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-500/10 transition-all" title="Delete" onclick="confirmDelete(event, 'Delete this property permanently?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <div class="empty-state-icon"><i class="bi bi-building"></i></div>
                                <p class="text-base font-semibold text-gray-900 dark:text-white mb-1">No properties found</p>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                                    @if(request()->anyFilled(['search', 'type', 'status', 'price_min', 'price_max']))
                                        Try adjusting your search filters
                                    @else
                                        Get started by adding your first property
                                    @endif
                                </p>
                                @if(request()->anyFilled(['search', 'type', 'status', 'price_min', 'price_max']))
                                    <a href="{{ route('properties.index') }}" class="btn-ghost-premium">Clear Filters</a>
                                @else
                                    <a href="{{ route('properties.create') }}" class="btn-primary-premium"><i class="bi bi-plus-lg"></i> Add Property</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($properties, 'links'))
        <div class="px-4 py-3 border-t border-gray-100 dark:border-gray-700/50 flex justify-end">
            {{ $properties->links() }}
        </div>
        @endif
    </div>
    @endsection
</x-app-layout>
