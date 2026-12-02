<x-guest-layout>
    <div class="flex flex-col justify-center h-full">
        <!-- Logo & Header -->
        <div class="text-center space-y-2 mb-6">
            <div class="inline-flex items-center justify-center p-2.5 rounded-2xl bg-[#F4EBE8] mb-2">
                <x-application-logo class="size-12 object-contain" />
            </div>
            <h2 class="text-2xl font-black text-slate-900 tracking-tight">
                Atur Ulang Kata Sandi
            </h2>
            <p class="text-xs text-slate-500 max-w-xs mx-auto leading-relaxed">
                Silakan masukkan kata sandi baru Anda untuk mengamankan kembali akun panel admin.
            </p>
        </div>

        <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
            @csrf

            <!-- Password Reset Token -->
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('Alamat Email')" class="text-xs font-bold text-slate-700 mb-1.5" />
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                        <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                        </svg>
                    </span>
                    <x-text-input id="email"
                        class="block w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-600 text-xs sm:text-sm focus:border-[#70282C] focus:ring-[#70282C] cursor-not-allowed"
                        type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username"
                        readonly />
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs" />
            </div>

            <!-- Password -->
            <div>
                <x-input-label for="password" :value="__('Kata Sandi Baru')" class="text-xs font-bold text-slate-700 mb-1.5" />
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                        <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </span>
                    <x-text-input id="password"
                        class="block w-full pl-10 pr-4 py-2.5 rounded-xl border border-[#70282C]/40 focus:border-[#70282C] focus:ring-[#70282C] text-slate-800 text-xs sm:text-sm"
                        type="password" name="password" required autocomplete="new-password"
                        placeholder="Minimal 8 karakter" />
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-xs" />
            </div>

            <!-- Confirm Password -->
            <div>
                <x-input-label for="password_confirmation" :value="__('Konfirmasi Kata Sandi Baru')"
                    class="text-xs font-bold text-slate-700 mb-1.5" />
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                        <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </span>
                    <x-text-input id="password_confirmation"
                        class="block w-full pl-10 pr-4 py-2.5 rounded-xl border border-[#70282C]/40 focus:border-[#70282C] focus:ring-[#70282C] text-slate-800 text-xs sm:text-sm"
                        type="password" name="password_confirmation" required autocomplete="new-password"
                        placeholder="Ulangi kata sandi baru" />
                </div>
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5 text-xs" />
            </div>

            <!-- Submit Button -->
            <div class="pt-2">
                <button type="submit"
                    class="w-full py-3 px-4 rounded-xl bg-[#70282C] hover:bg-[#5a1f22] text-white font-bold text-xs uppercase tracking-wider shadow-md hover:shadow-lg transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-[#70282C] focus:ring-offset-2">
                    {{ __('Simpan Kata Sandi Baru') }}
                </button>
            </div>
        </form>

        <!-- Footer Copyright -->
        <div class="mt-8 pt-4 border-t border-slate-100 text-center">
            <p class="text-[11px] text-slate-400">
                © {{ date('Y') }} SDN Gedong 12 Jakarta Timur. Hak Cipta Dilindungi.
            </p>
        </div>
    </div>
</x-guest-layout>
