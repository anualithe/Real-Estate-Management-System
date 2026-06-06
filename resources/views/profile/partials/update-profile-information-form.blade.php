<section>
    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-5">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <div class="relative">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-white/20"><i class="bi bi-person"></i></span>
                <x-text-input id="name" name="name" type="text" class="pl-10" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            </div>
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <div class="relative">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-white/20"><i class="bi bi-envelope"></i></span>
                <x-text-input id="email" name="email" type="email" class="pl-10" :value="old('email', $user->email)" required autocomplete="username" />
            </div>
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3 p-3 rounded-xl bg-amber-500/10 border border-amber-500/20">
                    <p class="text-xs text-amber-300">
                        {{ __('Your email address is unverified.') }}
                        <button form="send-verification" class="underline hover:text-amber-200 transition-colors">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-xs font-medium text-emerald-400">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4 pt-2">
            <x-primary-button><i class="bi bi-check-lg"></i> {{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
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
