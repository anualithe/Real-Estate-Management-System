<x-app-layout>
    @section('page-title', 'Transaction #'.$transaction->trans_id)
    @section('breadcrumbs')
        <li><a href="{{ route('transactions.index') }}" class="link-accent">Transactions</a></li>
        <li><span class="text-white/30 mx-1.5">/</span></li>
        <li class="text-white/50">#{{ $transaction->trans_id }}</li>
    @endsection

    @section('content')
    <div class="grid lg:grid-cols-3 gap-6">
        <!-- Main Details -->
        <div class="lg:col-span-2 space-y-6" data-aos="fade-up">
            <div class="glass-card p-6 lg:p-8">
                <div class="flex items-center gap-3 mb-6 pb-6 border-b border-white/5">
                    <div class="w-12 h-12 rounded-xl bg-accent-gradient flex items-center justify-center text-white text-xl">
                        <i class="bi bi-receipt"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-white">Transaction Details</h3>
                        <p class="text-sm text-white/40">#{{ $transaction->trans_id }} · {{ $transaction->transaction_date->format('d F Y') }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="p-4 rounded-xl bg-white/5">
                        <p class="text-xs text-white/40 mb-1">Transaction ID</p>
                        <p class="text-white font-bold">#{{ $transaction->trans_id }}</p>
                    </div>
                    <div class="p-4 rounded-xl bg-white/5">
                        <p class="text-xs text-white/40 mb-1">Date</p>
                        <p class="text-white font-bold">{{ $transaction->transaction_date->format('d M Y') }}</p>
                    </div>
                    <div class="p-4 rounded-xl bg-white/5">
                        <p class="text-xs text-white/40 mb-1">Type</p>
                        <span class="badge-luxury {{ $transaction->transaction_type === 'Sale' ? 'badge-available' : 'badge-rented' }} mt-0.5">
                            {{ $transaction->transaction_type }}
                        </span>
                    </div>
                    <div class="p-4 rounded-xl bg-white/5">
                        <p class="text-xs text-white/40 mb-1">Payment Status</p>
                        <span class="badge-luxury {{ $transaction->payment_status === 'Paid' ? 'badge-available' : 'badge-pending' }} mt-0.5">
                            <span class="w-1.5 h-1.5 rounded-full {{ $transaction->payment_status === 'Paid' ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                            {{ $transaction->payment_status }}
                        </span>
                    </div>
                </div>

                <!-- Amount Highlight -->
                <div class="mt-6 p-6 rounded-2xl bg-accent-gradient/10 border border-accent/20 text-center">
                    <p class="text-sm text-white/50 mb-1">Transaction Amount</p>
                    <p class="text-3xl lg:text-4xl font-extrabold text-accent-light">{{ $transaction->formatted_amount }}</p>
                </div>

                @if($transaction->notes)
                <div class="mt-6 p-4 rounded-xl bg-white/5">
                    <p class="text-xs text-white/40 mb-1">Notes</p>
                    <p class="text-white/70 text-sm">{{ $transaction->notes }}</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6" data-aos="fade-up" data-aos-delay="100">
            <!-- Client Card -->
            <div class="glass-card p-6">
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-8 h-8 rounded-lg bg-emerald-500/10 flex items-center justify-center text-emerald-400">
                        <i class="bi bi-person"></i>
                    </div>
                    <h4 class="text-sm font-bold text-white">Client</h4>
                </div>
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-500 flex items-center justify-center text-white font-bold text-lg">
                        {{ substr($transaction->client->name ?? 'N/A', 0, 2) }}
                    </div>
                    <div>
                        <p class="text-white font-semibold">{{ $transaction->client->name ?? 'N/A' }}</p>
                        <p class="text-white/40 text-xs">{{ $transaction->client->email ?? '' }}</p>
                    </div>
                </div>
                @if($transaction->client)
                <a href="{{ route('clients.show', $transaction->client) }}" class="btn-ghost-luxury text-xs w-full py-2">
                    <i class="bi bi-eye"></i> View Client
                </a>
                @endif
            </div>

            <!-- Property Card -->
            <div class="glass-card p-6">
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-8 h-8 rounded-lg bg-accent/10 flex items-center justify-center text-accent-light">
                        <i class="bi bi-building"></i>
                    </div>
                    <h4 class="text-sm font-bold text-white">Property</h4>
                </div>
                @if($transaction->property)
                <p class="text-white font-semibold mb-1">{{ $transaction->property->title ?? 'N/A' }}</p>
                <p class="text-white/40 text-xs mb-3"><i class="bi bi-geo-alt"></i> {{ $transaction->property->location ?? '' }}</p>
                <div class="flex items-center gap-2 mb-3">
                    <span class="badge-luxury bg-white/5 text-white/40 border border-white/10">{{ $transaction->property->property_code ?? '' }}</span>
                    <span class="text-accent-light font-bold text-sm">{{ $transaction->property->formatted_price ?? '' }}</span>
                </div>
                <a href="{{ route('properties.show', $transaction->property) }}" class="btn-ghost-luxury text-xs w-full py-2">
                    <i class="bi bi-eye"></i> View Property
                </a>
                @endif
            </div>

            <!-- Actions -->
            <div class="glass-card p-6">
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-8 h-8 rounded-lg bg-white/5 flex items-center justify-center text-white/50">
                        <i class="bi bi-gear"></i>
                    </div>
                    <h4 class="text-sm font-bold text-white">Actions</h4>
                </div>
                <div class="space-y-2">
                    <a href="{{ route('transactions.edit', $transaction) }}" class="btn-accent text-sm w-full py-2.5">
                        <i class="bi bi-pencil"></i> Edit Transaction
                    </a>
                    <a href="{{ route('transactions.index') }}" class="btn-ghost-luxury text-sm w-full py-2.5">
                        <i class="bi bi-arrow-left"></i> Back to List
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endsection
</x-app-layout>
