<x-app-layout>
    @section('page-title', 'Edit Transaction #'.$transaction->trans_id)
    @section('breadcrumbs')
        <li><a href="{{ route('transactions.index') }}" class="link-accent">Transactions</a></li>
        <li><span class="text-white/30 mx-1.5">/</span></li>
        <li class="text-white/50">Edit #{{ $transaction->trans_id }}</li>
    @endsection

    @section('content')
    <div class="max-w-4xl mx-auto" data-aos="fade-up">
        <div class="glass-card p-6 lg:p-8">
            <div class="flex items-center gap-3 mb-6 pb-6 border-b border-white/5">
                <div class="w-10 h-10 rounded-xl bg-gold-gradient flex items-center justify-center text-white">
                    <i class="bi bi-pencil-square"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-white">Edit Transaction #{{ $transaction->trans_id }}</h3>
                    <p class="text-sm text-white/40">Update transaction details</p>
                </div>
            </div>

            <form action="{{ route('transactions.update', $transaction) }}" method="POST">
                @csrf @method('PUT')
                <div class="grid md:grid-cols-2 gap-4 lg:gap-5">
                    <div>
                        <label class="block text-sm font-medium text-white/60 mb-1.5">Client <span class="text-red-400">*</span></label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-white/20"><i class="bi bi-person"></i></span>
                            <select name="client_id" class="glass-input pl-10 @error('client_id') error @enderror" required>
                                @foreach($clients as $client)
                                    <option value="{{ $client->client_id }}" {{ old('client_id', $transaction->client_id) == $client->client_id ? 'selected' : '' }} class="bg-luxury-dark">{{ $client->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @error('client_id')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-white/60 mb-1.5">Property <span class="text-red-400">*</span></label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-white/20"><i class="bi bi-building"></i></span>
                            <select name="property_id" class="glass-input pl-10 @error('property_id') error @enderror" required>
                                @foreach($properties as $property)
                                    <option value="{{ $property->property_id }}" {{ old('property_id', $transaction->property_id) == $property->property_id ? 'selected' : '' }} class="bg-luxury-dark">{{ $property->title }} ({{ $property->property_code }})</option>
                                @endforeach
                            </select>
                        </div>
                        @error('property_id')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-white/60 mb-1.5">Type <span class="text-red-400">*</span></label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-white/20"><i class="bi bi-arrow-left-right"></i></span>
                            <select name="transaction_type" class="glass-input pl-10 @error('transaction_type') error @enderror" required>
                                <option value="Sale" {{ old('transaction_type', $transaction->transaction_type) === 'Sale' ? 'selected' : '' }} class="bg-luxury-dark">Sale</option>
                                <option value="Rental" {{ old('transaction_type', $transaction->transaction_type) === 'Rental' ? 'selected' : '' }} class="bg-luxury-dark">Rental</option>
                            </select>
                        </div>
                        @error('transaction_type')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-white/60 mb-1.5">Amount <span class="text-red-400">*</span></label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-white/20 font-semibold text-xs">RWF</span>
                            <input type="number" name="amount" class="glass-input pl-12 @error('amount') error @enderror" value="{{ old('amount', $transaction->amount) }}" step="0.01" required>
                        </div>
                        @error('amount')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-white/60 mb-1.5">Payment <span class="text-red-400">*</span></label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-white/20"><i class="bi bi-credit-card"></i></span>
                            <select name="payment_status" class="glass-input pl-10 @error('payment_status') error @enderror" required>
                                <option value="Paid" {{ old('payment_status', $transaction->payment_status) === 'Paid' ? 'selected' : '' }} class="bg-luxury-dark">Paid</option>
                                <option value="Pending" {{ old('payment_status', $transaction->payment_status) === 'Pending' ? 'selected' : '' }} class="bg-luxury-dark">Pending</option>
                            </select>
                        </div>
                        @error('payment_status')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-white/60 mb-1.5">Date <span class="text-red-400">*</span></label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-white/20"><i class="bi bi-calendar"></i></span>
                            <input type="date" name="transaction_date" class="glass-input pl-10 @error('transaction_date') error @enderror" value="{{ old('transaction_date', $transaction->transaction_date->format('Y-m-d')) }}" required>
                        </div>
                        @error('transaction_date')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-white/60 mb-1.5">Notes</label>
                        <textarea name="notes" class="glass-input @error('notes') error @enderror" rows="3">{{ old('notes', $transaction->notes) }}</textarea>
                        @error('notes')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 mt-6 pt-6 border-t border-white/5">
                    <a href="{{ route('transactions.index') }}" class="btn-ghost-luxury text-sm px-5 py-2.5">Cancel</a>
                    <button type="submit" class="btn-accent text-sm px-6 py-2.5">
                        <i class="bi bi-check-lg"></i> Update Transaction
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endsection
</x-app-layout>
