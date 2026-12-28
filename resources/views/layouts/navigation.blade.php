<nav x-data="{ open: false }" class="bg-white border-b border-[#e6e7df] sticky top-0 z-50">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">

            <!-- Left: Brand & Navigation Links -->
            <div class="flex items-center gap-6 lg:gap-8">
                <!-- Brand Emblem (Matches Landing Page Header) -->
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 group shrink-0">
                    <img src="{{ asset('dondong/assets/logo_dong_new.png') }}" alt="Don Dong" class="h-11 w-auto object-contain">
                    <span class="px-2 py-0.5 rounded-[4px] bg-[#fff293] border border-[#e5da85] text-[10px] font-extrabold uppercase tracking-widest text-[#163d27]">
                        CMS
                    </span>
                </a>

                <!-- Desktop Navigation Links (Matches Landing Page Nav Active Underline) -->
                <div class="hidden lg:flex items-center gap-5 h-20">
                    <a href="{{ route('admin.dashboard') }}"
                       class="relative h-full flex items-center text-[14px] font-bold transition-colors whitespace-nowrap {{ request()->routeIs('admin.dashboard') ? 'text-[#164b2d]' : 'text-[#2f4838] hover:text-[#164b2d]' }}">
                        <span>Dashboard</span>
                        @if(request()->routeIs('admin.dashboard'))
                            <span class="absolute left-0 right-0 bottom-0 h-[3px] bg-[#377848]"></span>
                        @endif
                    </a>

                    <a href="{{ route('admin.landing-page.index') }}"
                       class="relative h-full flex items-center text-[14px] font-bold transition-colors whitespace-nowrap {{ request()->routeIs('admin.landing-page.*') ? 'text-[#164b2d]' : 'text-[#2f4838] hover:text-[#164b2d]' }}">
                        <span>Landing Page</span>
                        @if(request()->routeIs('admin.landing-page.*'))
                            <span class="absolute left-0 right-0 bottom-0 h-[3px] bg-[#377848]"></span>
                        @endif
                    </a>

                    <a href="{{ route('admin.products.index') }}"
                       class="relative h-full flex items-center text-[14px] font-bold transition-colors whitespace-nowrap {{ request()->routeIs('admin.products.*') ? 'text-[#164b2d]' : 'text-[#2f4838] hover:text-[#164b2d]' }}">
                        <span>Produk</span>
                        @if(request()->routeIs('admin.products.*'))
                            <span class="absolute left-0 right-0 bottom-0 h-[3px] bg-[#377848]"></span>
                        @endif
                    </a>

                    <a href="{{ route('admin.stores.index') }}"
                       class="relative h-full flex items-center text-[14px] font-bold transition-colors whitespace-nowrap {{ request()->routeIs('admin.stores.*') ? 'text-[#164b2d]' : 'text-[#2f4838] hover:text-[#164b2d]' }}">
                        <span>Toko</span>
                        @if(request()->routeIs('admin.stores.*'))
                            <span class="absolute left-0 right-0 bottom-0 h-[3px] bg-[#377848]"></span>
                        @endif
                    </a>

                    <a href="{{ route('admin.settings.index') }}"
                       class="relative h-full flex items-center text-[14px] font-bold transition-colors whitespace-nowrap {{ request()->routeIs('admin.settings.*') ? 'text-[#164b2d]' : 'text-[#2f4838] hover:text-[#164b2d]' }}">
                        <span>Pengaturan</span>
                        @if(request()->routeIs('admin.settings.*'))
                            <span class="absolute left-0 right-0 bottom-0 h-[3px] bg-[#377848]"></span>
                        @endif
                    </a>

                    <a href="{{ route('admin.testimonials.index') }}"
                       class="relative h-full flex items-center text-[14px] font-bold transition-colors whitespace-nowrap {{ request()->routeIs('admin.testimonials.*') ? 'text-[#164b2d]' : 'text-[#2f4838] hover:text-[#164b2d]' }}">
                        <span>Testimoni</span>
                        @if(request()->routeIs('admin.testimonials.*'))
                            <span class="absolute left-0 right-0 bottom-0 h-[3px] bg-[#377848]"></span>
                        @endif
                    </a>
                </div>
            </div>

            <!-- Right: Quick Live Site & User Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:gap-3">
                <!-- Live Site Link (Matches Landing Page .btn.compact) -->
                <a href="{{ route('home') }}" target="_blank"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-[5px] bg-[#164b2d] hover:bg-[#276541] text-white text-xs font-bold transition">
                    <span>Live Site</span> <span>↗</span>
                </a>

                <!-- User Dropdown (Alpine) -->
                <div class="relative" x-data="{ userMenuOpen: false }">
                    <button @click="userMenuOpen = !userMenuOpen"
                            class="flex items-center gap-2.5 p-1.5 pr-3 rounded-[5px] hover:bg-[#f5f6ee] border border-transparent hover:border-[#dce1d5] transition">
                        <div class="w-8 h-8 rounded-[5px] bg-[#fff293] border border-[#e5da85] text-[#163d27] font-extrabold text-xs flex items-center justify-center">
                            {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                        </div>
                        <div class="text-left hidden md:block">
                            <div class="text-xs font-bold text-[#163d27] leading-tight">{{ Auth::user()->name }}</div>
                            <div class="text-[10px] text-[#435a48]">Administrator</div>
                        </div>
                        <svg class="w-3.5 h-3.5 text-[#435a48]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <!-- Dropdown Content -->
                    <div x-show="userMenuOpen"
                         x-cloak
                         @click.away="userMenuOpen = false"
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="transform opacity-0 scale-95"
                         x-transition:enter-end="transform opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="transform opacity-100 scale-100"
                         x-transition:leave-end="transform opacity-0 scale-95"
                         class="absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-lg border border-[#dce1d5] py-2 z-50 space-y-1">

                        <div class="px-4 py-2 border-b border-[#dce1d5]">
                            <div class="text-xs font-extrabold text-[#163d27]">{{ Auth::user()->name }}</div>
                            <div class="text-[11px] text-[#435a48] truncate">{{ Auth::user()->email }}</div>
                        </div>

                        <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-2 px-4 py-2 text-xs font-bold text-[#2f4838] hover:bg-[#f5f6ee] hover:text-[#164b2d]">
                            <span>🌐</span> Buka Website Utama
                        </a>
                        <a href="{{ route('stores.index') }}" target="_blank" class="flex items-center gap-2 px-4 py-2 text-xs font-bold text-[#2f4838] hover:bg-[#f5f6ee] hover:text-[#164b2d]">
                            <span>📍</span> Buka Store Locator
                        </a>
                        <a href="{{ route('admin.deploy.index') }}" class="flex items-center gap-2 px-4 py-2 text-xs font-bold text-[#2f4838] hover:bg-[#f5f6ee] hover:text-[#164b2d]">
                            <span>🚀</span> Deployment &amp; Migrasi
                        </a>
                        <a href="{{ route('admin.logs.index') }}" class="flex items-center gap-2 px-4 py-2 text-xs font-bold text-[#2f4838] hover:bg-[#f5f6ee] hover:text-[#164b2d]">
                            <span>📄</span> Log Aplikasi
                        </a>

                        <div class="border-t border-[#dce1d5] pt-1">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left flex items-center gap-2 px-4 py-2 text-xs font-extrabold text-rose-700 hover:bg-rose-50 transition">
                                    <span>🚪</span> {{ __('Keluar (Log Out)') }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Hamburger (Mobile) -->
            <div class="flex items-center sm:hidden">
                <button @click="open = ! open" class="p-2 rounded-[5px] text-[#163d27] hover:bg-[#f5f6ee] transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

        </div>
    </div>

    <!-- Responsive Navigation Menu (Mobile Drawer) -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white border-b border-[#dce1d5] px-4 pt-2 pb-4 space-y-1 shadow-lg">
        <a href="{{ route('admin.dashboard') }}"
           class="flex items-center gap-2 px-3 py-2.5 rounded-[5px] text-xs font-bold {{ request()->routeIs('admin.dashboard') ? 'bg-[#fff293] text-[#163d27] font-extrabold' : 'text-[#2f4838] hover:bg-[#f5f6ee]' }}">
            Dashboard
        </a>
        <a href="{{ route('admin.landing-page.index') }}"
           class="flex items-center gap-2 px-3 py-2.5 rounded-[5px] text-xs font-bold {{ request()->routeIs('admin.landing-page.*') ? 'bg-[#fff293] text-[#163d27] font-extrabold' : 'text-[#2f4838] hover:bg-[#f5f6ee]' }}">
            Landing Page
        </a>
        <a href="{{ route('admin.products.index') }}"
           class="flex items-center gap-2 px-3 py-2.5 rounded-[5px] text-xs font-bold {{ request()->routeIs('admin.products.*') ? 'bg-[#fff293] text-[#163d27] font-extrabold' : 'text-[#2f4838] hover:bg-[#f5f6ee]' }}">
            Produk
        </a>
        <a href="{{ route('admin.stores.index') }}"
           class="flex items-center gap-2 px-3 py-2.5 rounded-[5px] text-xs font-bold {{ request()->routeIs('admin.stores.*') ? 'bg-[#fff293] text-[#163d27] font-extrabold' : 'text-[#2f4838] hover:bg-[#f5f6ee]' }}">
            Toko / Outlet
        </a>
        <a href="{{ route('admin.settings.index') }}"
           class="flex items-center gap-2 px-3 py-2.5 rounded-[5px] text-xs font-bold {{ request()->routeIs('admin.settings.*') ? 'bg-[#fff293] text-[#163d27] font-extrabold' : 'text-[#2f4838] hover:bg-[#f5f6ee]' }}">
            Pengaturan
        </a>
        <a href="{{ route('admin.testimonials.index') }}"
           class="flex items-center gap-2 px-3 py-2.5 rounded-[5px] text-xs font-bold {{ request()->routeIs('admin.testimonials.*') ? 'bg-[#fff293] text-[#163d27] font-extrabold' : 'text-[#2f4838] hover:bg-[#f5f6ee]' }}">
            Testimoni
        </a>

        <!-- Mobile User Info & Logout -->
        <div class="pt-4 border-t border-[#dce1d5] mt-3 space-y-2">
            <div class="flex items-center gap-2.5 px-2">
                <div class="w-8 h-8 rounded-[5px] bg-[#fff293] border border-[#e5da85] text-[#163d27] font-extrabold text-xs flex items-center justify-center">
                    {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                </div>
                <div>
                    <div class="text-xs font-extrabold text-[#163d27]">{{ Auth::user()->name }}</div>
                    <div class="text-[10px] text-[#435a48]">{{ Auth::user()->email }}</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full mt-2 py-2.5 text-center bg-rose-50 text-rose-700 rounded-[5px] text-xs font-extrabold hover:bg-rose-100 transition">
                    🚪 Keluar (Log Out)
                </button>
            </form>
        </div>
    </div>
</nav>
