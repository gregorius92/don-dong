<?php

namespace Tests\Feature;

use App\Models\LandingPageContent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LandingBannerTest extends TestCase
{
    use RefreshDatabase;

    private function fields(): array
    {
        return [
            'hero_title' => 'Promo Dong',
            'hero_subtitle' => 'Segar',
            'hero_cta_text' => 'Pesan',
            'hero_cta_link' => '/katalog',
            'benefits_title' => 'Rasa',
            'benefits_content' => 'Asam manis',
            'ingredients_title' => 'Komposisi',
            'ingredients_content' => 'Kedondong',
        ];
    }

    public function test_admin_can_replace_and_reset_the_cached_banner()
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());
        $this->get(route('admin.landing-page.index'))->assertOk()->assertSee('name="hero_image"', false);
        $this->get('/')->assertOk()->assertSee('banner-layout');
        $url = route('admin.landing-page.update');

        foreach (['hero.png', 'ingredients.png'] as $file) {
            $upload = new UploadedFile(public_path('images/'.$file), $file, null, null, true);
            $this->post($url, $this->fields() + ['hero_image' => $upload])->assertSessionHasNoErrors();
            $path = LandingPageContent::first()->hero_image;
            Storage::disk('public')->assertExists($path);
            $this->assertCount(1, Storage::disk('public')->files('banners'));
            $this->get('/')->assertOk()->assertSee(asset('storage/'.$path))
                ->assertSee('href="/katalog"', false)->assertDontSee('banner-layout');
        }

        $this->post($url, $this->fields())->assertSessionHasNoErrors();
        $this->assertSame($path, LandingPageContent::first()->hero_image);
        $this->post($url, $this->fields() + ['remove_hero_image' => '1'])->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing($path);
        $this->get('/')->assertOk()->assertSee('banner-layout')->assertSee('Promo Dong');
    }

    public function test_banner_requires_authentication_and_a_valid_image()
    {
        $url = route('admin.landing-page.update');
        $this->post($url, $this->fields())->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create());
        $this->post($url, $this->fields() + ['hero_image' => UploadedFile::fake()->create('fake.txt')])
            ->assertSessionHasErrors('hero_image');
    }
}
