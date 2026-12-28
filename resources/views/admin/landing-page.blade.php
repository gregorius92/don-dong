<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="font-display font-black text-2xl sm:text-3xl text-slate-900 tracking-tight">
                    Konten Landing Page
                </h1>
                <p class="text-xs text-slate-500 font-medium mt-0.5">
                    Kustomisasi narasi promosi, headline hero, manfaat vitamin kedondong, dan komposisi gizi
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.landing-page.preview') }}" target="_blank" class="px-4 py-2.5 rounded-[5px] bg-[#fff293] hover:bg-[#f5e46c] border border-[#e5da85] text-[#163d27] text-xs font-extrabold transition flex items-center gap-1.5">
                    <span>👁️</span> Preview Landing Page ↗
                </a>
                <a href="{{ route('home') }}" target="_blank" class="px-4 py-2.5 rounded-[5px] bg-white hover:bg-[#f5f6ee] border border-[#dce1d5] text-[#163d27] text-xs font-bold transition flex items-center gap-1.5">
                    <span>🌐</span> Website Public ↗
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8 sm:py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            @if($hasDraft)
                <div class="p-4 sm:p-5 rounded-xl bg-[#fff293] border border-[#e5da85] flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="space-y-1">
                        <div class="text-xs font-extrabold uppercase tracking-wider text-[#163d27] flex items-center gap-2">
                            <span>📝</span>
                            <span>Status: Ada Perubahan Draft (Belum Tayang di Public)</span>
                        </div>
                        <p class="text-xs text-[#314d37]">
                            Periksa tampilan di halaman Preview terlebih dahulu, lalu klik <strong>Publikasikan ke Public</strong> agar efektif di website utama.
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        <a href="{{ route('admin.landing-page.preview') }}" target="_blank"
                           class="px-4 py-2 rounded-[5px] bg-white hover:bg-[#fffae3] border border-[#dce1d5] text-[#163d27] text-xs font-bold transition">
                            👁️ Preview Draft ↗
                        </a>
                        <form action="{{ route('admin.landing-page.publish') }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="px-4 py-2 rounded-[5px] bg-[#164b2d] hover:bg-[#276541] text-white text-xs font-extrabold transition">
                                🚀 Publikasikan ke Public
                            </button>
                        </form>
                        <form action="{{ route('admin.landing-page.discard') }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="px-3.5 py-2 rounded-[5px] bg-rose-50 hover:bg-rose-100 border border-rose-200 text-rose-700 text-xs font-bold transition">
                                Batalkan Draft
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <div class="p-4 rounded-xl bg-[#f5f6ee] border border-[#dce1d5] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="text-xs font-bold text-[#163d27] flex items-center gap-2">
                        <span>🟢</span>
                        <span>Semua konten &amp; banner saat ini sudah tayang (Live) di website public.</span>
                    </div>
                    <a href="{{ route('admin.landing-page.preview') }}" target="_blank"
                       class="px-3.5 py-1.5 rounded-[5px] bg-white hover:bg-[#fffae3] border border-[#dce1d5] text-[#163d27] text-xs font-bold transition self-start sm:self-auto">
                        👁️ Buka Preview ↗
                    </a>
                </div>
            @endif

            @if(session('success'))
                <div class="p-4 bg-emerald-50 text-emerald-900 rounded-2xl border border-emerald-300 font-bold shadow-xs flex items-center gap-2 text-sm">
                    <span class="text-lg">✅</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <ul role="alert" class="rounded-xl bg-rose-50 border border-rose-200 p-4 text-sm text-rose-800 space-y-1">
                    @foreach($errors->all() as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            @endif

            <!-- Section 1: Hero Banner Carousel CRUD -->
            <div class="bg-white rounded-2xl border border-[#dce1d5] shadow-xs p-6 sm:p-8 space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-[#dce1d5] pb-4">
                    <div>
                        <h2 class="text-lg font-extrabold text-[#163d27] flex items-center gap-2.5">
                            <span class="p-2 rounded-lg bg-[#fff293] border border-[#e5da85] text-base">🖼️</span>
                            <span>1. Manajemen Banner Utama (Carousel)</span>
                        </h2>
                        <p class="text-xs text-[#435a48] mt-1">
                            Tambah banner baru, ganti gambar eksisting, atur urutan tampil, atau hapus banner yang tidak dipakai.
                        </p>
                        <p class="text-[11px] font-bold text-[#164b2d] mt-1">
                            Ketentuan ukuran &amp; rasio: <strong>Rasio wajib 16:9</strong> (minimal 1280 × 720 px; rekomendasi 1600 × 900 atau 1920 × 1080 px), format JPG/PNG/WebP, maks 2 MB. Gambar di luar rasio 16:9 atau di bawah ukuran minimal akan otomatis ditolak agar tidak stretch/terpotong di landing page.
                        </p>
                    </div>
                    <span class="text-xs font-bold text-[#164b2d] bg-[#fffae3] border border-[#dce1d5] px-3 py-1 rounded-[5px] self-start sm:self-auto">
                        {{ $banners->count() }} Banner Tersimpan
                    </span>
                </div>

                <!-- Existing Banners List -->
                <div class="space-y-4">
                    @forelse($banners as $banner)
                        <div class="rounded-xl border border-[#dce1d5] bg-[#fcfcfa] p-4 sm:p-5 space-y-4" x-data="{ confirmDelete: false }">
                            <div class="grid grid-cols-1 md:grid-cols-12 gap-5 items-start">
                                <!-- Banner Preview -->
                                <div class="md:col-span-5 space-y-2">
                                    <div class="relative aspect-video rounded-lg overflow-hidden border border-[#dce1d5] bg-[#fff293]">
                                        <img src="{{ $banner->image_url }}"
                                             alt="{{ $banner->alt_text ?: 'Banner Don Dong' }}"
                                             class="w-full h-full object-cover">
                                        <span class="absolute top-2 left-2 px-2 py-0.5 rounded-[4px] text-[10px] font-extrabold uppercase tracking-wider {{ $banner->is_active ? 'bg-[#164b2d] text-[#fff293]' : 'bg-slate-700 text-white' }}">
                                            {{ $banner->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                        @if(!$banner->is_published)
                                            <span class="absolute top-2 right-2 px-2 py-0.5 rounded-[4px] text-[10px] font-extrabold uppercase tracking-wider bg-[#fff293] text-[#163d27] border border-[#e5da85]">
                                                Draft
                                            </span>
                                        @endif
                                    </div>
                                    <div class="text-[11px] text-[#435a48] truncate">
                                        File: <span class="font-semibold">{{ basename($banner->image_path) }}</span>
                                    </div>
                                </div>

                                <!-- Edit / Replace Form -->
                                <div class="md:col-span-7 space-y-3">
                                    <form action="{{ route('admin.landing-page.banners.update', $banner) }}"
                                          method="POST"
                                          enctype="multipart/form-data"
                                          class="space-y-3">
                                        @csrf

                                        <div>
                                            <label class="block text-xs font-extrabold uppercase tracking-wider text-[#163d27] mb-1">
                                                Ganti Gambar (Opsional — min. 1280×720 px, rasio 16:9)
                                            </label>
                                            <input type="file"
                                                   name="image"
                                                   data-banner-validate
                                                   accept="image/jpeg,image/png,image/webp"
                                                   class="block w-full text-xs text-[#163d27] file:mr-3 file:py-2 file:px-3 file:rounded-[5px] file:border file:border-[#dce1d5] file:text-xs file:font-bold file:bg-[#fffae3] file:text-[#163d27] hover:file:bg-[#fff293]">
                                            <p class="hidden mt-1 text-[11px] font-bold text-rose-700" data-banner-error></p>
                                        </div>

                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                            <div>
                                                <label class="block text-xs font-extrabold uppercase tracking-wider text-[#163d27] mb-1">
                                                    Deskripsi / Alt Text
                                                </label>
                                                <input type="text"
                                                       name="alt_text"
                                                       value="{{ $banner->alt_text }}"
                                                       placeholder="Keterangan gambar banner">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-extrabold uppercase tracking-wider text-[#163d27] mb-1">
                                                    Link Tujuan Klik
                                                </label>
                                                <input type="text"
                                                       name="link_url"
                                                       value="{{ $banner->link_url }}"
                                                       placeholder="#produk, #beli, /katalog">
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-2 gap-3 items-center">
                                            <div>
                                                <label class="block text-xs font-extrabold uppercase tracking-wider text-[#163d27] mb-1">
                                                    Urutan
                                                </label>
                                                <input type="number"
                                                       name="sort_order"
                                                       min="0"
                                                       value="{{ $banner->sort_order }}">
                                            </div>
                                            <div class="pt-5">
                                                <label class="inline-flex items-center gap-2 text-xs font-bold text-[#163d27] cursor-pointer">
                                                    <input type="checkbox" name="is_active" value="1" {{ $banner->is_active ? 'checked' : '' }}>
                                                    <span>Tampilkan di Carousel</span>
                                                </label>
                                            </div>
                                        </div>

                                        <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-[#dce1d5]">
                                            <button type="submit"
                                                    class="px-4 py-2 rounded-[5px] bg-[#164b2d] hover:bg-[#276541] text-white text-xs font-bold transition">
                                                Simpan Perubahan
                                            </button>

                                            <button type="button"
                                                    x-show="!confirmDelete"
                                                    @click="confirmDelete = true"
                                                    class="px-3.5 py-2 rounded-[5px] border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold transition">
                                                Hapus Banner
                                            </button>
                                        </div>
                                    </form>

                                    <!-- Inline Delete Confirmation -->
                                    <div x-show="confirmDelete" x-cloak class="p-3 rounded-lg bg-rose-50 border border-rose-200 flex flex-wrap items-center justify-between gap-2">
                                        <span class="text-xs font-bold text-rose-900">Yakin ingin menghapus banner ini?</span>
                                        <div class="flex items-center gap-2">
                                            <button type="button"
                                                    @click="confirmDelete = false"
                                                    class="px-3 py-1.5 rounded-[5px] bg-white border border-[#dce1d5] text-xs font-bold text-[#163d27]">
                                                Batal
                                            </button>
                                            <form action="{{ route('admin.landing-page.banners.destroy', $banner) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="px-3 py-1.5 rounded-[5px] bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold">
                                                    Ya, Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 rounded-xl border border-dashed border-[#dce1d5] bg-[#fffae3] text-center text-xs font-bold text-[#435a48]">
                            Belum ada banner. Silakan tambahkan banner baru di bawah.
                        </div>
                    @endforelse
                </div>

                <!-- Add New Banner Form -->
                <div class="pt-4 border-t border-[#dce1d5]">
                    <h3 class="text-sm font-extrabold text-[#163d27] mb-3 flex items-center gap-2">
                        <span>➕</span> Tambah Banner Baru
                    </h3>
                    <form action="{{ route('admin.landing-page.banners.store') }}"
                          method="POST"
                          enctype="multipart/form-data"
                          class="rounded-xl border border-[#dce1d5] bg-[#f5f6ee] p-4 sm:p-5 space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-start">
                            <div class="space-y-2">
                                <label for="new_banner_image" class="block text-xs font-extrabold uppercase tracking-wider text-[#163d27]">
                                    Upload Gambar Banner (min. 1280×720 px, rasio 16:9, maks 2 MB)
                                </label>
                                <input type="file"
                                       id="new_banner_image"
                                       name="image"
                                       required
                                       data-banner-validate
                                       accept="image/jpeg,image/png,image/webp"
                                       class="block w-full text-xs text-[#163d27] file:mr-3 file:py-2 file:px-3 file:rounded-[5px] file:border file:border-[#dce1d5] file:text-xs file:font-bold file:bg-white file:text-[#163d27] hover:file:bg-[#fff293]">
                                <p class="hidden text-[11px] font-bold text-rose-700" data-banner-error></p>
                                <img id="new-banner-preview" class="w-full rounded-lg border border-[#dce1d5] aspect-video object-cover hidden" alt="Pratinjau banner baru">
                            </div>
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-xs font-extrabold uppercase tracking-wider text-[#163d27] mb-1">
                                        Deskripsi / Alt Text
                                    </label>
                                    <input type="text" name="alt_text" placeholder="Contoh: Promo Varian Baru Don Dong">
                                </div>
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-extrabold uppercase tracking-wider text-[#163d27] mb-1">
                                            Link Tujuan
                                        </label>
                                        <input type="text" name="link_url" value="#produk" placeholder="#produk, #beli, /katalog">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-extrabold uppercase tracking-wider text-[#163d27] mb-1">
                                            Urutan
                                        </label>
                                        <input type="number" name="sort_order" min="0" value="{{ ($banners->max('sort_order') ?? 0) + 1 }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit"
                                    class="px-5 py-2.5 rounded-[5px] bg-[#164b2d] hover:bg-[#276541] text-white text-xs font-bold transition">
                                + Tambah Banner ke Carousel
                            </button>
                        </div>
                    </form>
                    <script>
                        (() => {
                            const newInput = document.getElementById('new_banner_image');
                            const preview = document.getElementById('new-banner-preview');

                            document.querySelectorAll('input[data-banner-validate]').forEach((input) => {
                                const errorEl = input.parentElement.querySelector('[data-banner-error]');
                                let tempUrl;

                                input.addEventListener('change', () => {
                                    if (tempUrl) URL.revokeObjectURL(tempUrl);
                                    if (errorEl) {
                                        errorEl.textContent = '';
                                        errorEl.classList.add('hidden');
                                    }

                                    const file = input.files[0];
                                    if (!file) {
                                        if (input === newInput && preview) preview.classList.add('hidden');
                                        return;
                                    }

                                    tempUrl = URL.createObjectURL(file);
                                    const img = new Image();
                                    img.onload = () => {
                                        const w = img.naturalWidth;
                                        const h = img.naturalHeight;
                                        const ratio = w / h;

                                        if (w < 1280 || h < 720 || Math.abs(ratio - (16 / 9)) > 0.04) {
                                            if (errorEl) {
                                                errorEl.textContent = `Gambar ditolak (${w}×${h} px). Wajib rasio 16:9 dan minimal 1280×720 px (contoh: 1600×900 atau 1920×1080 px) agar tidak stretch.`;
                                                errorEl.classList.remove('hidden');
                                            }
                                            input.value = '';
                                            if (input === newInput && preview) preview.classList.add('hidden');
                                            URL.revokeObjectURL(tempUrl);
                                            return;
                                        }

                                        if (input === newInput && preview) {
                                            preview.src = tempUrl;
                                            preview.classList.remove('hidden');
                                        }
                                    };
                                    img.src = tempUrl;
                                });
                            });
                        })();
                    </script>
                </div>
            </div>

            <form action="{{ route('admin.landing-page.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf

                <!-- Section 2: Manfaat & Keunggulan -->
                <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 sm:p-8 space-y-6">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                        <h2 class="text-lg font-black text-slate-900 flex items-center gap-2.5">
                            <span class="p-2 rounded-xl bg-emerald-100 text-emerald-800 text-base">🌟</span>
                            <span>2. Manfaat & Khasiat Kedondong</span>
                        </h2>
                        <span class="text-xs font-bold text-slate-400">Nutrisi Vitamin C & Antioksidan</span>
                    </div>
                    
                    <div class="space-y-5">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-1.5 flex items-center justify-between">
                                    <span>Judul Manfaat (Indonesia)</span>
                                    <span class="text-[10px] font-bold text-slate-500 bg-slate-100 px-2 py-0.5 rounded">🇮🇩 ID</span>
                                </label>
                                <input type="text"
                                       name="benefits_title"
                                       value="{{ old('benefits_title', $content->benefits_title) }}"
                                       class="w-full rounded-xl bg-white text-slate-900 placeholder-slate-400 font-semibold text-sm border-slate-300 shadow-xs focus:border-emerald-600 focus:ring-emerald-600">
                            </div>
                            <div>
                                <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-1.5 flex items-center justify-between">
                                    <span>Judul Manfaat (English)</span>
                                    <span class="text-[10px] font-bold text-slate-500 bg-slate-100 px-2 py-0.5 rounded">🇬🇧 EN</span>
                                </label>
                                <input type="text"
                                       name="benefits_title_en"
                                       value="{{ old('benefits_title_en', $content->benefits_title_en) }}"
                                       class="w-full rounded-xl bg-white text-slate-900 placeholder-slate-400 font-semibold text-sm border-slate-300 shadow-xs focus:border-emerald-600 focus:ring-emerald-600">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-1.5 flex items-center justify-between">
                                    <span>Deskripsi Ringkas Manfaat (Indonesia)</span>
                                    <span class="text-[10px] font-bold text-slate-500 bg-slate-100 px-2 py-0.5 rounded">🇮🇩 ID</span>
                                </label>
                                <textarea name="benefits_content"
                                          rows="3"
                                          class="w-full rounded-xl bg-white text-slate-900 placeholder-slate-400 font-medium text-sm border-slate-300 shadow-xs focus:border-emerald-600 focus:ring-emerald-600 leading-relaxed">{{ old('benefits_content', $content->benefits_content) }}</textarea>
                            </div>
                            <div>
                                <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-1.5 flex items-center justify-between">
                                    <span>Deskripsi Ringkas Manfaat (English)</span>
                                    <span class="text-[10px] font-bold text-slate-500 bg-slate-100 px-2 py-0.5 rounded">🇬🇧 EN</span>
                                </label>
                                <textarea name="benefits_content_en"
                                          rows="3"
                                          class="w-full rounded-xl bg-white text-slate-900 placeholder-slate-400 font-medium text-sm border-slate-300 shadow-xs focus:border-emerald-600 focus:ring-emerald-600 leading-relaxed">{{ old('benefits_content_en', $content->benefits_content_en) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 3: Ingredients & Alami -->
                <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 sm:p-8 space-y-6">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                        <h2 class="text-lg font-black text-slate-900 flex items-center gap-2.5">
                            <span class="p-2 rounded-xl bg-green-100 text-green-800 text-base">🍃</span>
                            <span>3. Komposisi Alami (Ingredients)</span>
                        </h2>
                        <span class="text-xs font-bold text-slate-400">Buah Asli & Kemurnian Rasa</span>
                    </div>
                    
                    <div class="space-y-5">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-1.5 flex items-center justify-between">
                                    <span>Judul Komposisi (Indonesia)</span>
                                    <span class="text-[10px] font-bold text-slate-500 bg-slate-100 px-2 py-0.5 rounded">🇮🇩 ID</span>
                                </label>
                                <input type="text"
                                       name="ingredients_title"
                                       value="{{ old('ingredients_title', $content->ingredients_title) }}"
                                       class="w-full rounded-xl bg-white text-slate-900 placeholder-slate-400 font-semibold text-sm border-slate-300 shadow-xs focus:border-emerald-600 focus:ring-emerald-600">
                            </div>
                            <div>
                                <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-1.5 flex items-center justify-between">
                                    <span>Judul Komposisi (English)</span>
                                    <span class="text-[10px] font-bold text-slate-500 bg-slate-100 px-2 py-0.5 rounded">🇬🇧 EN</span>
                                </label>
                                <input type="text"
                                       name="ingredients_title_en"
                                       value="{{ old('ingredients_title_en', $content->ingredients_title_en) }}"
                                       class="w-full rounded-xl bg-white text-slate-900 placeholder-slate-400 font-semibold text-sm border-slate-300 shadow-xs focus:border-emerald-600 focus:ring-emerald-600">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-1.5 flex items-center justify-between">
                                    <span>Penjelasan Komposisi (Indonesia)</span>
                                    <span class="text-[10px] font-bold text-slate-500 bg-slate-100 px-2 py-0.5 rounded">🇮🇩 ID</span>
                                </label>
                                <textarea name="ingredients_content"
                                          rows="3"
                                          class="w-full rounded-xl bg-white text-slate-900 placeholder-slate-400 font-medium text-sm border-slate-300 shadow-xs focus:border-emerald-600 focus:ring-emerald-600 leading-relaxed">{{ old('ingredients_content', $content->ingredients_content) }}</textarea>
                            </div>
                            <div>
                                <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-1.5 flex items-center justify-between">
                                    <span>Penjelasan Komposisi (English)</span>
                                    <span class="text-[10px] font-bold text-slate-500 bg-slate-100 px-2 py-0.5 rounded">🇬🇧 EN</span>
                                </label>
                                <textarea name="ingredients_content_en"
                                          rows="3"
                                          class="w-full rounded-xl bg-white text-slate-900 placeholder-slate-400 font-medium text-sm border-slate-300 shadow-xs focus:border-emerald-600 focus:ring-emerald-600 leading-relaxed">{{ old('ingredients_content_en', $content->ingredients_content_en) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sticky Action Footer Bar -->
                <div class="bg-white rounded-2xl border border-[#dce1d5] shadow-sm p-4 sm:p-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <p class="text-xs text-[#435a48] font-medium">
                        Perubahan teks akan disimpan sebagai <strong>Draft</strong> dan dapat dicek di <strong>Preview</strong> sebelum dipublikasikan ke public.
                    </p>
                    <button type="submit"
                            class="w-full sm:w-auto px-8 py-3 bg-[#164b2d] text-white font-bold text-xs uppercase tracking-wider rounded-[5px] hover:bg-[#276541] transition">
                        Simpan ke Draft
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
