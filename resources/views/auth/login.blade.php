<x-guest-layout>
    <div class="min-h-screen flex flex-col justify-between bg-[#fcfcfa]">
        <!-- Top Brand Bar (Matching Landing Page Header) -->
        <header class="bg-white border-b border-[#e6e7df]">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
                <a href="{{ route('home') }}" class="flex items-center gap-3 group" aria-label="Don Dong — Beranda">
                    <img src="{{ asset('dondong/assets/logo_hero_dong.svg') }}" alt="Don Dong" class="h-12 w-auto object-contain">
                </a>
                <a href="{{ route('home') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-[5px] border border-[#dce1d5] bg-[#f5f6ee] hover:bg-[#fff293] text-[#163d27] text-sm font-bold transition">
                    <span>&larr;</span>
                    <span>Kembali ke Beranda</span>
                </a>
            </div>
        </header>

        <!-- Main Login Content -->
        <main class="flex-1 flex items-center justify-center p-4 sm:p-8 relative overflow-hidden">
            <!-- Soft Sunny Yellow Backdrop Band -->
            <div class="absolute inset-x-0 top-0 h-64 bg-[#fff293] border-b border-[#e6e0a8] pointer-events-none"></div>

            <div class="w-full max-w-4xl relative z-10 grid grid-cols-1 md:grid-cols-12 bg-white rounded-xl border border-[#dce1d5] shadow-[0_18px_45px_rgba(22,61,39,0.08)] overflow-hidden">
                <!-- Left Brand Showcase Panel (Matches Landing Hero) -->
                <div class="md:col-span-5 bg-[#fff293] p-8 sm:p-9 flex flex-col justify-between border-b md:border-b-0 md:border-r border-[#e5da85] relative overflow-hidden">
                    <div class="relative z-10 space-y-4">
                        <span class="inline-block text-xs font-extrabold uppercase tracking-[0.16em] text-[#315534]">
                            Kedondong &amp; Yogurt
                        </span>
                        <h1 class="font-display font-extrabold text-3xl sm:text-4xl text-[#163d27] leading-[1.1] tracking-tight">
                            Portal Admin<br>Don Dong.
                        </h1>
                        <p class="text-sm text-[#314d37] leading-relaxed">
                            Kelola katalog produk, konten landing page, lokasi toko resmi, serta ulasan pelanggan dalam satu tempat.
                        </p>
                    </div>

                    <div class="relative z-10 mt-8 flex items-center justify-center">
                        <div class="w-44 h-44 rounded-full bg-[#fffae3]/80 border border-[#e5da85] flex items-center justify-center p-3">
                            <img src="{{ asset('dondong/assets/product.png') }}"
                                 alt="Kemasan Produk Don Dong"
                                 class="w-full h-full object-contain drop-shadow-md">
                        </div>
                    </div>

                    <div class="relative z-10 mt-6 pt-4 border-t border-[#e5da85] text-xs font-bold text-[#315534]">
                        Habis makan pedas? Segerin, Dong!
                    </div>
                </div>

                <!-- Right Login Form Panel -->
                <div class="md:col-span-7 p-6 sm:p-10 flex flex-col justify-center bg-white" x-data="{ showPassword: false }">
                    <div class="mb-6">
                        <h2 class="font-display font-extrabold text-2xl text-[#163d27] tracking-tight">
                            Masuk ke Dashboard
                        </h2>
                        <p class="text-sm text-[#435a48] mt-1">
                            Gunakan akun administrator resmi untuk melanjutkan.
                        </p>
                    </div>

                    <!-- Session Status -->
                    @if(session('status'))
                    <div class="mb-5 p-3.5 bg-[#fffae3] border border-[#dce1d5] rounded-md text-[#164b2d] text-xs font-bold flex items-center gap-2">
                        <span>ℹ️</span>
                        <span>{{ session('status') }}</span>
                    </div>
                    @endif

                    <!-- Validation Errors -->
                    @if($errors->any())
                    <div class="mb-5 p-3.5 bg-rose-50 border border-rose-200 rounded-md text-rose-800 text-xs font-medium space-y-1">
                        <div class="font-bold flex items-center gap-1.5 text-rose-900">
                            <span>⚠️</span> Terjadi kesalahan:
                        </div>
                        <ul class="list-disc list-inside space-y-0.5 text-[12px]">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="space-y-5">
                        @csrf

                        <!-- Email Address -->
                        <div>
                            <label for="email" class="block text-xs font-extrabold uppercase tracking-wider text-[#163d27] mb-1.5">
                                Alamat Email
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#435a48]">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <input id="email"
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    autofocus
                                    placeholder="admin@dondong.id"
                                    class="auth-input">
                            </div>
                        </div>

                        <!-- Password -->
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label for="password" class="block text-xs font-extrabold uppercase tracking-wider text-[#163d27]">
                                    Kata Sandi
                                </label>
                                @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-xs font-bold text-[#164b2d] underline underline-offset-4 hover:text-[#698830] transition">
                                    Lupa sandi?
                                </a>
                                @endif
                            </div>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#435a48]">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                </div>
                                <input id="password"
                                    :type="showPassword ? 'text' : 'password'"
                                    name="password"
                                    required
                                    autocomplete="current-password"
                                    placeholder="••••••••"
                                    class="auth-input !pr-20">
                                <button type="button"
                                    @click="showPassword = !showPassword"
                                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-[#435a48] hover:text-[#164b2d] transition text-xs font-bold"
                                    tabindex="-1">
                                    <span x-text="showPassword ? 'Sembunyi' : 'Lihat'"></span>
                                </button>
                            </div>
                        </div>

                        <!-- Remember Me -->
                        <div class="flex items-center justify-between pt-1">
                            <label for="remember_me" class="inline-flex items-center cursor-pointer select-none">
                                <input id="remember_me"
                                    type="checkbox"
                                    name="remember"
                                    class="w-4 h-4 rounded border-[#dce1d5] text-[#164b2d] focus:ring-[#164b2d]">
                                <span class="ml-2 text-xs text-[#435a48] font-semibold">Ingat saya di perangkat ini</span>
                            </label>
                        </div>

                        <!-- Submit Button (Matching Landing Page .btn) -->
                        <div class="pt-2">
                            <button type="submit"
                                class="w-full min-h-[49px] py-3 px-6 rounded-[5px] bg-[#164b2d] hover:bg-[#276541] border border-[#164b2d] hover:border-[#276541] text-white font-bold text-[15px] transition duration-200 active:scale-[0.99] flex items-center justify-center gap-2">
                                <span>Masuk ke Dashboard</span>
                                <span>&rarr;</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>

        <!-- Footer (Matching Landing Page Footer) -->
        <footer class="bg-[#f0f2e8] border-t border-[#e1e5d9] py-4 px-4 sm:px-8 text-xs text-[#546452]">
            <div class="max-w-6xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2">
                <span class="font-bold text-[#163d27]">Don Dong — Segarnya Kedondong Asli</span>
                <span>&copy; {{ date('Y') }} Don Dong Indonesia. All rights reserved.</span>
            </div>
        </footer>
    </div>
</x-guest-layout>
