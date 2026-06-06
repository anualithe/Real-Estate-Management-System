<x-app-layout>
    @section('page-title', 'Client Reports')
    @section('breadcrumbs')
        <li><a href="{{ route('reports.index') }}" class="link-accent">Reports</a></li>
        <li><span class="text-white/30 mx-1.5">/</span></li>
        <li class="text-white/50">Clients</li>
    @endsection

    @section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4" data-aos="fade-up">
        <div>
            <p class="text-white/40 text-sm">Client demographics and engagement analytics</p>
        </div>
        <button onclick="window.print()" class="btn-ghost-luxury text-sm px-4 py-2">
            <i class="bi bi-printer"></i> Print
        </button>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 lg:gap-6" data-aos="fade-up" data-aos-delay="50">
        <div class="stat-card">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-accent/10 flex items-center justify-center text-accent-light text-xl">
                    <i class="bi bi-people"></i>
                </div>
            </div>
            <div class="text-3xl font-extrabold text-white">{{ $clients->count() }}</div>
            <p class="text-sm text-white/40 mt-1">Total Clients</p>
        </div>
        <div class="stat-card">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-emerald-500/10 flex items-center justify-center text-emerald-400 text-xl">
                    <i class="bi bi-person-check"></i>
                </div>
            </div>
            <div class="text-3xl font-extrabold text-white">{{ $clients->where('transactions_count', '>', 0)->count() }}</div>
            <p class="text-sm text-white/40 mt-1">Active Clients</p>
        </div>
        <div class="stat-card">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-gold/10 flex items-center justify-center text-gold text-xl">
                    <i class="bi bi-arrow-left-right"></i>
                </div>
            </div>
            <div class="text-3xl font-extrabold text-white">{{ $clients->sum('transactions_count') }}</div>
            <p class="text-sm text-white/40 mt-1">Total Transactions</p>
        </div>
    </div>

    <!-- Filter -->
    <div class="filter-bar" data-aos="fade-up" data-aos-delay="50">
        <form method="GET" action="{{ route('reports.clients') }}" class="flex flex-wrap items-center gap-3">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="active_only" value="1" class="w-4 h-4 rounded bg-white/5 border-white/10 text-accent focus:ring-accent/30" id="activeOnly" {{ request('active_only') ? 'checked' : '' }}>
                <span class="text-sm text-white/60">Show only active clients (with transactions)</span>
            </label>
            <button type="submit" class="btn-accent text-sm px-5 py-2.5">
                <i class="bi bi-funnel"></i> Apply
            </button>
        </form>
    </div>

    <!-- Table -->
    <div class="table-wrap" data-aos="fade-up" data-aos-delay="100">
        <div class="overflow-x-auto">
            <table class="datatable-report">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Preferred Type</th>
                        <th>Budget</th>
                        <th>Transactions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clients as $client)
                    <tr>
                        <td class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-emerald-500 to-teal-500 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                                {{ substr($client->name, 0, 2) }}
                            </div>
                            <span class="text-white font-medium">{{ $client->name }}</span>
                        </td>
                        <td class="text-white/50">{{ $client->email }}</td>
                        <td class="text-white/50">{{ $client->phone }}</td>
                        <td class="text-white/50">{{ $client->preferred_property_type ?? 'Any' }}</td>
                        <td class="text-accent-light font-semibold">{{ $client->formatted_budget }}</td>
                        <td><span class="badge-luxury bg-accent/10 text-accent-light border border-accent/20">{{ $client->transactions_count }}</span></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <div class="empty-state-icon"><i class="bi bi-people"></i></div>
                                <p class="text-white font-medium mb-1">No clients found</p>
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
