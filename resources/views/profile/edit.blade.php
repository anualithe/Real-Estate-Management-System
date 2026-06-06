<x-app-layout>
    @section('page-title', 'Profile Settings')
    @section('breadcrumbs')
        <li><span class="text-white/30 mx-1.5">/</span></li>
        <li class="text-white/50">Profile</li>
    @endsection

    @section('content')
    <div class="max-w-4xl mx-auto space-y-6">
        <!-- Update Profile Information -->
        <div class="glass-card p-6 lg:p-8" data-aos="fade-up">
            <div class="flex items-center gap-3 mb-6 pb-6 border-b border-white/5">
                <div class="w-10 h-10 rounded-xl bg-accent-gradient flex items-center justify-center text-white">
                    <i class="bi bi-person"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-white">Profile Information</h3>
                    <p class="text-sm text-white/40">Update your account details</p>
                </div>
            </div>
            @include('profile.partials.update-profile-information-form')
        </div>

        <!-- Update Password -->
        <div class="glass-card p-6 lg:p-8" data-aos="fade-up" data-aos-delay="50">
            <div class="flex items-center gap-3 mb-6 pb-6 border-b border-white/5">
                <div class="w-10 h-10 rounded-xl bg-gold-gradient flex items-center justify-center text-white">
                    <i class="bi bi-shield-lock"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-white">Update Password</h3>
                    <p class="text-sm text-white/40">Ensure your account is secure</p>
                </div>
            </div>
            @include('profile.partials.update-password-form')
        </div>

        <!-- Delete Account -->
        <div class="glass-card p-6 lg:p-8 border-red-500/20" data-aos="fade-up" data-aos-delay="100">
            <div class="flex items-center gap-3 mb-6 pb-6 border-b border-red-500/10">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-r from-red-500 to-red-600 flex items-center justify-center text-white">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-white">Delete Account</h3>
                    <p class="text-sm text-white/40">Permanently remove your account</p>
                </div>
            </div>
            @include('profile.partials.delete-user-form')
        </div>
    </div>
    @endsection
</x-app-layout>
