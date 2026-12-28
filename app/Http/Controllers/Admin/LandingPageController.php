<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LandingPageContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class LandingPageController extends Controller
{
    public function index()
    {
        $content = LandingPageContent::firstOrNew([]);
        return view('admin.landing-page', compact('content'));
    }

    public function update(Request $request)
    {
        $content = LandingPageContent::firstOrNew([]);

        $data = $request->validate([
            'hero_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'remove_hero_image' => 'sometimes|boolean',
            'hero_title' => 'required|string|max:255',
            'hero_title_en' => 'nullable|string',
            'hero_subtitle' => 'required|string|max:255',
            'hero_subtitle_en' => 'nullable|string',
            'hero_cta_text' => 'required|string',
            'hero_cta_text_en' => 'nullable|string',
            'hero_cta_link' => ['required', 'string', 'max:255', 'regex:~^(?:https?://|/(?![/\\\\])|#)~i'],
            'benefits_title' => 'required|string',
            'benefits_title_en' => 'nullable|string',
            'benefits_content' => 'required|string',
            'benefits_content_en' => 'nullable|string',
            'ingredients_title' => 'required|string',
            'ingredients_title_en' => 'nullable|string',
            'ingredients_content' => 'required|string',
            'ingredients_content_en' => 'nullable|string',
        ], [
            'hero_image.*' => 'Gunakan gambar JPG, PNG, atau WebP hingga 2 MB.',
            'hero_cta_link.regex' => 'Gunakan URL https://, jalur seperti /katalog, atau tautan seperti #beli.',
        ]);

        $previous = $content->hero_image;
        unset($data['remove_hero_image'], $data['hero_image']);
        if ($request->hasFile('hero_image')) {
            $path = $request->file('hero_image')->store('banners', 'public');
            if (!$path) {
                return back()->withInput()->withErrors(['hero_image' => 'Gambar gagal disimpan. Silakan coba lagi.']);
            }
            $data['hero_image'] = $path;
        } elseif ($request->boolean('remove_hero_image')) {
            $data['hero_image'] = null;
        }

        $content->fill($data)->save();
        Cache::forget('landing_content');

        // Only retire uploads managed by this form, never shared product assets.
        if ($previous && str_starts_with($previous, 'banners/') && $previous !== $content->hero_image) {
            Storage::disk('public')->delete($previous);
        }

        return back()->with('success', 'Konten Home berhasil diperbarui!');
    }
}
