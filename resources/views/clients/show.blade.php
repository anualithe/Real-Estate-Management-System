<x-app-layout>
    @section('page-title', $client->name)
    @section('breadcrumbs')
        <li><a href="{{ route('clients.index') }}" class="link-accent">Clients</a></li>
        <li><span class="text-white/30 mx-1.5">/</span></li>
        <li class="text-white/50">{{ $client->name }}</li>
    @endsection

    @section('content')
    <div class="grid lg:grid-cols-3 gap-6">
        <!-- Profile Sidebar -->
        <div class="space-y-6" data-aos="fade-right">
            <!-- Profile Card -->
            <div class="glass-card p-6 text-center">
                <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-500 flex items-center justify-center text-white text-3xl font-bold mx-auto mb-4 shadow-glow-accent">
                    {{ substr($client->name, 0, 2) }}
                </div>
                <h3 class="text-xl font-bold text-white mb-1">{{ $client->name }}</h3>
                <div class="space-y-2 text-sm text-white/50">
                    <p><i class="bi bi-envelope text-emerald-400"></i> {{ $client->email }}</p>
                    <p><i class="bi bi-telephone text-accent-light"></i> {{ $client->phone }}</p>
                    @if($client->address)
                    <p><i class="bi bi-geo-alt text-gold"></i> {{ $client->address }}</p>
                    @endif
                </div>
            </div>

            <!-- Preferences -->
            <div class="glass-card p-6">
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-8 h-8 rounded-lg bg-accent/10 flex items-center justify-center text-accent-light">
                        <i class="bi bi-sliders"></i>
                    </div>
                    <h4 class="text-sm font-bold text-white">Preferences</h4>
                </div>
                <div class="space-y-3">
                    <div class="flex justify-between items-center py-2 border-b border-white/5">
                        <span class="text-sm text-white/40">Property Type</span>
                        <span class="text-sm font-semibold text-white">{{ $client->preferred_property_type ?? 'Not specified' }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2">
                        <span class="text-sm text-white/40">Budget</span>
                        <span class="text-sm font-bold text-accent-light">{{ $client->formatted_budget }}</span>
                    </div>
                </div>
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
                    <a href="{{ route('clients.edit', $client) }}" class="btn-accent text-sm w-full py-2.5">
                        <i class="bi bi-pencil"></i> Edit Client
                    </a>
                    <a href="{{ route('clients.index') }}" class="btn-ghost-luxury text-sm w-full py-2.5">
                        <i class="bi bi-arrow-left"></i> Back to List
                    </a>
                    <form action="{{ route('clients.destroy', $client) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="button" class="btn-danger-luxury text-sm w-full py-2.5" onclick="confirmDelete(event, 'Delete this client and all their transactions?')">
                            <i class="bi bi-trash"></i> Delete Client
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6" data-aos="fade-left">
            <!-- Transaction History -->
            <div class="table-wrap">
                <div class="flex items-center justify-between p-4 lg:p-6 border-b border-white/5">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-accent/10 flex items-center justify-center text-accent-light">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-white">Transaction History</h4>
                            <p class="text-xs text-white/40">{{ $client->transactions->count() }} transactions</p>
                        </div>
                    </div>
                    <span class="badge-luxury bg-accent/10 text-accent-light border border-accent/20">
                        {{ $client->transactions->count() }} Total
                    </span>
                </div>
                <div class="overflow-x-auto">
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Property</th>
                                <th>Type</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($client->transactions as $transaction)
                            <tr>
                                <td class="text-white/70">{{ $transaction->transaction_date->format('d M Y') }}</td>
                                <td>
                                    <a href="{{ route('properties.show', $transaction->property) }}" class="text-white hover:text-accent-light transition-colors">
                                        {{ $transaction->property->title ?? 'N/A' }}
                                    </a>
                                </td>
                                <td>
                                    <span class="badge-luxury {{ $transaction->transaction_type === 'Sale' ? 'badge-available' : 'badge-rented' }}">
                                        {{ $transaction->transaction_type }}
                                    </span>
                                </td>
                                <td class="text-accent-light font-bold">{{ $transaction->formatted_amount }}</td>
                                <td>
                                    <span class="badge-luxury {{ $transaction->payment_status === 'Paid' ? 'badge-available' : 'badge-pending' }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $transaction->payment_status === 'Paid' ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                        {{ $transaction->payment_status }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">
                                        <div class="empty-state-icon"><i class="bi bi-inbox"></i></div>
                                        <p class="text-white font-medium mb-1">No transactions yet</p>
                                        <p class="text-white/40 text-sm">Create a transaction to see history here</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- AI Insight Card -->
            <div class="glass-card p-6 flex items-start gap-4" data-aos="fade-up" data-aos-delay="100">
                <div class="w-12 h-12 rounded-xl bg-gold/10 flex items-center justify-center text-gold text-xl flex-shrink-0">
                    <i class="bi bi-lightbulb"></i>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-white mb-1">Client Insight</h4>
                    <p class="text-sm text-white/50 leading-relaxed">
                        This client prefers <strong class="text-white">{{ $client->preferred_property_type ?? 'any' }}</strong> properties 
                        with a budget of <strong class="text-accent-light">{{ $client->formatted_budget }}</strong>. 
                        Use the property search filters to find matching listings for this client.
                    </p>
                </div>
            </div>
        </div>
    </div>
    @endsection
</x-app-layout>
