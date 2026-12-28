<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="font-display font-extrabold text-2xl sm:text-3xl text-[#163d27] tracking-tight">
                    Dashboard Administrasi
                </h1>
                <p class="text-xs text-[#435a48] font-medium mt-0.5">
                    Ringkasan performa dan manajemen konten website Don Dong
                </p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('stores.index') }}" target="_blank" class="px-4 py-2 rounded-[5px] bg-white hover:bg-[#f5f6ee] border border-[#dce1d5] text-[#163d27] text-xs font-bold transition flex items-center gap-1.5">
                    <span>📍</span> Store Locator ↗
                </a>
                <a href="{{ route('home') }}" target="_blank" class="px-4 py-2 rounded-[5px] bg-[#164b2d] hover:bg-[#276541] text-white text-xs font-bold transition flex items-center gap-1.5">
                    <span>🌐</span> Buka Website ↗
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8 sm:py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            <!-- Hero Welcome Card (Matches Landing Page Sunny Yellow Hero) -->
            <div class="relative overflow-hidden rounded-xl bg-[#fff293] p-6 sm:p-8 text-[#163d27] border border-[#e5da85]">
                <div class="relative z-10 max-w-2xl space-y-3">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-[4px] bg-[#164b2d] text-[#fff293] text-xs font-extrabold uppercase tracking-wider">
                        <span>👋</span> <span>Selamat Datang, {{ Auth::user()->name }}</span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-display font-extrabold text-[#163d27] leading-tight">
                        Pusat Kontrol &amp; Manajemen Resmi Don Dong
                    </h2>
                    <p class="text-xs sm:text-sm text-[#314d37] leading-relaxed">
                        Kelola katalog produk minuman kedondong &amp; yogurt, titik lokasi outlet toko resmi di berbagai kota dengan integrasi Google Maps, kurasi testimoni pelanggan, dan optimasi SEO.
                    </p>
                </div>
                <!-- Background Product Visual -->
                <div class="hidden sm:block absolute right-6 -bottom-4 w-44 h-44 opacity-90 pointer-events-none">
                    <img src="{{ asset('dondong/assets/product.png') }}" alt="Produk Don Dong" class="w-full h-full object-contain drop-shadow-md">
                </div>
            </div>

            <!-- 4 Metrics Stats Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <!-- Stat 1: Produk -->
                <div class="bg-white rounded-xl p-6 border border-[#dce1d5] flex items-center justify-between hover:border-[#164b2d] transition-all group">
                    <div>
                        <div class="text-xs font-extrabold uppercase tracking-wider text-[#435a48]">Katalog Produk</div>
                        <div class="text-3xl font-display font-extrabold text-[#163d27] mt-1">{{ $productCount }}</div>
                        <a href="{{ route('admin.products.index') }}" class="text-xs font-bold text-[#164b2d] underline underline-offset-4 hover:text-[#698830] mt-1.5 inline-block">
                            Kelola Produk &rarr;
                        </a>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-[#fffae3] text-[#164b2d] flex items-center justify-center text-2xl font-bold border border-[#dce1d5]">
                        📦
                    </div>
                </div>

                <!-- Stat 2: Toko & Outlet -->
                <div class="bg-white rounded-xl p-6 border border-[#dce1d5] flex items-center justify-between hover:border-[#164b2d] transition-all group">
                    <div>
                        <div class="text-xs font-extrabold uppercase tracking-wider text-[#435a48]">Toko &amp; Outlet</div>
                        <div class="text-3xl font-display font-extrabold text-[#164b2d] mt-1">{{ \App\Models\Store::count() }}</div>
                        <a href="{{ route('admin.stores.index') }}" class="text-xs font-bold text-[#164b2d] underline underline-offset-4 hover:text-[#698830] mt-1.5 inline-block">
                            Kelola Toko &rarr;
                        </a>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-[#fffae3] text-[#164b2d] flex items-center justify-center text-2xl font-bold border border-[#dce1d5]">
                        🏬
                    </div>
                </div>

                <!-- Stat 3: Kota Jangkauan -->
                <div class="bg-white rounded-xl p-6 border border-[#dce1d5] flex items-center justify-between hover:border-[#164b2d] transition-all group">
                    <div>
                        <div class="text-xs font-extrabold uppercase tracking-wider text-[#435a48]">Kota Jangkauan</div>
                        <div class="text-3xl font-display font-extrabold text-[#163d27] mt-1">{{ \App\Models\Store::select('city')->distinct()->count() }}</div>
                        <a href="{{ route('admin.stores.index') }}" class="text-xs font-bold text-[#164b2d] underline underline-offset-4 hover:text-[#698830] mt-1.5 inline-block">
                            Filter Kota &rarr;
                        </a>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-[#fff293] text-[#163d27] flex items-center justify-center text-2xl font-bold border border-[#e5da85]">
                        🗺️
                    </div>
                </div>

                <!-- Stat 4: Testimoni -->
                <div class="bg-white rounded-xl p-6 border border-[#dce1d5] flex items-center justify-between hover:border-[#164b2d] transition-all group">
                    <div>
                        <div class="text-xs font-extrabold uppercase tracking-wider text-[#435a48]">Ulasan &amp; Rating</div>
                        <div class="text-3xl font-display font-extrabold text-[#163d27] mt-1">{{ $testimonialCount }}</div>
                        <a href="{{ route('admin.testimonials.index') }}" class="text-xs font-bold text-[#164b2d] underline underline-offset-4 hover:text-[#698830] mt-1.5 inline-block">
                            Moderasi Ulasan &rarr;
                        </a>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-[#f5f6ee] text-[#164b2d] flex items-center justify-center text-2xl font-bold border border-[#dce1d5]">
                        💬
                    </div>
                </div>
            </div>

            <!-- Quick Management Navigation Cards -->
            <div class="space-y-4">
                <h3 class="text-base font-extrabold text-[#163d27] tracking-tight flex items-center gap-2">
                    <span>⚡</span> Menu Manajemen Cepat
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                    <!-- Card 1: Toko -->
                    <div class="bg-white rounded-xl p-6 border border-[#dce1d5] flex flex-col justify-between hover:border-[#164b2d] transition">
                        <div>
                            <div class="w-10 h-10 rounded-lg bg-[#fffae3] border border-[#dce1d5] text-[#164b2d] flex items-center justify-center text-xl font-bold mb-4">
                                🏪
                            </div>
                            <h4 class="font-bold text-base text-[#163d27] mb-1">Manajemen Toko</h4>
                            <p class="text-xs text-[#435a48] leading-relaxed mb-4">
                                Tambah lokasi toko baru, sinkronkan Google Maps &amp; koordinat, serta atur nomor kontak WhatsApp.
                            </p>
                        </div>
                        <div class="flex items-center gap-2 pt-3 border-t border-[#dce1d5]">
                            <a href="{{ route('admin.stores.index') }}" class="flex-1 text-center py-2 bg-[#f5f6ee] hover:bg-[#fff293] text-[#163d27] text-xs font-bold rounded-[5px] border border-[#dce1d5] transition">
                                Daftar Toko
                            </a>
                            <a href="{{ route('admin.stores.create') }}" class="px-3 py-2 bg-[#164b2d] hover:bg-[#276541] text-white text-xs font-bold rounded-[5px] transition">
                                + Tambah
                            </a>
                        </div>
                    </div>

                    <!-- Card 2: Produk -->
                    <div class="bg-white rounded-xl p-6 border border-[#dce1d5] flex flex-col justify-between hover:border-[#164b2d] transition">
                        <div>
                            <div class="w-10 h-10 rounded-lg bg-[#fffae3] border border-[#dce1d5] text-[#164b2d] flex items-center justify-center text-xl font-bold mb-4">
                                🧃
                            </div>
                            <h4 class="font-bold text-base text-[#163d27] mb-1">Katalog Produk</h4>
                            <p class="text-xs text-[#435a48] leading-relaxed mb-4">
                                Kelola varian rasa sachet, botol, deskripsi komposisi gizi (ID/EN), dan upload packshot produk.
                            </p>
                        </div>
                        <div class="flex items-center gap-2 pt-3 border-t border-[#dce1d5]">
                            <a href="{{ route('admin.products.index') }}" class="flex-1 text-center py-2 bg-[#f5f6ee] hover:bg-[#fff293] text-[#163d27] text-xs font-bold rounded-[5px] border border-[#dce1d5] transition">
                                Daftar Produk
                            </a>
                            <a href="{{ route('admin.products.create') }}" class="px-3 py-2 bg-[#164b2d] hover:bg-[#276541] text-white text-xs font-bold rounded-[5px] transition">
                                + Tambah
                            </a>
                        </div>
                    </div>

                    <!-- Card 3: Landing Page -->
                    <div class="bg-white rounded-xl p-6 border border-[#dce1d5] flex flex-col justify-between hover:border-[#164b2d] transition">
                        <div>
                            <div class="w-10 h-10 rounded-lg bg-[#fff293] border border-[#e5da85] text-[#163d27] flex items-center justify-center text-xl font-bold mb-4">
                                ✨
                            </div>
                            <h4 class="font-bold text-base text-[#163d27] mb-1">Konten Landing Page</h4>
                            <p class="text-xs text-[#435a48] leading-relaxed mb-4">
                                Sesuaikan headline hero banner, cerita buah kedondong, manfaat nutrisi, dan teks tombol CTA.
                            </p>
                        </div>
                        <div class="pt-3 border-t border-[#dce1d5]">
                            <a href="{{ route('admin.landing-page.index') }}" class="block w-full text-center py-2 bg-[#164b2d] hover:bg-[#276541] text-white text-xs font-bold rounded-[5px] transition">
                                Edit Konten &rarr;
                            </a>
                        </div>
                    </div>

                    <!-- Card 4: Pengaturan & SEO -->
                    <div class="bg-white rounded-xl p-6 border border-[#dce1d5] flex flex-col justify-between hover:border-[#164b2d] transition">
                        <div>
                            <div class="w-10 h-10 rounded-lg bg-[#f5f6ee] border border-[#dce1d5] text-[#163d27] flex items-center justify-center text-xl font-bold mb-4">
                                ⚙️
                            </div>
                            <h4 class="font-bold text-base text-[#163d27] mb-1">Pengaturan &amp; SEO</h4>
                            <p class="text-xs text-[#435a48] leading-relaxed mb-4">
                                Atur meta title, deskripsi SEO Google, link official store Shopee &amp; Tokopedia, serta hotline WhatsApp.
                            </p>
                        </div>
                        <div class="pt-3 border-t border-[#dce1d5]">
                            <a href="{{ route('admin.settings.index') }}" class="block w-full text-center py-2 bg-[#163d27] hover:bg-[#276541] text-white text-xs font-bold rounded-[5px] transition">
                                Buka Pengaturan &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
