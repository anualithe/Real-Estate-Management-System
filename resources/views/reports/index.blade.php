<x-app-layout>
    @section('page-title', 'Reports')
    @section('breadcrumbs')
        <li><span class="text-white/30 mx-1.5">/</span></li>
        <li class="text-white/50">Reports</li>
    @endsection

    @section('content')
    <div data-aos="fade-up">
        <p class="text-white/40 text-sm">Analyze and export your business data</p>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-6 mt-6">
        <!-- Property Reports -->
        <div class="glass-card p-6 text-center" data-aos="fade-up" data-aos-delay="50">
            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-500/20 to-cyan-500/20 flex items-center justify-center mx-auto mb-4">
                <i class="bi bi-building text-2xl text-blue-400"></i>
            </div>
            <h4 class="text-lg font-bold text-white mb-2">Property Reports</h4>
            <p class="text-sm text-white/50 mb-4">View and export reports on property status and types.</p>
            <a href="{{ route('reports.properties') }}" class="btn-accent text-sm w-full py-2.5">
                <i class="bi bi-eye"></i> View Report
            </a>
        </div>

        <!-- Client Reports -->
        <div class="glass-card p-6 text-center" data-aos="fade-up" data-aos-delay="100">
            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-emerald-500/20 to-teal-500/20 flex items-center justify-center mx-auto mb-4">
                <i class="bi bi-people text-2xl text-emerald-400"></i>
            </div>
            <h4 class="text-lg font-bold text-white mb-2">Client Reports</h4>
            <p class="text-sm text-white/50 mb-4">View registered and active clients with transaction history.</p>
            <a href="{{ route('reports.clients') }}" class="btn-accent text-sm w-full py-2.5">
                <i class="bi bi-eye"></i> View Report
            </a>
        </div>

        <!-- Sales Reports -->
        <div class="glass-card p-6 text-center" data-aos="fade-up" data-aos-delay="150">
            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-emerald-500/20 to-green-500/20 flex items-center justify-center mx-auto mb-4">
                <i class="bi bi-cash-coin text-2xl text-emerald-400"></i>
            </div>
            <h4 class="text-lg font-bold text-white mb-2">Sales Reports</h4>
            <p class="text-sm text-white/50 mb-4">Track daily, monthly, and annual sales performance.</p>
            <a href="{{ route('reports.sales') }}" class="btn-accent text-sm w-full py-2.5">
                <i class="bi bi-eye"></i> View Report
            </a>
        </div>

        <!-- Rental Reports -->
        <div class="glass-card p-6 text-center" data-aos="fade-up" data-aos-delay="200">
            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-amber-500/20 to-yellow-500/20 flex items-center justify-center mx-auto mb-4">
                <i class="bi bi-house-check text-2xl text-amber-400"></i>
            </div>
            <h4 class="text-lg font-bold text-white mb-2">Rental Reports</h4>
            <p class="text-sm text-white/50 mb-4">Monitor rental transactions across different periods.</p>
            <a href="{{ route('reports.rentals') }}" class="btn-accent text-sm w-full py-2.5">
                <i class="bi bi-eye"></i> View Report
            </a>
        </div>

        <!-- Revenue Reports -->
        <div class="glass-card p-6 text-center" data-aos="fade-up" data-aos-delay="250">
            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-500/20 to-indigo-500/20 flex items-center justify-center mx-auto mb-4">
                <i class="bi bi-graph-up-arrow text-2xl text-blue-400"></i>
            </div>
            <h4 class="text-lg font-bold text-white mb-2">Revenue Reports</h4>
            <p class="text-sm text-white/50 mb-4">Analyze revenue trends by month and year with charts.</p>
            <a href="{{ route('reports.revenue') }}" class="btn-accent text-sm w-full py-2.5">
                <i class="bi bi-eye"></i> View Report
            </a>
        </div>

        <!-- PDF & Excel Exports -->
        <div class="glass-card p-6 text-center" data-aos="fade-up" data-aos-delay="300">
            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-red-500/20 to-rose-500/20 flex items-center justify-center mx-auto mb-4">
                <i class="bi bi-file-earmark-pdf text-2xl text-red-400"></i>
            </div>
            <h4 class="text-lg font-bold text-white mb-2">PDF & Excel Exports</h4>
            <p class="text-sm text-white/50 mb-4">Download professional reports in PDF and Excel formats.</p>
            <div class="flex gap-2">
                <a href="{{ route('reports.export.properties.pdf') }}" class="btn-ghost-luxury text-sm flex-1 py-2.5">
                    <i class="bi bi-file-pdf text-red-400"></i> PDF
                </a>
                <a href="{{ route('reports.export.properties.excel') }}" class="btn-ghost-luxury text-sm flex-1 py-2.5">
                    <i class="bi bi-file-earmark-excel text-emerald-400"></i> Excel
                </a>
            </div>
        </div>
    </div>
    @endsection
</x-app-layout>
