<x-app-layout>
    @section('page-title', 'Edit Client')
    @section('breadcrumbs')
        <li class="breadcrumb-item text-gray-400">Dashboard</li>
        <li class="breadcrumb-item text-gray-400">Clients</li>
        <li class="breadcrumb-item active text-gray-500 dark:text-gray-400">Edit Client</li>
    @endsection
    @section('content')
    <div class="max-w-2xl mx-auto" data-aos="fade-up">
        <div class="glass-card p-6 lg:p-8">
            <div class="flex items-center gap-3 mb-6 pb-6 border-b border-gray-100 dark:border-gray-700/50">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-500 to-orange-500 flex items-center justify-center text-white"><i class="bi bi-pencil-square"></i></div>
                <div><h3 class="text-lg font-bold text-gray-900 dark:text-white">Edit Client</h3><p class="text-sm text-gray-500 dark:text-gray-400">{{ $client->email }}</p></div>
            </div>
            <form action="{{ route('clients.update', $client) }}" method="POST">@csrf @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 lg:gap-6">
                    <div><label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Name <span class="text-red-500">*</span></label><div class="relative"><i class="bi bi-person absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i><input type="text" name="name" class="glass-input pl-10 @error('name') border-red-300 @enderror" value="{{ old('name', $client->name) }}" required>@error('name')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror</div></div>
                    <div><label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Email <span class="text-red-500">*</span></label><div class="relative"><i class="bi bi-envelope absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i><input type="email" name="email" class="glass-input pl-10 @error('email') border-red-300 @enderror" value="{{ old('email', $client->email) }}" required>@error('email')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror</div></div>
                    <div><label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Phone <span class="text-red-500">*</span></label><div class="relative"><i class="bi bi-telephone absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i><input type="text" name="phone" class="glass-input pl-10 @error('phone') border-red-300 @enderror" value="{{ old('phone', $client->phone) }}" required>@error('phone')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror</div></div>
                    <div><label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Budget</label><div class="relative"><span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm font-bold text-blue-600 dark:text-blue-400">RWF</span><input type="number" name="budget" class="glass-input pl-14 @error('budget') border-red-300 @enderror" value="{{ old('budget', $client->budget) }}" step="0.01" min="0">@error('budget')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror</div></div>
                    <div><label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Preferred Type</label><div class="relative"><i class="bi bi-house-door absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i><select name="preferred_property_type" class="glass-input pl-10"><option value="">Any</option><option value="House" {{ old('preferred_property_type', $client->preferred_property_type) === 'House' ? 'selected' : '' }}>House</option><option value="Apartment" {{ old('preferred_property_type', $client->preferred_property_type) === 'Apartment' ? 'selected' : '' }}>Apartment</option><option value="Villa" {{ old('preferred_property_type', $client->preferred_property_type) === 'Villa' ? 'selected' : '' }}>Villa</option><option value="Commercial Building" {{ old('preferred_property_type', $client->preferred_property_type) === 'Commercial Building' ? 'selected' : '' }}>Commercial Building</option><option value="Land" {{ old('preferred_property_type', $client->preferred_property_type) === 'Land' ? 'selected' : '' }}>Land</option></select></div></div>
                    <div class="md:col-span-2"><label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Address</label><textarea name="address" class="glass-input" rows="3">{{ old('address', $client->address) }}</textarea></div>
                </div>
                <div class="flex items-center justify-end gap-3 mt-8 pt-6 border-t border-gray-100 dark:border-gray-700/50">
                    <a href="{{ route('clients.index') }}" class="btn-ghost-premium">Cancel</a>
                    <button type="submit" class="btn-primary-premium"><i class="bi bi-check-lg"></i> Update Client</button>
                </div>
            </form>
        </div>
    </div>
    @endsection
</x-app-layout>
