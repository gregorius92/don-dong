<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\GlobalSetting;
use App\Models\LandingPageContent;
use App\Models\Product;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class LandingPageController extends Controller
{
    public function index()
    {
        $liveContent = LandingPageContent::firstOrNew([]);
        $draftPayload = $liveContent->draft_payload ?? [];
        $content = $this->mergedDraftContent($liveContent);
        $banners = Banner::orderBy('sort_order')->orderBy('id')->get();
        $draftBannersCount = $banners->where('is_published', false)->count();
        $hasDraft = !empty($draftPayload) || $draftBannersCount > 0;

        return view('admin.landing-page', compact('content', 'banners', 'hasDraft', 'draftBannersCount'));
    }

    public function update(Request $request)
    {
        $content = LandingPageContent::firstOrNew([]);

        $data = $request->validate([
            'benefits_title' => 'required|string',
            'benefits_title_en' => 'nullable|string',
            'benefits_content' => 'required|string',
            'benefits_content_en' => 'nullable|string',
            'ingredients_title' => 'required|string',
            'ingredients_title_en' => 'nullable|string',
            'ingredients_content' => 'required|string',
            'ingredients_content_en' => 'nullable|string',
        ]);

        $content->draft_payload = $data;
        $content->save();

        return back()->with('success', 'Perubahan disimpan sebagai Draft. Klik "Preview Landing Page" untuk melihat hasil sebelum dipublikasikan.');
    }

    public function preview()
    {
        $liveContent = LandingPageContent::firstOrNew([]);
        $content = $this->mergedDraftContent($liveContent);
        $products = Product::where('is_active', true)->get();
        $testimonials = Testimonial::where('is_visible', true)->get();
        $settings = GlobalSetting::pluck('value', 'key');
        $banners = Banner::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
        $isPreview = true;

        return view('dondong.home', compact('content', 'products', 'testimonials', 'settings', 'banners', 'isPreview'));
    }

    public function publish()
    {
        $content = LandingPageContent::firstOrNew([]);
        $draft = $content->draft_payload;

        if (!empty($draft) && is_array($draft)) {
            $content->fill($draft);
            $content->draft_payload = null;
            $content->save();
        }

        Banner::where('is_published', false)->update(['is_published' => true]);

        Cache::forget('landing_content');
        Cache::forget('landing_banners');

        return redirect()
            ->route('admin.landing-page.index')
            ->with('success', 'Semua perubahan & banner draft berhasil dipublikasikan ke Landing Page Public!');
    }

    public function discardDraft()
    {
        $content = LandingPageContent::first();
        if ($content && !empty($content->draft_payload)) {
            $content->draft_payload = null;
            $content->save();
        }

        $draftBanners = Banner::where('is_published', false)->get();
        foreach ($draftBanners as $banner) {
            $path = $banner->image_path;
            $banner->delete();
            if ($path && str_starts_with($path, 'banners/')) {
                Storage::disk('public')->delete($path);
            }
        }

        return redirect()
            ->route('admin.landing-page.index')
            ->with('success', 'Semua perubahan draft telah dibatalkan.');
    }

    public function storeBanner(Request $request)
    {
        $data = $request->validate([
            'image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
                'dimensions:min_width=1280,min_height=720',
                $this->bannerAspectRatioRule(),
            ],
            'alt_text' => 'nullable|string|max:255',
            'link_url' => ['nullable', 'string', 'max:255', 'regex:~^(?:https?://|/(?![/\\\\])|#)~i'],
            'sort_order' => 'nullable|integer|min:0|max:9999',
        ], [
            'image.required' => 'Pilih file gambar banner terlebih dahulu.',
            'image.dimensions' => 'Ukuran gambar banner minimal 1280 × 720 piksel.',
            'image.*' => 'Gunakan gambar JPG, PNG, atau WebP maksimal 2 MB dengan ukuran minimal 1280 × 720 piksel.',
            'link_url.regex' => 'Gunakan URL https://, jalur seperti /katalog, atau tautan seperti #beli.',
        ]);

        $path = $request->file('image')->store('banners', 'public');
        if (!$path) {
            return back()->withErrors(['image' => 'Gambar banner gagal disimpan. Silakan coba lagi.']);
        }

        Banner::create([
            'image_path' => $path,
            'alt_text' => $data['alt_text'] ?? null,
            'link_url' => $data['link_url'] ?? '#produk',
            'sort_order' => $data['sort_order'] ?? ((int) Banner::max('sort_order') + 1),
            'is_active' => true,
            'is_published' => false,
        ]);

        return back()->with('success', 'Banner baru disimpan sebagai Draft. Lihat di Preview sebelum publikasi.');
    }

    public function updateBanner(Request $request, Banner $banner)
    {
        $data = $request->validate([
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
                'dimensions:min_width=1280,min_height=720',
                $this->bannerAspectRatioRule(),
            ],
            'alt_text' => 'nullable|string|max:255',
            'link_url' => ['nullable', 'string', 'max:255', 'regex:~^(?:https?://|/(?![/\\\\])|#)~i'],
            'sort_order' => 'nullable|integer|min:0|max:9999',
            'is_active' => 'nullable|boolean',
        ], [
            'image.dimensions' => 'Ukuran gambar banner minimal 1280 × 720 piksel.',
            'image.*' => 'Gunakan gambar JPG, PNG, atau WebP maksimal 2 MB dengan ukuran minimal 1280 × 720 piksel.',
            'link_url.regex' => 'Gunakan URL https://, jalur seperti /katalog, atau tautan seperti #beli.',
        ]);

        $previous = $banner->image_path;
        $payload = [
            'alt_text' => $data['alt_text'] ?? $banner->alt_text,
            'link_url' => $data['link_url'] ?? '#produk',
            'sort_order' => $data['sort_order'] ?? $banner->sort_order,
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('banners', 'public');
            if (!$path) {
                return back()->withErrors(['image' => 'Gambar banner gagal diperbarui. Silakan coba lagi.']);
            }
            $payload['image_path'] = $path;
        }

        $banner->update($payload);
        if ($banner->is_published) {
            Cache::forget('landing_banners');
        }

        if ($previous && str_starts_with($previous, 'banners/') && $previous !== $banner->image_path) {
            Storage::disk('public')->delete($previous);
        }

        return back()->with('success', 'Banner berhasil diperbarui.');
    }

    public function destroyBanner(Banner $banner)
    {
        $wasPublished = $banner->is_published;
        $previous = $banner->image_path;
        $banner->delete();

        if ($wasPublished) {
            Cache::forget('landing_banners');
        }

        if ($previous && str_starts_with($previous, 'banners/')) {
            Storage::disk('public')->delete($previous);
        }

        return back()->with('success', 'Banner berhasil dihapus.');
    }

    private function bannerAspectRatioRule(): \Closure
    {
        return function (string $attribute, $value, \Closure $fail) {
            if (!$value || !method_exists($value, 'getRealPath')) {
                return;
            }
            $size = @getimagesize($value->getRealPath());
            if (!$size || empty($size[0]) || empty($size[1])) {
                return;
            }
            $ratio = $size[0] / $size[1];
            $targetRatio = 16 / 9;
            if (abs($ratio - $targetRatio) > 0.04) {
                $fail("Rasio gambar banner ({$size[0]}×{$size[1]} px) harus tepat 16:9 agar tampil pas di landing page tanpa terpotong/stretch (contoh: 1280×720, 1600×900, atau 1920×1080 px).");
            }
        };
    }

    private function mergedDraftContent(LandingPageContent $liveContent): LandingPageContent
    {
        $merged = $liveContent->replicate();
        $draft = $liveContent->draft_payload;
        if (!empty($draft) && is_array($draft)) {
            $merged->fill($draft);
        }

        return $merged;
    }
}
