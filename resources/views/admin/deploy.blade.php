<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="font-display font-extrabold text-2xl sm:text-3xl text-[#163d27] tracking-tight">
                    Deployment &amp; Migrasi Database
                </h1>
                <p class="text-xs text-[#435a48] font-medium mt-0.5">
                    Jalankan <code class="font-mono">php artisan migrate --force</code> dan bersihkan cache langsung dari browser (untuk shared hosting seperti InfinityFree)
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.logs.index') }}" class="px-4 py-2 rounded-[5px] bg-[#fff293] hover:bg-[#f5e46c] border border-[#e5da85] text-[#163d27] text-xs font-extrabold transition">
                    📄 Lihat Log Aplikasi
                </a>
                <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 rounded-[5px] bg-white hover:bg-[#f5f6ee] border border-[#dce1d5] text-[#163d27] text-xs font-bold transition">
                    &larr; Kembali ke Dashboard
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8 sm:py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="p-4 bg-[#fffae3] text-[#163d27] rounded-xl border border-[#e5da85] font-bold text-sm flex items-center gap-2">
                    <span>✅</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="p-4 bg-rose-50 text-rose-800 rounded-xl border border-rose-200 text-sm font-semibold">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @if(session('artisan_output'))
                <div class="bg-[#163d27] text-[#fff293] rounded-xl p-4 font-mono text-xs overflow-x-auto whitespace-pre-wrap border border-[#dce1d5]">{{ session('artisan_output') }}</div>
            @endif

            <!-- Action Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div class="bg-white rounded-xl border border-[#dce1d5] p-6 flex flex-col justify-between gap-4">
                    <div>
                        <h2 class="text-base font-extrabold text-[#163d27]">Jalankan Migrasi Database</h2>
                        <p class="text-xs text-[#435a48] mt-1 leading-relaxed">
                            Mengeksekusi migrasi tabel baru yang berstatus Pending di server tanpa perlu akses SSH.
                        </p>
                    </div>
                    <form action="{{ route('admin.deploy.migrate') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full py-2.5 px-4 rounded-[5px] bg-[#164b2d] hover:bg-[#276541] text-white text-xs font-bold transition">
                            🚀 Jalankan Migrate Sekarang
                        </button>
                    </form>
                </div>

                <div class="bg-white rounded-xl border border-[#dce1d5] p-6 flex flex-col justify-between gap-4">
                    <div>
                        <h2 class="text-base font-extrabold text-[#163d27]">Optimize Cache (Percepat)</h2>
                        <p class="text-xs text-[#435a48] mt-1 leading-relaxed">
                            Mengaktifkan cache config, route, dan Blade view agar loading website lebih cepat.
                        </p>
                    </div>
                    <form action="{{ route('admin.deploy.optimize') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full py-2.5 px-4 rounded-[5px] bg-[#fff293] hover:bg-[#f5e46c] border border-[#e5da85] text-[#163d27] text-xs font-extrabold transition">
                            ⚡ Optimize Website
                        </button>
                    </form>
                </div>

                <div class="bg-white rounded-xl border border-[#dce1d5] p-6 flex flex-col justify-between gap-4">
                    <div>
                        <h2 class="text-base font-extrabold text-[#163d27]">Bersihkan Cache Laravel</h2>
                        <p class="text-xs text-[#435a48] mt-1 leading-relaxed">
                            Menghapus cache konfigurasi, route, dan view setelah melakukan upload file baru via FTP.
                        </p>
                    </div>
                    <form action="{{ route('admin.deploy.clear-cache') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full py-2.5 px-4 rounded-[5px] bg-[#f5f6ee] hover:bg-[#fff293] border border-[#dce1d5] text-[#163d27] text-xs font-bold transition">
                            🧹 Clear All Cache
                        </button>
                    </form>
                </div>
            </div>

            <!-- Migration Status Output -->
            <div class="bg-white rounded-xl border border-[#dce1d5] p-6 space-y-3">
                <h2 class="text-sm font-extrabold uppercase tracking-wider text-[#163d27]">Status Migrasi Saat Ini</h2>
                <pre class="bg-[#f5f6ee] border border-[#dce1d5] rounded-lg p-4 text-xs font-mono text-[#163d27] overflow-x-auto leading-relaxed">{{ $statusOutput }}</pre>
            </div>
        </div>
    </div>
</x-app-layout>
