<x-app-layout>
    @section('page-title', 'Edit User: '.$user->username)
    @section('breadcrumbs')
        <li><a href="{{ route('users.index') }}" class="link-accent">Users</a></li>
        <li><span class="text-white/30 mx-1.5">/</span></li>
        <li class="text-white/50">Edit: {{ $user->username }}</li>
    @endsection

    @section('content')
    <div class="max-w-2xl mx-auto" data-aos="fade-up">
        <div class="glass-card p-6 lg:p-8">
            <div class="flex items-center gap-3 mb-6 pb-6 border-b border-white/5">
                <div class="w-10 h-10 rounded-xl bg-gold-gradient flex items-center justify-center text-white">
                    <i class="bi bi-pencil-square"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-white">Edit User: {{ $user->username }}</h3>
                    <p class="text-sm text-white/40">Update user information and role</p>
                </div>
            </div>

            <form action="{{ route('users.update', $user) }}" method="POST">
                @csrf @method('PUT')
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-white/60 mb-1.5">Username <span class="text-red-400">*</span></label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-white/20"><i class="bi bi-at"></i></span>
                            <input type="text" name="username" class="glass-input pl-10 @error('username') error @enderror" value="{{ old('username', $user->username) }}" required>
                        </div>
                        @error('username')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-white/60 mb-1.5">Full Name <span class="text-red-400">*</span></label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-white/20"><i class="bi bi-person"></i></span>
                            <input type="text" name="name" class="glass-input pl-10 @error('name') error @enderror" value="{{ old('name', $user->name) }}" required>
                        </div>
                        @error('name')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-white/60 mb-1.5">Email <span class="text-red-400">*</span></label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-white/20"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" class="glass-input pl-10 @error('email') error @enderror" value="{{ old('email', $user->email) }}" required>
                        </div>
                        @error('email')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-white/60 mb-1.5">New Password <span class="text-white/20 text-xs">(optional)</span></label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-white/20"><i class="bi bi-lock"></i></span>
                                <input type="password" name="password" class="glass-input pl-10 @error('password') error @enderror">
                            </div>
                            @error('password')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-white/60 mb-1.5">Confirm Password</label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-white/20"><i class="bi bi-lock-fill"></i></span>
                                <input type="password" name="password_confirmation" class="glass-input pl-10">
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-white/60 mb-1.5">Role <span class="text-red-400">*</span></label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-white/20"><i class="bi bi-shield-check"></i></span>
                            <select name="role" class="glass-input pl-10 @error('role') error @enderror" required>
                                <option value="agent" {{ old('role', $user->role) === 'agent' ? 'selected' : '' }} class="bg-luxury-dark">Agent</option>
                                <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }} class="bg-luxury-dark">Admin</option>
                            </select>
                        </div>
                        @error('role')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 mt-6 pt-6 border-t border-white/5">
                    <a href="{{ route('users.index') }}" class="btn-ghost-luxury text-sm px-5 py-2.5">Cancel</a>
                    <button type="submit" class="btn-accent text-sm px-6 py-2.5">
                        <i class="bi bi-check-lg"></i> Update User
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endsection
</x-app-layout>
