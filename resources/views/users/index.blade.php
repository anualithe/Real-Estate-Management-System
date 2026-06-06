<x-app-layout>
    @section('page-title', 'User Management')
    @section('breadcrumbs')
        <li><span class="text-white/30 mx-1.5">/</span></li>
        <li class="text-white/50">Users</li>
    @endsection

    @section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4" data-aos="fade-up">
        <div>
            <p class="text-white/40 text-sm">Manage system users and their roles</p>
        </div>
        <a href="{{ route('users.create') }}" class="btn-accent text-sm px-5 py-2.5 self-start">
            <i class="bi bi-person-plus"></i> Add User
        </a>
    </div>

    <!-- Filters -->
    <div class="filter-bar" data-aos="fade-up" data-aos-delay="50">
        <form method="GET" action="{{ route('users.index') }}" class="flex flex-wrap gap-3">
            <div class="flex-1 min-w-[200px]">
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-white/20"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="glass-input pl-10 text-sm" placeholder="Search by name, email, or username..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="w-40">
                <select name="role" class="glass-input text-sm">
                    <option value="" class="bg-luxury-dark">All Roles</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }} class="bg-luxury-dark">Admin</option>
                    <option value="agent" {{ request('role') === 'agent' ? 'selected' : '' }} class="bg-luxury-dark">Agent</option>
                </select>
            </div>
            <button type="submit" class="btn-accent text-sm px-5 py-2.5">
                <i class="bi bi-search"></i> Search
            </button>
        </form>
    </div>

    <!-- Table -->
    <div class="table-wrap" data-aos="fade-up" data-aos-delay="100">
        <div class="overflow-x-auto">
            <table>
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Joined</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td><span class="badge-luxury bg-accent/10 text-accent-light border border-accent/20">{{ $user->username }}</span></td>
                        <td class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-accent to-cyan-500 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                                {{ substr($user->name, 0, 2) }}
                            </div>
                            <span class="text-white font-medium">{{ $user->name }}</span>
                        </td>
                        <td class="text-white/50">{{ $user->email }}</td>
                        <td>
                            <span class="badge-luxury {{ $user->role === 'admin' ? 'bg-rose-500/10 text-rose-400 border border-rose-500/20' : 'bg-cyan-500/10 text-cyan-400 border border-cyan-500/20' }}">
                                <i class="bi bi-shield-check"></i>
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td class="text-white/50">{{ $user->created_at->format('d M Y') }}</td>
                        <td class="text-right">
                            <div class="flex items-center justify-end gap-1">
                                <a href="{{ route('users.edit', $user) }}" class="p-2 rounded-lg text-white/30 hover:text-accent-light hover:bg-accent/10 transition-all" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if($user->user_id !== auth()->id())
                                <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="button" class="p-2 rounded-lg text-white/30 hover:text-red-400 hover:bg-red-500/10 transition-all" title="Delete" onclick="confirmDelete(event, 'Delete user {{ $user->name }}?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <div class="empty-state-icon"><i class="bi bi-people"></i></div>
                                <p class="text-white font-medium mb-1">No users found</p>
                                <p class="text-white/40 text-sm">Add your first team member</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
        <div class="px-4 py-3 border-t border-white/5">
            {{ $users->links() }}
        </div>
        @endif
    </div>
    @endsection
</x-app-layout>
