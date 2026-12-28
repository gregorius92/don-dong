@php
    $en = app()->getLocale() === 'en';
    $live = isset($content);
    $dondongLinks = array_replace([
        'catalog' => route('products.catalog'),
        'stores' => route('stores.index'),
        'testimonials' => route('home').'#testimonials',
        'shopee' => 'https://shopee.co.id/kedondongshop',
        'tokopedia' => 'https://tokopedia.com/dondongkedondong',
        'tiktok' => $settings['tiktok_url'] ?? 'https://www.tiktok.com/@dondong_kedondong',
        'instagram' => $settings['instagram_url'] ?? 'https://www.instagram.com/dondong_kedondong/',
        'all_shops' => 'https://linktr.ee/dondongkedondong',
    ], $dondongLinks ?? []);
@endphp
<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#f9ef8b">
<meta name="description" content="Kenali Don Dong, minuman rasa kedondong dan yogurt. Lihat pilihan produk dan tempat membelinya.">
<title>{{ $settings[$en ? 'meta_title_en' : 'meta_title'] ?? 'Don Dong | Segarnya Kedondong' }}</title>
<link rel="canonical" href="{{ route('home') }}">
<meta property="og:image" content="{{ asset('dondong/assets/product.png') }}">
<meta name="twitter:card" content="summary_large_image">
@if(!$live)
<meta name="robots" content="noindex">
@endif
<link rel="icon" href="{{ asset('dondong/assets/logo_dondong_official_asli.svg') }}" type="image/svg+xml">
<link rel="stylesheet" href="{{ asset('dondong/style.css') }}">
@if($live)
<link rel="stylesheet" href="{{ asset('css/dondong.css') }}">
@endif
</head>
<body>
<a class="skip" href="#main">Lewati navigasi</a>
@include('partials.public-header', ['base' => ''])
<main id="main" @if($live) data-scroll-story @endif>
  @if($live)
    @include('dondong.banner')
  @else
  <section class="hero story" id="home" aria-label="Kenali Don Dong">
    <div class="story-sticky">
      <div class="hero-inner shell">
        <div class="story-copy">
          <div class="story-chapter active" data-story-chapter="0">
            <p class="hero-label" data-en="Kedondong & yogurt">Kedondong &amp; yogurt</p>
            <h1 data-en="After a spicy meal?|Refresh with Dong!">Habis makan pedas?<br><span>Segerin, Dong!</span></h1>
            <p class="chapter-description" data-en="Enjoy the distinctive sweet and sour taste of kedondong blended with yogurt. Best enjoyed chilled.">Rasa asam-manis kedondong dengan yogurt. Makin nikmat disajikan dingin.</p>
            <div class="hero-actions">
              <a class="btn" href="#produk" data-en="Explore products">Lihat Produk</a>
              <a class="story-link" href="#beli" data-en="Where to buy">Tempat Membeli</a>
            </div>
          </div>
          <div class="story-chapter" data-story-chapter="1" aria-hidden="true">
            <h2 data-en="Sweet and tangy.|Distinctly kedondong.">Asam manis,<br><span>khas kedondong.</span></h2>
            <p class="chapter-description" data-en="A familiar tropical fruit meets refreshing yogurt in a drink to enjoy with your favourite food.">Karakter buah kedondong yang segar berpadu dengan yogurt. Pas untuk menemani makanan favoritmu.</p>
            <div class="hero-actions">
              <a class="btn" href="#rasa" data-en="Get to know Dong">Kenali Dong</a>
            </div>
          </div>
          <div class="story-chapter" data-story-chapter="2" aria-hidden="true">
            <h2 data-en="Your favourite|Dong, your way.">Pilih Dong<br><span>favoritmu.</span></h2>
            <p class="chapter-description" data-en="From powdered drinks to ready-to-drink bottles, discover the range of Don Dong products.">Dari minuman serbuk hingga botol siap minum, temukan produk Don Dong pilihanmu.</p>
            <div class="hero-actions">
              <a class="btn" href="#produk" data-en="Explore the range">Jelajahi Produk</a>
              <a class="story-link" href="#beli" data-en="Buy Dong">Beli Dong</a>
            </div>
          </div>
        </div>
        <div class="hero-media product-stage" aria-label="Kemasan produk Don Dong">
          <div class="art-disc" aria-hidden="true"></div>
          <div class="scene-space">
            <div class="fruit-plane" aria-hidden="true"><img src="{{ asset('dondong/assets/ingredients.png') }}" width="640" height="640" alt="" decoding="async"></div>
            <div class="scene-shadow" aria-hidden="true"></div>
            <div class="pack-world">
              <div class="hero-pack">
                <img class="packshot" src="{{ asset('dondong/assets/product.png') }}" width="1810" height="2560" alt="Kemasan Don Dong sachet, Munsuri Dong Timun Suri, dan Don Dong Ambarella Kiamboy" fetchpriority="high" decoding="async">
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="story-controls shell" aria-label="Navigasi cerita Don Dong">
        <div class="scroll-guide"><span class="scroll-glyph" aria-hidden="true"></span><span data-en="Scroll to explore">Gulir untuk menjelajahi</span></div>
        <div class="chapter-nav" role="group" aria-label="Pilih bagian cerita">
          <button type="button" data-chapter="0" aria-pressed="true"><span class="chapter-track"><span></span></span><span data-en="Dong">Dong</span></button>
          <button type="button" data-chapter="1" aria-pressed="false"><span class="chapter-track"><span></span></span><span data-en="Taste">Rasa</span></button>
          <button type="button" data-chapter="2" aria-pressed="false"><span class="chapter-track"><span></span></span><span data-en="Products">Produk</span></button>
        </div>
      </div>
    </div>
  </section>
  @endif
  <section class="products section" id="produk">
    <div class="shell">
      <div class="section-head">
        <h2 data-en="Find your favourite Dong">Pilih Dong favoritmu.</h2>
        <a class="text-link catalog" href="{{ $dondongLinks['catalog'] }}" target="_blank" rel="noopener" data-en="View full catalogue">Lihat Katalog Lengkap</a>
      </div>
      <div class="product-layout">
        <div class="product-photo">
          <div class="product-image" data-focus="all">
            <img src="{{ asset('dondong/assets/product.png') }}" width="1810" height="2560" alt="Koleksi kemasan Don Dong" loading="lazy">
          </div>
        </div>
        <div class="product-select">
          @if($live && $products->isNotEmpty())
            @foreach($products->take(3) as $product)
              <div class="product-option {{ $loop->first ? 'selected' : '' }}" data-product="{{ $loop->index }}"
                   data-photo="{{ $product->image_path ? asset('storage/'.$product->image_path) : '' }}">
                <button aria-expanded="{{ $loop->first ? 'true' : 'false' }}" type="button" aria-controls="product-detail-{{ $loop->index }}">
                  <span class="product-title">
                    <b>{{ $product->translate('name') }}</b>
                    <small>{{ $product->price_display }}</small>
                  </span>
                  <span class="plus" aria-hidden="true">{{ $loop->first ? '−' : '+' }}</span>
                </button>
                <div class="product-detail" id="product-detail-{{ $loop->index }}" @unless($loop->first) hidden @endunless>
                  <p>{{ $product->translate('description') }}</p>
                  <a href="#beli" class="text-link" data-en="Where to buy">Tempat Membeli</a>
                </div>
              </div>
            @endforeach
          @else
          <div class="product-option selected" data-product="0">
            <button aria-expanded="true" type="button" aria-controls="product-detail-0">
              <span class="product-title">
                <b>Don Dong</b>
                <small data-en="Sweet ambarella, papaya & yogurt">Sweet Kedondong, Pepaya &amp; Yogurt</small>
              </span><span class="plus" aria-hidden="true">−</span>
            </button>
            <div class="product-detail" id="product-detail-0">
              <p data-en="A powdered drink with the taste of ambarella, papaya extract and yogurt, available in convenient sachets.">Minuman serbuk rasa kedondong dengan ekstrak pepaya dan yogurt, dalam kemasan sachet praktis.</p>
              <a href="#beli" class="text-link" data-en="Where to buy">Tempat Membeli</a>
            </div>
          </div>
          <div class="product-option" data-product="1">
            <button aria-expanded="false" type="button" aria-controls="product-detail-1">
              <span class="product-title"><b>Munsuri Dong</b><small>Timun Suri + Yogurt</small></span><span class="plus" aria-hidden="true">+</span>
            </button>
            <div class="product-detail" id="product-detail-1" hidden>
              <p data-en="The taste of timun suri and yogurt, in a larger pack. Prepare according to the package instructions.">Minuman rasa timun suri dan yogurt dalam kemasan besar. Sajikan sesuai petunjuk pada kemasan.</p>
              <a href="#beli" class="text-link" data-en="Where to buy">Tempat Membeli</a>
            </div>
          </div>
          <div class="product-option" data-product="2">
            <button aria-expanded="false" type="button" aria-controls="product-detail-2">
              <span class="product-title"><b>Don Dong Botol</b><small>Ambarella Kiamboy &amp; Yogurt</small></span><span class="plus" aria-hidden="true">+</span>
            </button>
            <div class="product-detail" id="product-detail-2" hidden>
              <p data-en="A ready-to-drink beverage with ambarella, kiamboy and yogurt in a bottle.">Minuman siap minum rasa kedondong, kiamboy dan yogurt dalam kemasan botol.</p>
              <a href="#beli" class="text-link" data-en="Where to buy">Tempat Membeli</a>
            </div>
          </div>
          @endif
        </div>
      </div>
    </div>
  </section>
  <section class="taste" id="rasa">
    <div class="taste-inner shell">
      <div class="taste-img"><img src="{{ !empty($content->ingredients_image) ? asset('storage/'.$content->ingredients_image) : asset('dondong/assets/ingredients.png') }}" width="640" height="640" alt="Buah kedondong hijau" loading="lazy"></div>
      <div class="taste-copy">
        <h2 data-en="The distinctive taste of kedondong">Asam manis<br>khas kedondong.</h2>
        <p data-en="Kedondong is a familiar tropical fruit in Indonesia, known for its refreshing sweet and sour taste. Dong brings that distinctive flavour together with yogurt in a drink you can enjoy with your favourite food.">Kedondong adalah buah tropis yang akrab dengan lidah Indonesia. Rasanya yang asam-manis berpadu dengan yogurt dalam minuman Don Dong, cocok dinikmati bersama makanan favoritmu.</p>
        <p data-en="Discover the range of powdered and ready-to-drink products.">Tersedia dalam pilihan minuman serbuk dan siap minum.</p>
        @if($live && $content->translate('ingredients_content'))
          <details>
            <summary>{{ $content->translate('ingredients_title') ?: __('messages.nav_story') }}</summary>
            <p>{{ $content->translate('ingredients_content') }}</p>
          </details>
        @endif
        @if($live && $content->translate('benefits_content'))
          <details>
            <summary>{{ $content->translate('benefits_title') ?: __('messages.nav_taste') }}</summary>
            <p>{{ $content->translate('benefits_content') }}</p>
          </details>
        @endif
        <a class="btn" href="#produk" data-en="Explore products">Kenali Produk</a>
      </div>
    </div>
  </section>
  <div id="channel"></div>
  <section id="beli" class="buy section">
    <div class="shell">
      <div class="section-head">
        <div><h2 data-en="Where to buy Don Dong">Beli Don Dong</h2>
        <p data-en="Shop online or find a store near you.">Belanja online atau cari toko terdekat.</p></div>
        <a class="text-link all-links" href="{{ $dondongLinks['all_shops'] }}" target="_blank" rel="noopener" data-en="All shopping channels">Semua Kanal Pembelian</a>
      </div>
      @if(!empty($settings['whatsapp_number']))
        <p><a class="text-link" href="https://wa.me/{{ $settings['whatsapp_number'] }}" target="_blank" rel="noopener">WhatsApp ↗</a></p>
      @endif
      <div class="channels">
        <a href="{{ $dondongLinks['shopee'] }}" target="_blank" rel="noopener" class="channel shopee"><b>Shopee</b><span data-en="Shop online">Belanja</span></a>
        <a href="{{ $dondongLinks['tokopedia'] }}" target="_blank" rel="noopener" class="channel toko"><b>Tokopedia</b><span data-en="Shop online">Belanja</span></a>
        <a href="{{ $dondongLinks['tiktok'] }}" target="_blank" rel="noopener" class="channel tiktok"><b>TikTok</b><span>&#64;dondong_kedondong</span></a>
        <a href="{{ $dondongLinks['stores'] }}" class="channel store"><b data-en="Stores">Cari Toko</b><span data-en="Store locations">Lokasi Toko</span></a>
      </div>
    </div>
  </section>
  @if($live)
    @include('dondong.reviews')
  @endif
  <section class="faq section" id="faq">
    <div class="shell faq-inner">
      <div><h2 data-en="Frequently asked questions">Pertanyaan Umum</h2></div>
      <div class="faq-list">
        <details><summary data-en="What is Don Dong?">Apa itu Don Dong?</summary><p data-en="Don Dong is a range of drinks with the taste of ambarella and yogurt, available in powdered and bottled formats.">Don Dong adalah rangkaian minuman rasa kedondong dan yogurt, tersedia dalam pilihan minuman serbuk dan botol.</p></details>
        <details><summary data-en="How do I prepare the sachet drink?">Bagaimana cara menyajikan sachet Dong?</summary><p data-en="Follow the serving instructions on the sachet. It can be prepared with cold or warm water as directed on the package.">Ikuti petunjuk penyajian pada kemasan sachet. Sajikan dengan air dingin atau hangat sesuai petunjuk produk.</p></details>
        <details><summary data-en="Where can I buy Dong?">Di mana bisa membeli Dong?</summary><p><span data-en="See the shopping channels in">Lihat kanal pembelian di bagian</span> <a href="#beli" data-en="Buy Don Dong">Beli Don Dong</a>.</p></details>
        <details><summary data-en="Where can I learn about the ingredients?">Bagaimana mengetahui komposisi produk?</summary><p data-en="Check the ingredient and nutrition information on each product label.">Baca informasi komposisi dan nilai gizi pada label masing-masing produk.</p></details>
      </div>
    </div>
  </section>
