<section class="space-y-4">
    <p class="text-sm text-white/50 leading-relaxed">
        {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
    </p>

    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    ><i class="bi bi-exclamation-triangle"></i> {{ __('Delete Account') }}</x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6 lg:p-8">
            @csrf
            @method('delete')

            <div class="flex items-center gap-3 mb-6 pb-6 border-b border-white/5">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-r from-red-500 to-red-600 flex items-center justify-center text-white">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-white">{{ __('Are you sure you want to delete your account?') }}</h2>
                    <p class="text-sm text-white/40">{{ __('This action cannot be undone.') }}</p>
                </div>
            </div>

            <p class="text-sm text-white/50 mb-4">
                {{ __('Please enter your password to confirm you would like to permanently delete your account.') }}
            </p>

            <div class="mb-4">
                <x-input-label for="password" :value="__('Password')" />
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-white/20"><i class="bi bi-lock"></i></span>
                    <x-text-input
                        id="password"
                        name="password"
                        type="password"
                        class="pl-10 w-full"
                        placeholder="{{ __('Enter your password') }}"
                    />
                </div>
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <x-secondary-button x-on:click="$dispatch('close')">
                    <i class="bi bi-x"></i> {{ __('Cancel') }}
                </x-secondary-button>

                <x-danger-button>
                    <i class="bi bi-trash"></i> {{ __('Delete Account') }}
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
