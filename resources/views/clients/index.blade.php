<x-app-layout>
    @section('page-title', 'All Clients')
    @section('breadcrumbs')
        <li class="breadcrumb-item text-gray-400">Dashboard</li>
        <li class="breadcrumb-item active text-gray-500 dark:text-gray-400">Clients</li>
    @endsection

    @section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4" data-aos="fade-up">
        <div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white">All Clients</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400">Manage your client relationships</p>
        </div>
        <a href="{{ route('clients.create') }}" class="btn-primary-premium">
            <i class="bi bi-plus-lg"></i> Add Client
        </a>
    </div>

    <div class="filter-bar" data-aos="fade-up" data-aos-delay="50">
        <form method="GET" action="{{ route('clients.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <div class="sm:col-span-2 lg:col-span-3">
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-1.5">Search</label>
                <input type="text" name="search" class="glass-input" placeholder="Search by name, email, or phone..." value="{{ request('search') }}">
            </div>
            <div class="flex items-end">
                <button type="submit" class="btn-primary-premium w-full"><i class="bi bi-search"></i> Search</button>
            </div>
        </form>
    </div>

    <div class="table-wrap" data-aos="fade-up" data-aos-delay="100">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr>
                        <th>Client</th>
                        <th class="hidden md:table-cell">Email</th>
                        <th class="hidden lg:table-cell">Phone</th>
                        <th>Preferred Type</th>
                        <th>Budget</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clients as $client)
                    <tr>
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-500 flex items-center justify-center text-white text-sm font-bold flex-shrink-0">
                                    {{ substr($client->name, 0, 1) }}
                                </div>
                                <div>
                                    <a href="{{ route('clients.show', $client) }}" class="text-sm font-semibold text-gray-900 dark:text-white hover:text-blue-600 transition-colors">{{ $client->name }}</a>
                                </div>
                            </div>
                        </td>
                        <td class="hidden md:table-cell text-sm text-gray-600 dark:text-gray-400">{{ $client->email }}</td>
                        <td class="hidden lg:table-cell text-sm text-gray-600 dark:text-gray-400">{{ $client->phone }}</td>
                        <td>
                            <span class="badge-premium bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300">{{ $client->preferred_property_type ?? 'Any' }}</span>
                        </td>
                        <td>
                            <span class="text-sm font-bold text-blue-600 dark:text-blue-400">{{ $client->formatted_budget }}</span>
                        </td>
                        <td>
                            <div class="flex items-center justify-end gap-1">
                                <a href="{{ route('clients.show', $client) }}" class="p-2 rounded-lg text-gray-400 hover:text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-500/10 transition-all" title="View"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('clients.edit', $client) }}" class="p-2 rounded-lg text-gray-400 hover:text-amber-600 hover:bg-amber-50 dark:hover:bg-amber-500/10 transition-all" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('clients.destroy', $client) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="button" class="p-2 rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-500/10 transition-all" title="Delete" onclick="confirmDelete(event, 'Delete this client?')"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <div class="empty-state-icon"><i class="bi bi-people"></i></div>
                                <p class="text-base font-semibold text-gray-900 dark:text-white mb-1">No clients found</p>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Get started by registering your first client</p>
                                <a href="{{ route('clients.create') }}" class="btn-primary-premium"><i class="bi bi-plus-lg"></i> Add Client</a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($clients, 'links'))
        <div class="px-4 py-3 border-t border-gray-100 dark:border-gray-700/50 flex justify-end">{{ $clients->links() }}</div>
        @endif
    </div>
    @endsection
</x-app-layout>
