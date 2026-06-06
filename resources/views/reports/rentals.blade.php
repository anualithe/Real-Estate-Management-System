<x-app-layout>
    @section('page-title', 'Rental Reports')
    @section('breadcrumbs')
        <li><a href="{{ route('reports.index') }}" class="link-accent">Reports</a></li>
        <li><span class="text-white/30 mx-1.5">/</span></li>
        <li class="text-white/50">Rentals</li>
    @endsection

    @section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4" data-aos="fade-up">
        <div>
            <p class="text-white/40 text-sm">Monitor rental transactions and performance</p>
        </div>
        <button onclick="window.print()" class="btn-ghost-luxury text-sm px-4 py-2">
            <i class="bi bi-printer"></i> Print
        </button>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 lg:gap-6" data-aos="fade-up" data-aos-delay="50">
        <div class="stat-card">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-cyan-500/10 flex items-center justify-center text-cyan-400 text-xl">
                    <i class="bi bi-cash-stack"></i>
                </div>
            </div>
            <div class="text-2xl lg:text-3xl font-extrabold text-white truncate">RWF {{ number_format($totalRentalsAmount, 0, '.', ',') }}</div>
            <p class="text-sm text-white/40 mt-1">Total Rental Amount</p>
        </div>
        <div class="stat-card">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-accent/10 flex items-center justify-center text-accent-light text-xl">
                    <i class="bi bi-house-check"></i>
                </div>
            </div>
            <div class="text-3xl font-extrabold text-white">{{ $totalRentalsCount }}</div>
            <p class="text-sm text-white/40 mt-1">Total Rental Count</p>
        </div>
        <div class="stat-card">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-gold/10 flex items-center justify-center text-gold text-xl">
                    <i class="bi bi-calendar-week"></i>
                </div>
            </div>
            <div class="text-xl lg:text-2xl font-extrabold text-white capitalize">{{ $period }}</div>
            <p class="text-sm text-white/40 mt-1">Report Period</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="filter-bar" data-aos="fade-up" data-aos-delay="50">
        <form method="GET" action="{{ route('reports.rentals') }}" class="flex flex-wrap gap-3">
            <div class="w-48">
                <select name="period" class="glass-input text-sm">
                    <option value="daily" {{ $period === 'daily' ? 'selected' : '' }} class="bg-luxury-dark">Daily</option>
                    <option value="monthly" {{ $period === 'monthly' ? 'selected' : '' }} class="bg-luxury-dark">Monthly</option>
                    <option value="annual" {{ $period === 'annual' ? 'selected' : '' }} class="bg-luxury-dark">Annual</option>
                </select>
            </div>
            <button type="submit" class="btn-accent text-sm px-5 py-2.5">
                <i class="bi bi-funnel"></i> Apply
            </button>
        </form>
    </div>

    <!-- Table -->
    <div class="table-wrap" data-aos="fade-up" data-aos-delay="100">
        <div class="overflow-x-auto">
            <table>
                <thead>
                    <tr>
                        <th>Period</th>
                        <th>Rental Count</th>
                        <th>Total Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rentals as $rental)
                    <tr>
                        <td class="text-white font-semibold">{{ $rental->period }}</td>
                        <td><span class="badge-luxury bg-cyan-500/10 text-cyan-400 border border-cyan-500/20">{{ $rental->total_count }}</span></td>
                        <td class="text-accent-light font-bold">RWF {{ number_format($rental->total_amount, 0, '.', ',') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3">
                            <div class="empty-state">
                                <div class="empty-state-icon"><i class="bi bi-inbox"></i></div>
                                <p class="text-white font-medium mb-1">No rental data found</p>
                                <p class="text-white/40 text-sm">Try a different period</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="bg-cyan-500/5">
                        <th class="px-4 py-3.5 text-left text-sm font-bold text-white">Total</th>
                        <th class="px-4 py-3.5 text-left text-sm font-bold text-white">{{ $totalRentalsCount }}</th>
                        <th class="px-4 py-3.5 text-left text-sm font-bold text-accent-light">RWF {{ number_format($totalRentalsAmount, 0, '.', ',') }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
    @endsection
</x-app-layout>
