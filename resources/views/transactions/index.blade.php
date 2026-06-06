<x-app-layout>
    @section('page-title', 'Transactions')
    @section('breadcrumbs')
        <li><span class="text-white/30 mx-1.5">/</span></li>
        <li class="text-white/50">Transactions</li>
    @endsection

    @section('content')
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4" data-aos="fade-up">
        <div>
            <p class="text-white/40 text-sm">Track all sales and rental transactions</p>
        </div>
        <a href="{{ route('transactions.create') }}" class="btn-accent text-sm px-5 py-2.5 self-start">
            <i class="bi bi-plus-lg"></i> New Transaction
        </a>
    </div>

    <!-- Filters -->
    <div class="filter-bar" data-aos="fade-up" data-aos-delay="50">
        <form method="GET" action="{{ route('transactions.index') }}" class="grid grid-cols-2 md:grid-cols-5 lg:grid-cols-6 gap-3">
            <div class="col-span-2 md:col-span-1">
                <input type="text" name="search" class="glass-input text-sm" placeholder="Search..." value="{{ request('search') }}">
            </div>
            <div>
                <select name="transaction_type" class="glass-input text-sm">
                    <option value="">All Types</option>
                    <option value="Sale" {{ request('transaction_type') === 'Sale' ? 'selected' : '' }}>Sale</option>
                    <option value="Rental" {{ request('transaction_type') === 'Rental' ? 'selected' : '' }}>Rental</option>
                </select>
            </div>
            <div>
                <select name="payment_status" class="glass-input text-sm">
                    <option value="">All Payments</option>
                    <option value="Paid" {{ request('payment_status') === 'Paid' ? 'selected' : '' }}>Paid</option>
                    <option value="Pending" {{ request('payment_status') === 'Pending' ? 'selected' : '' }}>Pending</option>
                </select>
            </div>
            <div>
                <input type="date" name="date_from" class="glass-input text-sm" value="{{ request('date_from') }}">
            </div>
            <div>
                <input type="date" name="date_to" class="glass-input text-sm" value="{{ request('date_to') }}">
            </div>
            <div>
                <button type="submit" class="btn-accent text-sm w-full">
                    <i class="bi bi-funnel"></i> Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="table-wrap" data-aos="fade-up" data-aos-delay="100">
        <div class="overflow-x-auto">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Client</th>
                        <th>Property</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $transaction)
                    <tr>
                        <td><span class="badge-luxury bg-white/5 text-white/40 border border-white/10">#{{ $transaction->trans_id }}</span></td>
                        <td>
                            <a href="{{ route('clients.show', $transaction->client) }}" class="text-white hover:text-accent-light transition-colors font-medium">
                                {{ $transaction->client->name ?? 'N/A' }}
                            </a>
                        </td>
                        <td class="text-white/50">{{ Str::limit($transaction->property->title ?? 'N/A', 20) }}</td>
                        <td>
                            <span class="badge-luxury {{ $transaction->transaction_type === 'Sale' ? 'badge-available' : 'badge-rented' }}">
                                {{ $transaction->transaction_type }}
                            </span>
                        </td>
                        <td class="text-accent-light font-bold">{{ $transaction->formatted_amount }}</td>
                        <td class="text-white/50">{{ $transaction->transaction_date->format('d M Y') }}</td>
                        <td>
                            <span class="badge-luxury {{ $transaction->payment_status === 'Paid' ? 'badge-available' : 'badge-pending' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $transaction->payment_status === 'Paid' ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                {{ $transaction->payment_status }}
                            </span>
                        </td>
                        <td class="text-right">
                            <div class="flex items-center justify-end gap-1">
                                <a href="{{ route('transactions.show', $transaction) }}" class="p-2 rounded-lg text-white/30 hover:text-accent-light hover:bg-accent/10 transition-all" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('transactions.edit', $transaction) }}" class="p-2 rounded-lg text-white/30 hover:text-gold hover:bg-gold/10 transition-all" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('transactions.destroy', $transaction) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="button" class="p-2 rounded-lg text-white/30 hover:text-red-400 hover:bg-red-500/10 transition-all" title="Delete" onclick="confirmDelete(event, 'Delete this transaction?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <div class="empty-state-icon"><i class="bi bi-cash-stack"></i></div>
                                <p class="text-white font-medium mb-1">No transactions found</p>
                                <p class="text-white/40 text-sm">Create your first transaction to get started</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($transactions, 'links'))
        <div class="px-4 py-3 border-t border-white/5">
            {{ $transactions->links() }}
        </div>
        @endif
    </div>
    @endsection
</x-app-layout>
