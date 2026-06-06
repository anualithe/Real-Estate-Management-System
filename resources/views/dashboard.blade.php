@php use Illuminate\Support\Facades\DB; @endphp

<x-app-layout>
    @section('page-title', 'Dashboard')
    @section('breadcrumbs')
        <li class="breadcrumb-item active text-gray-500 dark:text-gray-400">Dashboard</li>
    @endsection

    @section('content')
    <!-- Skeleton loader shown during page load -->
    <div id="pageSkeleton" class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">
            @for($i = 0; $i < 4; $i++)
            <div class="glass-card p-6">
                <div class="skeleton h-12 w-12 rounded-xl mb-4"></div>
                <div class="skeleton h-8 w-24 mb-2"></div>
                <div class="skeleton h-4 w-32"></div>
            </div>
            @endfor
        </div>
    </div>

    <!-- Real Content -->
    <div id="dashboardContent" style="display: none;">
        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6" data-aos="fade-up" data-aos-duration="600">
            <!-- Properties Card -->
            <div class="stat-card" style="--stat-color: #2563EB;">
                <div class="flex items-start justify-between mb-4">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 dark:bg-blue-500/10 flex items-center justify-center text-blue-600 dark:text-blue-400 text-xl">
                        <i class="bi bi-building"></i>
                    </div>
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-500 px-2 py-1 rounded-lg bg-gray-50 dark:bg-gray-800">Total</span>
                </div>
                <div class="text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">
                    <span class="count-up" data-target="{{ $totalProperties }}">0</span>
                </div>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Total Properties</p>
                <div class="flex items-center gap-2 mt-3 pt-3 border-t border-gray-100 dark:border-gray-700/50">
                    <span class="inline-flex items-center gap-1 text-[11px] font-medium text-emerald-600 dark:text-emerald-400">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        {{ $availableProperties }} Available
                    </span>
                    <span class="inline-flex items-center gap-1 text-[11px] font-medium text-gray-500 dark:text-gray-400">
                        <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                        {{ $soldProperties }} Sold
                    </span>
                    <span class="inline-flex items-center gap-1 text-[11px] font-medium text-cyan-600 dark:text-cyan-400">
                        <span class="w-1.5 h-1.5 rounded-full bg-cyan-500"></span>
                        {{ $rentedProperties }} Rented
                    </span>
                </div>
            </div>

            <!-- Clients Card -->
            <div class="stat-card" style="--stat-color: #10B981;">
                <div class="flex items-start justify-between mb-4">
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 dark:bg-emerald-500/10 flex items-center justify-center text-emerald-600 dark:text-emerald-400 text-xl">
                        <i class="bi bi-people"></i>
                    </div>
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-500 px-2 py-1 rounded-lg bg-gray-50 dark:bg-gray-800">Clients</span>
                </div>
                <div class="text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">
                    <span class="count-up" data-target="{{ $totalClients }}">0</span>
                </div>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Total Clients</p>
                <div class="flex items-center gap-2 mt-3 pt-3 border-t border-gray-100 dark:border-gray-700/50">
                    <span class="inline-flex items-center gap-1 text-[11px] font-medium text-emerald-600 dark:text-emerald-400">
                        <i class="bi bi-arrow-up text-[10px]"></i> Registered
                    </span>
                </div>
            </div>

            <!-- Revenue Card -->
            <div class="stat-card" style="--stat-color: #F59E0B;">
                <div class="flex items-start justify-between mb-4">
                    <div class="w-12 h-12 rounded-xl bg-amber-50 dark:bg-amber-500/10 flex items-center justify-center text-amber-600 dark:text-amber-400 text-xl">
                        <i class="bi bi-cash-coin"></i>
                    </div>
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-500 px-2 py-1 rounded-lg bg-gray-50 dark:bg-gray-800">Revenue</span>
                </div>
                <div class="text-2xl lg:text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight truncate">
                    RWF <span class="count-up" data-target="{{ $totalRevenue }}">{{ number_format($totalRevenue, 0, '.', ',') }}</span>
                </div>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Total Revenue</p>
                <div class="flex items-center gap-2 mt-3 pt-3 border-t border-gray-100 dark:border-gray-700/50">
                    <span class="inline-flex items-center gap-1 text-[11px] font-medium text-emerald-600 dark:text-emerald-400">
                        {{ $totalSales }} Sales
                    </span>
                    <span class="inline-flex items-center gap-1 text-[11px] font-medium text-cyan-600 dark:text-cyan-400">
                        {{ $totalRentals }} Rentals
                    </span>
                </div>
            </div>

            <!-- Processed Card -->
            <div class="stat-card" style="--stat-color: #EF4444;">
                <div class="flex items-start justify-between mb-4">
                    <div class="w-12 h-12 rounded-xl bg-red-50 dark:bg-red-500/10 flex items-center justify-center text-red-600 dark:text-red-400 text-xl">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-500 px-2 py-1 rounded-lg bg-gray-50 dark:bg-gray-800">Processed</span>
                </div>
                <div class="text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">
                    <span class="count-up" data-target="{{ $soldProperties + $rentedProperties }}">0</span>
                </div>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Processed Properties</p>
                <div class="flex items-center gap-2 mt-3 pt-3 border-t border-gray-100 dark:border-gray-700/50">
                    <span class="inline-flex items-center gap-1 text-[11px] font-medium text-gray-600 dark:text-gray-400">
                        <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                        {{ $soldProperties }} Sold
                    </span>
                    <span class="inline-flex items-center gap-1 text-[11px] font-medium text-cyan-600 dark:text-cyan-400">
                        <span class="w-1.5 h-1.5 rounded-full bg-cyan-500"></span>
                        {{ $rentedProperties }} Rented
                    </span>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 lg:gap-6">
            <!-- Sales & Rentals Chart (spans 2 cols) -->
            <div class="lg:col-span-2 glass-card p-4 lg:p-6" data-aos="fade-up" data-aos-delay="100">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-base font-bold text-gray-900 dark:text-white">Monthly Overview</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Sales & Rentals — Last 12 Months</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg bg-gray-100 dark:bg-gray-800 text-[10px] font-semibold text-gray-500">12 Months</span>
                </div>
                <div class="relative" style="height: 280px;">
                    <canvas id="monthlyChart"></canvas>
                </div>
            </div>

            <!-- Properties by Type -->
            <div class="glass-card p-4 lg:p-6" data-aos="fade-up" data-aos-delay="200">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-base font-bold text-gray-900 dark:text-white">Property Types</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Distribution</p>
                    </div>
                </div>
                <div class="relative" style="height: 280px;">
                    <canvas id="typeChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Second Row -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 lg:gap-6">
            <!-- Revenue Trend -->
            <div class="glass-card p-4 lg:p-6" data-aos="fade-up" data-aos-delay="150">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-base font-bold text-gray-900 dark:text-white">Revenue Trend</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Monthly revenue — Last 12 Months</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg bg-emerald-50 dark:bg-emerald-500/10 text-[11px] font-semibold text-emerald-600 dark:text-emerald-400">
                        RWF {{ number_format($totalRevenue, 0, '.', ',') }}
                    </span>
                </div>
                <div class="relative" style="height: 240px;">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>

            <!-- Recent Transactions -->
            <div class="glass-card overflow-hidden" data-aos="fade-up" data-aos-delay="200">
                <div class="flex items-center justify-between p-4 lg:p-6 border-b border-gray-100 dark:border-gray-700/50">
                    <div>
                        <h3 class="text-base font-bold text-gray-900 dark:text-white">Recent Transactions</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Latest 10 transactions</p>
                    </div>
                    <a href="{{ route('transactions.index') }}" class="text-xs font-semibold text-blue-600 dark:text-blue-400 hover:text-blue-700 transition-colors">View All →</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-50 dark:border-gray-800">
                                <th class="px-4 py-3 text-left text-[10px] font-semibold uppercase tracking-wider text-gray-500">Property</th>
                                <th class="px-4 py-3 text-left text-[10px] font-semibold uppercase tracking-wider text-gray-500">Client</th>
                                <th class="px-4 py-3 text-left text-[10px] font-semibold uppercase tracking-wider text-gray-500">Type</th>
                                <th class="px-4 py-3 text-right text-[10px] font-semibold uppercase tracking-wider text-gray-500">Amount</th>
                                <th class="px-4 py-3 text-center text-[10px] font-semibold uppercase tracking-wider text-gray-500">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentTransactions as $transaction)
                            <tr class="border-b border-gray-50 dark:border-gray-800 hover:bg-blue-50/30 dark:hover:bg-blue-500/5 transition-colors">
                                <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-white">{{ Str::limit($transaction->property->title ?? 'N/A', 20) }}</td>
                                <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">{{ $transaction->client->name ?? 'N/A' }}</td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-semibold {{ $transaction->transaction_type === 'Sale' ? 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-300' : 'bg-cyan-50 dark:bg-cyan-500/10 text-cyan-700 dark:text-cyan-300' }}">
                                        {{ $transaction->transaction_type }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-sm font-bold text-right text-gray-900 dark:text-white">{{ $transaction->formatted_amount }}</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md text-[10px] font-semibold {{ $transaction->payment_status === 'Paid' ? 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-300' : 'bg-amber-50 dark:bg-amber-500/10 text-amber-700 dark:text-amber-300' }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $transaction->payment_status === 'Paid' ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                        {{ $transaction->payment_status }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="empty-state">
                                    <div class="empty-state-icon"><i class="bi bi-inbox"></i></div>
                                    <p class="text-sm font-medium text-gray-900 dark:text-white mb-1">No transactions yet</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Transactions will appear here once created</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 lg:gap-6" data-aos="fade-up" data-aos-delay="250">
            <!-- Recent Properties -->
            <div class="glass-card overflow-hidden">
                <div class="flex items-center justify-between p-4 lg:p-6 border-b border-gray-100 dark:border-gray-700/50">
                    <div>
                        <h3 class="text-base font-bold text-gray-900 dark:text-white">Recent Properties</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Latest 5 added</p>
                    </div>
                    <a href="{{ route('properties.index') }}" class="text-xs font-semibold text-blue-600 dark:text-blue-400 hover:text-blue-700 transition-colors">View All →</a>
                </div>
                <div class="divide-y divide-gray-50 dark:divide-gray-800">
                    @forelse($recentProperties as $property)
                    <div class="flex items-center justify-between px-4 lg:px-6 py-3.5 hover:bg-blue-50/30 dark:hover:bg-blue-500/5 transition-colors">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-cyan-500 flex items-center justify-center text-white text-sm font-bold flex-shrink-0">
                                {{ substr($property->title, 0, 1) }}
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-gray-900 dark:text-white truncate">{{ Str::limit($property->title, 28) }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 truncate"><i class="bi bi-geo-alt"></i> {{ $property->location }}</p>
                            </div>
                        </div>
                        <div class="text-right flex-shrink-0 ml-3">
                            <p class="text-sm font-bold text-blue-600 dark:text-blue-400">{{ $property->formatted_price }}</p>
                            <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-semibold {{ $property->status === 'Available' ? 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700' : ($property->status === 'Sold' ? 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300' : 'bg-cyan-50 dark:bg-cyan-500/10 text-cyan-700') }}">
                                <span class="w-1 h-1 rounded-full {{ $property->status === 'Available' ? 'bg-emerald-500' : ($property->status === 'Sold' ? 'bg-gray-400' : 'bg-cyan-500') }}"></span>
                                {{ $property->status }}
                            </span>
                        </div>
                    </div>
                    @empty
                    <div class="empty-state py-8">
                        <div class="empty-state-icon"><i class="bi bi-building"></i></div>
                        <p class="text-sm font-medium text-gray-900 dark:text-white mb-1">No properties yet</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Create your first property listing</p>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Recent Clients -->
            <div class="glass-card overflow-hidden">
                <div class="flex items-center justify-between p-4 lg:p-6 border-b border-gray-100 dark:border-gray-700/50">
                    <div>
                        <h3 class="text-base font-bold text-gray-900 dark:text-white">Recent Clients</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Latest 5 registered</p>
                    </div>
                    <a href="{{ route('clients.index') }}" class="text-xs font-semibold text-blue-600 dark:text-blue-400 hover:text-blue-700 transition-colors">View All →</a>
                </div>
                <div class="divide-y divide-gray-50 dark:divide-gray-800">
                    @forelse($recentClients as $client)
                    <div class="flex items-center justify-between px-4 lg:px-6 py-3.5 hover:bg-blue-50/30 dark:hover:bg-blue-500/5 transition-colors">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-500 flex items-center justify-center text-white text-sm font-bold flex-shrink-0">
                                {{ substr($client->name, 0, 1) }}
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-gray-900 dark:text-white truncate">{{ $client->name }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ $client->email }} @if($client->phone) · {{ $client->phone }} @endif</p>
                            </div>
                        </div>
                        @if($client->budget)
                        <div class="text-right flex-shrink-0 ml-3">
                            <p class="text-xs text-gray-500 dark:text-gray-400">Budget</p>
                            <p class="text-sm font-semibold text-emerald-600 dark:text-emerald-400">{{ $client->formatted_budget }}</p>
                        </div>
                        @endif
                    </div>
                    @empty
                    <div class="empty-state py-8">
                        <div class="empty-state-icon"><i class="bi bi-people"></i></div>
                        <p class="text-sm font-medium text-gray-900 dark:text-white mb-1">No clients yet</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Register your first client</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
    @endsection

    @push('scripts')
    <script>
        // Hide skeleton, show real content
        setTimeout(() => {
            document.getElementById('pageSkeleton').style.display = 'none';
            document.getElementById('dashboardContent').style.display = 'block';
            AOS.refresh();
        }, 600);

        // Monthly Sales & Rentals Chart
        const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        const salesData = new Array(12).fill(0);
        const rentalData = new Array(12).fill(0);

        @foreach($monthlySales as $sale)
            salesData[{{ $sale->month - 1 }}] = {{ $sale->total ?? 0 }};
        @endforeach
        @foreach($monthlyRentals as $rental)
            rentalData[{{ $rental->month - 1 }}] = {{ $rental->total ?? 0 }};
        @endforeach

        new Chart(monthlyCtx, {
            type: 'bar',
            data: {
                labels: months,
                datasets: [
                    {
                        label: 'Sales',
                        data: salesData,
                        backgroundColor: 'rgba(37, 99, 235, 0.8)',
                        borderColor: 'rgba(37, 99, 235, 1)',
                        borderWidth: 2,
                        borderRadius: 6,
                        borderSkipped: false,
                    },
                    {
                        label: 'Rentals',
                        data: rentalData,
                        backgroundColor: 'rgba(16, 185, 129, 0.8)',
                        borderColor: 'rgba(16, 185, 129, 1)',
                        borderWidth: 2,
                        borderRadius: 6,
                        borderSkipped: false,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: { duration: 1000, easing: 'easeOutQuart' },
                plugins: {
                    legend: {
                        position: 'top',
                        labels: { usePointStyle: true, padding: 16, font: { size: 11 } }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { drawBorder: false, color: 'rgba(0,0,0,0.04)' },
                        ticks: {
                            font: { size: 10 },
                            callback: function(value) { return 'RWF ' + (value / 1000000).toFixed(1) + 'M'; }
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 10 } }
                    }
                }
            }
        });

        // Properties by Type - Doughnut
        const typeCtx = document.getElementById('typeChart').getContext('2d');
        const typeLabels = []; const typeCounts = [];
        const typeColors = ['#2563EB', '#0EA5E9', '#10B981', '#F59E0B', '#EF4444'];

        @foreach($propertiesByType as $item)
            typeLabels.push('{{ $item->type }}');
            typeCounts.push({{ $item->count }});
        @endforeach

        new Chart(typeCtx, {
            type: 'doughnut',
            data: {
                labels: typeLabels,
                datasets: [{
                    data: typeCounts,
                    backgroundColor: typeColors.map(c => c + 'CC'),
                    borderColor: typeColors,
                    borderWidth: 3,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: { duration: 1000, easing: 'easeOutQuart', animateRotate: true },
                cutout: '72%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { padding: 12, usePointStyle: true, font: { size: 10 } }
                    }
                }
            }
        });

        // Revenue Line Chart
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        const revenueData = new Array(12).fill(0);

        @foreach($monthlyRevenue as $rev)
            revenueData[{{ $rev->month - 1 }}] = {{ $rev->total ?? 0 }};
        @endforeach

        new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: months,
                datasets: [{
                    label: 'Revenue',
                    data: revenueData,
                    borderColor: '#2563EB',
                    backgroundColor: function(ctx) {
                        const g = ctx.chart.ctx.createLinearGradient(0, 0, 0, 240);
                        g.addColorStop(0, 'rgba(37, 99, 235, 0.15)');
                        g.addColorStop(1, 'rgba(37, 99, 235, 0)');
                        return g;
                    },
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#2563EB',
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    borderWidth: 3,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: { duration: 1200, easing: 'easeOutQuart' },
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { drawBorder: false, color: 'rgba(0,0,0,0.04)' },
                        ticks: {
                            font: { size: 10 },
                            callback: function(value) { return 'RWF ' + (value / 1000000).toFixed(1) + 'M'; }
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 10 } }
                    }
                }
            }
        });
    </script>
    @endpush
</x-app-layout>
