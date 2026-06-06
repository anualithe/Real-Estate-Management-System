<x-app-layout>
    @section('page-title', 'Property Reports')
    @section('breadcrumbs')
        <li><a href="{{ route('reports.index') }}" class="link-accent">Reports</a></li>
        <li><span class="text-white/30 mx-1.5">/</span></li>
        <li class="text-white/50">Properties</li>
    @endsection

    @section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4" data-aos="fade-up">
        <div>
            <p class="text-white/40 text-sm">Analyze property status, types, and values</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('reports.export.properties.pdf', request()->query()) }}" class="btn-ghost-luxury text-sm px-4 py-2">
                <i class="bi bi-filetype-pdf text-red-400"></i> PDF
            </a>
            <a href="{{ route('reports.export.properties.excel', request()->query()) }}" class="btn-ghost-luxury text-sm px-4 py-2">
                <i class="bi bi-file-earmark-excel text-emerald-400"></i> Excel
            </a>
            <button onclick="window.print()" class="btn-ghost-luxury text-sm px-4 py-2">
                <i class="bi bi-printer"></i> Print
            </button>
        </div>
    </div>

    <!-- Filters -->
    <div class="filter-bar" data-aos="fade-up" data-aos-delay="50">
        <form method="GET" action="{{ route('reports.properties') }}" class="flex flex-wrap gap-3">
            <div class="w-48">
                <select name="status" class="glass-input text-sm">
                    <option value="" class="bg-luxury-dark">All Status</option>
                    <option value="Available" {{ request('status') === 'Available' ? 'selected' : '' }} class="bg-luxury-dark">Available</option>
                    <option value="Sold" {{ request('status') === 'Sold' ? 'selected' : '' }} class="bg-luxury-dark">Sold</option>
                    <option value="Rented" {{ request('status') === 'Rented' ? 'selected' : '' }} class="bg-luxury-dark">Rented</option>
                </select>
            </div>
            <div class="w-48">
                <select name="type" class="glass-input text-sm">
                    <option value="" class="bg-luxury-dark">All Types</option>
                    <option value="House" {{ request('type') === 'House' ? 'selected' : '' }} class="bg-luxury-dark">House</option>
                    <option value="Apartment" {{ request('type') === 'Apartment' ? 'selected' : '' }} class="bg-luxury-dark">Apartment</option>
                    <option value="Villa" {{ request('type') === 'Villa' ? 'selected' : '' }} class="bg-luxury-dark">Villa</option>
                    <option value="Commercial Building" {{ request('type') === 'Commercial Building' ? 'selected' : '' }} class="bg-luxury-dark">Commercial Building</option>
                    <option value="Land" {{ request('type') === 'Land' ? 'selected' : '' }} class="bg-luxury-dark">Land</option>
                </select>
            </div>
            <button type="submit" class="btn-accent text-sm px-5 py-2.5">
                <i class="bi bi-funnel"></i> Filter
            </button>
        </form>
    </div>

    <!-- Table -->
    <div class="table-wrap" data-aos="fade-up" data-aos-delay="100">
        <div class="overflow-x-auto">
            <table class="datatable-report">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Price</th>
                        <th>Location</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($properties as $property)
                    <tr>
                        <td><span class="badge-luxury bg-accent/10 text-accent-light border border-accent/20">{{ $property->property_code }}</span></td>
                        <td class="text-white font-medium">{{ $property->title }}</td>
                        <td class="text-white/50">{{ $property->type }}</td>
                        <td class="text-accent-light font-bold">{{ $property->formatted_price }}</td>
                        <td class="text-white/50">{{ $property->location }}</td>
                        <td>
                            <span class="badge-luxury {{ $property->status === 'Available' ? 'badge-available' : ($property->status === 'Sold' ? 'badge-sold' : 'badge-rented') }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $property->status === 'Available' ? 'bg-emerald-500' : ($property->status === 'Sold' ? 'bg-white/30' : 'bg-cyan-500') }}"></span>
                                {{ $property->status }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <div class="empty-state-icon"><i class="bi bi-building"></i></div>
                                <p class="text-white font-medium mb-1">No properties found</p>
                                <p class="text-white/40 text-sm">Try adjusting your filters</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endsection
</x-app-layout>
