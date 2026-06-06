<section>
    <form method="post" action="{{ route('password.update') }}" class="space-y-5">
        @csrf
        @method('put')

        <div>
            <x-input-label for="update_password_current_password" :value="__('Current Password')" />
            <div class="relative">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-white/20"><i class="bi bi-lock"></i></span>
                <x-text-input id="update_password_current_password" name="current_password" type="password" class="pl-10" autocomplete="current-password" />
            </div>
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password" :value="__('New Password')" />
            <div class="relative">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-white/20"><i class="bi bi-shield-lock"></i></span>
                <x-text-input id="update_password_password" name="password" type="password" class="pl-10" autocomplete="new-password" />
            </div>
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password_confirmation" :value="__('Confirm Password')" />
            <div class="relative">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-white/20"><i class="bi bi-shield-check"></i></span>
                <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="pl-10" autocomplete="new-password" />
            </div>
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4 pt-2">
            <x-primary-button><i class="bi bi-check-lg"></i> {{ __('Save') }}</x-primary-button>

            @if (session('status') === 'password-updated')
                <span
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-emerald-400 font-medium"
                ><i class="bi bi-check-circle"></i> {{ __('Saved.') }}</span>
            @endif
        </div>
    </form>
</section>
