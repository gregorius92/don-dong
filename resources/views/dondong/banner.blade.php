@php
    $title = $content->translate('hero_title') ?: ($en ? 'After a spicy meal? Refresh with Dong!' : 'Habis makan pedas? Segerin, Dong!');
    $target = match ($content->hero_cta_link) {
        null, '', '#', '#contact' => '#beli',
        '#products' => '#produk',
        default => $content->hero_cta_link,
    };

    $slides = [];

    if (isset($banners) && $banners->isNotEmpty()) {
        foreach ($banners as $banner) {
            $slides[] = [
                'image' => $banner->image_url,
                'alt' => $banner->alt_text ?: $title,
                'href' => $banner->link_url ?: '#produk',
            ];
        }
    } elseif (!empty($content->hero_image)) {
        $slides[] = [
            'image' => asset('storage/' . $content->hero_image),
            'alt' => $title,
            'href' => $target,
        ];
    }
@endphp

<section class="home-banner home-carousel-section" id="home" aria-label="{{ $en ? 'Don Dong Featured Banners' : 'Banner Utama Don Dong' }}">
    @if(count($slides) > 0)
        <div class="dd-carousel" data-dd-carousel>
            <div class="dd-carousel-viewport" role="region" aria-roledescription="carousel" aria-label="{{ $en ? 'Product Promotions' : 'Promo Produk Don Dong' }}">
                <div class="dd-carousel-track" data-carousel-track>
                    @foreach($slides as $index => $slide)
                        <div class="dd-carousel-slide" data-carousel-slide aria-hidden="{{ $index === 0 ? 'false' : 'true' }}">
                            <a href="{{ $slide['href'] }}" class="dd-carousel-link">
                                <img src="{{ $slide['image'] }}"
                                     alt="{{ $slide['alt'] }}"
                                     class="dd-carousel-fg"
                                     @if($index === 0) fetchpriority="high" @else loading="lazy" @endif
                                     decoding="async">
                            </a>
                        </div>
                    @endforeach
                </div>

                @if(count($slides) > 1)
                    <button type="button" class="dd-carousel-arrow dd-carousel-prev" data-carousel-prev aria-label="{{ $en ? 'Previous banner' : 'Banner sebelumnya' }}">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="15 18 9 12 15 6"></polyline>
                        </svg>
                    </button>
                    <button type="button" class="dd-carousel-arrow dd-carousel-next" data-carousel-next aria-label="{{ $en ? 'Next banner' : 'Banner berikutnya' }}">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </button>

                    <div class="dd-carousel-dots" role="tablist" aria-label="{{ $en ? 'Choose banner slide' : 'Pilih slide banner' }}">
                        @foreach($slides as $index => $slide)
                            <button type="button"
                                    class="dd-carousel-dot {{ $index === 0 ? 'is-active' : '' }}"
                                    data-carousel-dot="{{ $index }}"
                                    role="tab"
                                    aria-selected="{{ $index === 0 ? 'true' : 'false' }}"
                                    aria-label="{{ ($en ? 'Slide ' : 'Banner ') . ($index + 1) }}"></button>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    @else
        <div class="shell banner-layout">
            <div>
                <p class="hero-label" data-en="Kedondong & yogurt">Kedondong &amp; yogurt</p>
                <h1>{{ $title }}</h1>
                <p>{{ $content->translate('hero_subtitle') ?: __('messages.taste_desc') }}</p>
                <div class="hero-actions">
                    <a class="btn" href="{{ $target }}">{{ $content->translate('hero_cta_text') ?: ($en ? 'Buy Dong' : 'Beli Dong') }}</a>
                    <a class="story-link" href="#produk" data-en="Explore products">Lihat Produk</a>
                </div>
            </div>
            <div class="banner-pack">
                <img class="packshot" src="{{ asset('dondong/assets/product.png') }}" width="1810" height="2560" alt="Don Dong" fetchpriority="high">
            </div>
        </div>
    @endif
</section>

@if(count($slides) > 1)
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-dd-carousel]').forEach(function (root) {
        const track = root.querySelector('[data-carousel-track]');
        const slides = Array.from(root.querySelectorAll('[data-carousel-slide]'));
        const dots = Array.from(root.querySelectorAll('[data-carousel-dot]'));
        const prevBtn = root.querySelector('[data-carousel-prev]');
        const nextBtn = root.querySelector('[data-carousel-next]');
        if (!track || slides.length < 2) return;

        let current = 0;
        let timer = null;
        let touchStartX = 0;
        let touchDeltaX = 0;
        const reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        function goTo(index) {
            current = (index + slides.length) % slides.length;
            track.style.transform = 'translate3d(-' + (current * 100) + '%, 0, 0)';
            slides.forEach(function (slide, i) {
                slide.setAttribute('aria-hidden', i === current ? 'false' : 'true');
            });
            dots.forEach(function (dot, i) {
                const active = i === current;
                dot.classList.toggle('is-active', active);
                dot.setAttribute('aria-selected', active ? 'true' : 'false');
            });
        }

        function startAuto() {
            if (reduceMotion) return;
            stopAuto();
            timer = window.setInterval(function () {
                goTo(current + 1);
            }, 5500);
        }

        function stopAuto() {
            if (timer !== null) {
                window.clearInterval(timer);
                timer = null;
            }
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', function () {
                goTo(current - 1);
                startAuto();
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', function () {
                goTo(current + 1);
                startAuto();
            });
        }

        dots.forEach(function (dot, i) {
            dot.addEventListener('click', function () {
                goTo(i);
                startAuto();
            });
        });

        root.addEventListener('mouseenter', stopAuto);
        root.addEventListener('mouseleave', startAuto);
        root.addEventListener('focusin', stopAuto);
        root.addEventListener('focusout', startAuto);

        root.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowLeft') {
                goTo(current - 1);
                startAuto();
            } else if (e.key === 'ArrowRight') {
                goTo(current + 1);
                startAuto();
            }
        });

        root.addEventListener('touchstart', function (e) {
            if (e.touches && e.touches.length === 1) {
                touchStartX = e.touches[0].clientX;
                touchDeltaX = 0;
                stopAuto();
            }
        }, { passive: true });

        root.addEventListener('touchmove', function (e) {
            if (e.touches && e.touches.length === 1) {
                touchDeltaX = e.touches[0].clientX - touchStartX;
            }
        }, { passive: true });

        root.addEventListener('touchend', function () {
            if (Math.abs(touchDeltaX) > 45) {
                goTo(touchDeltaX < 0 ? current + 1 : current - 1);
            }
            touchDeltaX = 0;
            startAuto();
        });

        startAuto();
    });
});
</script>
@endif
