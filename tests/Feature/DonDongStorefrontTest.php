<?php

namespace Tests\Feature;

use Tests\TestCase;

class DonDongStorefrontTest extends TestCase
{
    public function test_home_has_a_static_banner_and_preview_retains_the_original_chapters()
    {
        foreach (['home', 'dondong.preview'] as $route) {
            $response = $this->get(route($route))->assertOk();
            $response->assertSee(asset('dondong/script.js'))
                ->assertSee(asset('dondong/assets/product.png'))
                ->assertSee(route('products.catalog'))
                ->assertSee(route('stores.index'));

            if ($route === 'home') {
                $response->assertSee('class="home-banner"', false)
                    ->assertDontSee('data-story-chapter', false)
                    ->assertSee(asset('dondong/scroll-story.js'));
            } else {
                foreach (range(0, 2) as $index) {
                    $response->assertSee('data-story-chapter="'.$index.'"', false)
                        ->assertSee('data-chapter="'.$index.'"', false);
                }
            }
        }
    }

    public function test_customer_reviews_are_available_on_the_live_page()
    {
        $this->get(route('home'))->assertOk()
            ->assertSee('id="testimonials"', false)
            ->assertSee('action="'.route('testimonials.store').'"', false);
    }
}