</main>
<footer>
  <div class="shell footer-inner">
    <div class="footer-brand"><a href="#home"><img src="{{ asset('dondong/assets/logo_hero_dong.svg') }}" width="900" height="460" alt="Don Dong"></a></div>
    <div class="footer-links">
      <a href="#produk" data-en="Products">Produk</a>
      <a href="#rasa" data-en="About Dong">Tentang Dong</a>
      <a href="{{ $dondongLinks['stores'] }}" data-en="Find a store">Cari Toko</a>
      <a href="{{ $dondongLinks['testimonials'] }}" data-en="Customer stories">Testimoni</a>
    </div>
    <div class="footer-social">
      <b data-en="Follow Dong">Ikuti Dong</b>
      <a href="{{ $dondongLinks['instagram'] }}" target="_blank" rel="noopener">Instagram</a>
      <a href="{{ $dondongLinks['tiktok'] }}" target="_blank" rel="noopener">TikTok</a>
    </div>
  </div>
  <div class="shell copyright"><span>© 2026 Dong · PT Heavenly Nutrition</span><a href="#home" data-en="Back to top">Kembali ke atas</a></div>
</footer>
<script src="{{ asset('dondong/script.js') }}" defer></script>
@if($live)
<script src="{{ asset('dondong/scroll-story.js') }}" defer></script>
@endif
</body>
</html>
