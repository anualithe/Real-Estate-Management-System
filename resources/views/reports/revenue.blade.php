<x-app-layout>
    @section('page-title', 'Revenue Reports')
    @section('breadcrumbs')
        <li><a href="{{ route('reports.index') }}" class="link-accent">Reports</a></li>
        <li><span class="text-white/30 mx-1.5">/</span></li>
        <li class="text-white/50">Revenue</li>
    @endsection

    @section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4" data-aos="fade-up">
        <div>
            <p class="text-white/40 text-sm">Revenue analysis and monthly breakdown</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('reports.export.revenue.pdf', ['year' => $year]) }}" class="btn-ghost-luxury text-sm px-4 py-2">
                <i class="bi bi-filetype-pdf text-red-400"></i> PDF
            </a>
            <a href="{{ route('reports.export.revenue.excel', ['year' => $year]) }}" class="btn-ghost-luxury text-sm px-4 py-2">
                <i class="bi bi-file-earmark-excel text-emerald-400"></i> Excel
            </a>
            <button onclick="window.print()" class="btn-ghost-luxury text-sm px-4 py-2">
                <i class="bi bi-printer"></i> Print
            </button>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 lg:gap-6" data-aos="fade-up" data-aos-delay="50">
        <div class="stat-card">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-accent/10 flex items-center justify-center text-accent-light text-xl">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
            </div>
            <div class="text-2xl lg:text-3xl font-extrabold text-white truncate">RWF {{ number_format($totalRevenue, 0, '.', ',') }}</div>
            <p class="text-sm text-white/40 mt-1">Total Revenue ({{ $year }})</p>
        </div>
        <div class="stat-card">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-gold/10 flex items-center justify-center text-gold text-xl">
                    <i class="bi bi-arrow-left-right"></i>
                </div>
            </div>
            <div class="text-3xl font-extrabold text-white">{{ $monthlyRevenue->sum('count') }}</div>
            <p class="text-sm text-white/40 mt-1">Total Transactions</p>
        </div>
        <div class="stat-card">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-emerald-500/10 flex items-center justify-center text-emerald-400 text-xl">
                    <i class="bi bi-calculator"></i>
                </div>
            </div>
            <div class="text-2xl lg:text-3xl font-extrabold text-white truncate">
                {{ $monthlyRevenue->avg('total') ? 'RWF ' . number_format($monthlyRevenue->avg('total'), 0, '.', ',') : 'N/A' }}
            </div>
            <p class="text-sm text-white/40 mt-1">Monthly Average</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="filter-bar" data-aos="fade-up" data-aos-delay="50">
        <form method="GET" action="{{ route('reports.revenue') }}" class="flex flex-wrap gap-3">
            <div class="w-48">
                <select name="year" class="glass-input text-sm">
                    @foreach($yearlyRevenue as $yr)
                        <option value="{{ $yr->year }}" {{ $year == $yr->year ? 'selected' : '' }} class="bg-luxury-dark">{{ $yr->year }}</option>
                    @endforeach
                    <option value="{{ date('Y') }}" {{ !$yearlyRevenue->contains('year', $year) && $year == date('Y') ? 'selected' : '' }} class="bg-luxury-dark">{{ date('Y') }}</option>
                </select>
            </div>
            <button type="submit" class="btn-accent text-sm px-5 py-2.5">
                <i class="bi bi-funnel"></i> Apply
            </button>
        </form>
    </div>

    <div class="grid lg:grid-cols-3 gap-6" data-aos="fade-up" data-aos-delay="100">
        <!-- Chart -->
        <div class="lg:col-span-2 glass-card p-6">
            <div class="flex items-center gap-2 mb-4">
                <div class="w-8 h-8 rounded-lg bg-accent/10 flex items-center justify-center text-accent-light">
                    <i class="bi bi-graph-up"></i>
                </div>
                <h4 class="text-sm font-bold text-white">Monthly Revenue — {{ $year }}</h4>
            </div>
            <div class="relative" style="height: 300px;">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <!-- Monthly Breakdown Table -->
        <div class="glass-card overflow-hidden">
            <div class="p-4 border-b border-white/5">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-white/5 flex items-center justify-center text-white/50">
                        <i class="bi bi-table"></i>
                    </div>
                    <h4 class="text-sm font-bold text-white">Monthly Breakdown</h4>
                </div>
            </div>
            <div class="overflow-y-auto max-h-[360px]">
                <table class="w-full">
                    <thead class="sticky top-0 bg-luxury-dark">
                        <tr>
                            <th class="px-4 py-3 text-left text-[10px] font-semibold uppercase tracking-wider text-white/40 border-b border-white/5">Month</th>
                            <th class="px-4 py-3 text-right text-[10px] font-semibold uppercase tracking-wider text-white/40 border-b border-white/5">Revenue</th>
                            <th class="px-4 py-3 text-center text-[10px] font-semibold uppercase tracking-wider text-white/40 border-b border-white/5">Count</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']; @endphp
                        @forelse($monthlyRevenue as $rev)
                        <tr class="border-b border-white/5 hover:bg-accent/5 transition-colors">
                            <td class="px-4 py-3 text-sm text-white font-medium">{{ $months[$rev->month - 1] }}</td>
                            <td class="px-4 py-3 text-sm text-accent-light font-bold text-right">RWF {{ number_format($rev->total, 0, '.', ',') }}</td>
                            <td class="px-4 py-3 text-center"><span class="badge-luxury bg-accent/10 text-accent-light border border-accent/20">{{ $rev->count }}</span></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3">
                                <div class="empty-state py-8">
                                    <div class="empty-state-icon"><i class="bi bi-inbox"></i></div>
                                    <p class="text-white font-medium mb-1">No data for {{ $year }}</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        const ctx = document.getElementById('revenueChart').getContext('2d');
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        const data = new Array(12).fill(0);

        @foreach($monthlyRevenue as $rev)
            data[{{ $rev->month - 1 }}] = {{ $rev->total ?? 0 }};
        @endforeach

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: months,
                datasets: [{
                    label: 'Revenue',
                    data: data,
                    backgroundColor: function(ctx) {
                        const g = ctx.chart.ctx.createLinearGradient(0, 0, 0, 300);
                        g.addColorStop(0, 'rgba(99, 102, 241, 0.6)');
                        g.addColorStop(1, 'rgba(99, 102, 241, 0.1)');
                        return g;
                    },
                    borderColor: '#6366F1',
                    borderWidth: 2,
                    borderRadius: 8,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: { duration: 1000, easing: 'easeOutQuart' },
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { drawBorder: false, color: 'rgba(255,255,255,0.04)' },
                        ticks: {
                            font: { size: 10 },
                            color: 'rgba(255,255,255,0.3)',
                            callback: function(value) {
                                return 'RWF ' + value.toLocaleString();
                            }
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: {
                            font: { size: 10 },
                            color: 'rgba(255,255,255,0.3)',
                        }
                    }
                }
            }
        });
    </script>
    @endpush
</x-app-layout>
