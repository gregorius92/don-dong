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
<meta name="description" content="Kenali Don Dong, rangkaian minuman kesegaran rasa buah tropis pilihan (kedondong, timun suri, dan varian lainnya) dengan yogurt. Lihat pilihan produk dan tempat membelinya.">
<title>{{ $settings[$en ? 'meta_title_en' : 'meta_title'] ?? 'Don Dong | Segarnya Buah Tropis & Yogurt' }}</title>
<link rel="canonical" href="{{ route('home') }}">
<meta property="og:image" content="{{ asset('dondong/assets/product.png') }}">
<meta name="twitter:card" content="summary_large_image">
@if(!$live)
<meta name="robots" content="noindex">
@endif
<link rel="icon" href="{{ asset('dondong/assets/logo_dong_new.png') }}" type="image/png">
<link rel="stylesheet" href="{{ asset('dondong/style.css') }}?v={{ filemtime(public_path('dondong/style.css')) }}">
@if($live)
<link rel="stylesheet" href="{{ asset('css/dondong.css') }}?v={{ filemtime(public_path('css/dondong.css')) }}">
@endif
</head>
<body>
@if(!empty($isPreview))
<div style="background:#164b2d;color:#fff;padding:10px 20px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;font-size:13px;border-bottom:2px solid #fff293;position:relative;z-index:100;">
  <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
    <span style="background:#fff293;color:#163d27;padding:3px 9px;border-radius:4px;font-weight:800;font-size:11px;text-transform:uppercase;letter-spacing:.08em;">Mode Preview Draft</span>
    <span>Ini adalah pratinjau Admin CMS sebelum perubahan tayang di website public.</span>
  </div>
  <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
    <a href="{{ route('admin.landing-page.index') }}" style="background:#fff;color:#163d27;padding:6px 14px;border-radius:5px;font-weight:700;font-size:12px;">&larr; Kembali ke Editor</a>
    <form action="{{ route('admin.landing-page.publish') }}" method="POST" style="margin:0;">
      @csrf
      <button type="submit" style="background:#fff293;color:#163d27;border:0;padding:6px 14px;border-radius:5px;font-weight:800;font-size:12px;cursor:pointer;">Publikasikan ke Public</button>
    </form>
  </div>
</div>
@endif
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
  <div class="dd-highlights" aria-label="Keunggulan Don Dong">
    <div class="shell dd-highlights-inner">
      <div class="dd-highlight-item">
        <span class="dd-highlight-dot" aria-hidden="true"></span>
        <span data-en="Real Tropical Fruit Extract">Ekstrak Buah Tropis Asli</span>
      </div>
      <div class="dd-highlight-item">
        <span class="dd-highlight-dot" aria-hidden="true"></span>
        <span data-en="Smooth Yogurt Blend">Perpaduan Yogurt Lembut</span>
      </div>
      <div class="dd-highlight-item">
        <span class="dd-highlight-dot" aria-hidden="true"></span>
        <span data-en="High Vitamin C">Tinggi Vitamin C</span>
      </div>
      <div class="dd-highlight-item">
        <span class="dd-highlight-dot" aria-hidden="true"></span>
        <span data-en="Certified Halal">100% Halal &amp; BPOM</span>
      </div>
    </div>
  </div>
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
  <section class="dd-benefits section" id="keunggulan">
    <div class="shell">
      <div class="section-head">
        <div>
          <p class="dd-eyebrow" data-en="Why Don Dong?">Kenapa Don Dong?</p>
          <h2 data-en="Freshness that completes every spicy bite.">Kesegaran yang melengkapi setiap suapan pedas.</h2>
        </div>
        <a class="text-link" href="#beli" data-en="Order now">Pesan Sekarang</a>
      </div>
      <div class="dd-feature-grid">
        <article class="dd-feature-card">
          <div class="dd-feature-icon" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 2a7 7 0 0 0-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 0 0-7-7z"/>
              <circle cx="12" cy="9" r="2.5"/>
            </svg>
          </div>
          <h3 data-en="Selected Tropical Fruits">Buah Tropis Pilihan</h3>
          <p data-en="Crafted from refreshing Indonesian fruits like kedondong, timun suri, and upcoming tropical variants.">Racikan rasa buah lokal seperti kedondong, timun suri, dan varian tropis lainnya yang akrab di lidah.</p>
        </article>
        <article class="dd-feature-card">
          <div class="dd-feature-icon" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/>
            </svg>
          </div>
          <h3 data-en="Creamy Yogurt Balance">Sensasi Yogurt Lembut</h3>
          <p data-en="Blended with smooth yogurt to keep your stomach comfortable after bold, spicy meals.">Sentuhan yogurt yang lembut menyeimbangkan rasa segar dan bikin perut terasa nyaman.</p>
        </article>
        <article class="dd-feature-card">
          <div class="dd-feature-icon" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="5"/>
              <line x1="12" y1="1" x2="12" y2="3"/>
              <line x1="12" y1="21" x2="12" y2="23"/>
              <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/>
              <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
              <line x1="1" y1="12" x2="3" y2="12"/>
              <line x1="21" y1="12" x2="23" y2="12"/>
            </svg>
          </div>
          <h3 data-en="Rich in Vitamin C">Sumber Vitamin C</h3>
          <p data-en="Packed with Vitamin C to help support your daily freshness and active lifestyle.">Mengandung Vitamin C yang membantu menjaga kesegaran tubuh di tengah aktivitas padat.</p>
        </article>
        <article class="dd-feature-card">
          <div class="dd-feature-icon" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/>
            </svg>
          </div>
          <h3 data-en="Spicy Food Companion">Tuntas Setelah Pedas</h3>
          <p data-en="Crafted as the go-to refreshment after seblak, geprek, bakso, or your favourite sambal.">Diracik khusus untuk menemani kuliner pedas favorit seperti seblak, geprek, atau bakso.</p>
        </article>
      </div>
    </div>
  </section>
  <section class="taste" id="rasa">
    <div class="taste-inner shell">
      <div class="taste-img"><img src="{{ !empty($content->ingredients_image) ? asset('storage/'.$content->ingredients_image) : asset('dondong/assets/ingredients.png') }}" width="640" height="640" alt="Buah kedondong hijau" loading="lazy"></div>
      <div class="taste-copy">
        <h2 data-en="Tropical fruit freshness|blended with yogurt.">Asam manis buah tropis,<br>berpadu yogurt.</h2>
        <p data-en="Starting from the iconic taste of kedondong, Don Dong crafts a refreshing range of Indonesian tropical fruit drinks—from kedondong to timun suri—blended smoothly with yogurt to pair with your favourite meals.">Berawal dari kesegaran ikonik buah kedondong, Don Dong menghadirkan rangkaian minuman buah tropis Nusantara seperti kedondong dan timun suri yang dipadukan lembut dengan yogurt, pas dinikmati bersama makanan favoritmu.</p>
        <p data-en="Available in convenient sachets, family packs, and ready-to-drink bottles.">Tersedia dalam pilihan minuman serbuk, kemasan keluarga, dan botol siap minum.</p>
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
  <section class="dd-ritual section" id="sajian">
    <div class="shell">
      <div class="section-head">
        <div>
          <p class="dd-eyebrow" data-en="How to Enjoy">Cara Nikmati</p>
          <h2 data-en="Best moments with Don Dong.">Momen paling pas minum Don Dong.</h2>
        </div>
        <a class="text-link" href="{{ $dondongLinks['catalog'] }}" data-en="See all formats">Lihat Semua Kemasan</a>
      </div>
      <div class="dd-ritual-grid">
        <div class="dd-ritual-card">
          <span class="dd-step">01</span>
          <h3 data-en="Serve Chilled Over Ice">Sajikan Dingin dengan Es</h3>
          <p data-en="Mix a sachet with cold water or pour chilled Don Dong bottle over ice cubes for maximum crispness.">Seduh sachet dengan air dingin atau tuang botol Don Dong dingin di atas es batu untuk kesegaran maksimal.</p>
        </div>
        <div class="dd-ritual-card">
          <span class="dd-step">02</span>
          <h3 data-en="Pair with Spicy Dishes">Pasangan Kuliner Pedas</h3>
          <p data-en="Enjoy alongside spicy noodles, grilled dishes, or street food to balance heat with sweet-tangy freshness.">Nikmati bersama hidangan pedas favorit agar rasa panas di mulut dan perut langsung terasa ringan.</p>
        </div>
        <div class="dd-ritual-card">
          <span class="dd-step">03</span>
          <h3 data-en="Anytime, Anywhere">Praktis untuk Setiap Momen</h3>
          <p data-en="Keep sachets at your desk, Munsuri Dong pouch for family gatherings, or grab a bottle on the go.">Sachet praktis untuk di kantor, kemasan Munsuri Dong untuk keluarga, atau botol siap minum saat bepergian.</p>
        </div>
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
  <section class="dd-cta-band section" aria-label="Ajakan belanja Don Dong">
    <div class="shell">
      <div class="dd-cta-card">
        <div class="dd-cta-copy">
          <p class="dd-eyebrow" data-en="Ready to Refresh?">Siap Segarkan Harimu?</p>
          <h2 data-en="Grab your favourite Don Dong today.">Dapatkan Don Dong favoritmu sekarang.</h2>
          <p data-en="Available on official online marketplaces and selected retail stores across Indonesia.">Tersedia di toko resmi Shopee, Tokopedia, TikTok Shop, serta gerai retail terdekat di kotamu.</p>
          <div class="hero-actions">
            <a class="btn" href="#beli" data-en="Shop Online">Belanja Online</a>
            <a class="story-link" href="{{ $dondongLinks['stores'] }}" data-en="Find Nearest Store">Cari Toko Terdekat</a>
          </div>
        </div>
        <div class="dd-cta-media">
          <img src="{{ asset('dondong/assets/product.png') }}" width="1810" height="2560" alt="Koleksi Produk Don Dong" loading="lazy">
        </div>
      </div>
    </div>
  </section>
  <section class="faq section" id="faq">
    <div class="shell faq-inner">
      <div><h2 data-en="Frequently asked questions">Pertanyaan Umum</h2></div>
      <div class="faq-list">
        <details><summary data-en="What is Don Dong?">Apa itu Don Dong?</summary><p data-en="Don Dong is a refreshing range of tropical fruit drinks blended with yogurt—starting from iconic kedondong to timun suri and other fruit variants—available in powdered and bottled formats.">Don Dong adalah rangkaian minuman kesegaran buah tropis pilihan yang dipadukan dengan yogurt—mulai dari varian ikonik kedondong, timun suri, hingga varian buah lainnya—dalam kemasan serbuk dan botol siap minum.</p></details>
        <details><summary data-en="What fruit flavours are available?">Varian rasa buah apa saja yang tersedia?</summary><p data-en="Currently you can enjoy Don Dong Kedondong, Munsuri Dong (Timun Suri + Yogurt), and Don Dong Ambarella Kiamboy Bottle, with more tropical fruit variants coming soon.">Saat ini tersedia Don Dong Kedondong, Munsuri Dong (Timun Suri + Yogurt), dan Don Dong Botol Ambarella Kiamboy, serta varian buah tropis lainnya yang terus berkembang.</p></details>
        <details><summary data-en="How do I prepare the sachet drink?">Bagaimana cara menyajikan sachet Dong?</summary><p data-en="Follow the serving instructions on the sachet. It can be prepared with cold or warm water as directed on the package.">Ikuti petunjuk penyajian pada kemasan sachet. Sajikan dengan air dingin atau hangat sesuai petunjuk produk.</p></details>
        <details><summary data-en="Where can I buy Dong?">Di mana bisa membeli Dong?</summary><p><span data-en="See the shopping channels in">Lihat kanal pembelian di bagian</span> <a href="#beli" data-en="Buy Don Dong">Beli Don Dong</a>.</p></details>
        <details><summary data-en="Where can I learn about the ingredients?">Bagaimana mengetahui komposisi produk?</summary><p data-en="Check the ingredient and nutrition information on each product label.">Baca informasi komposisi dan nilai gizi pada label masing-masing produk.</p></details>
      </div>
    </div>
  </section>
</main>
<footer class="dd-footer">
  <div class="shell dd-footer-grid">
    <div class="dd-footer-brand">
      <a href="#home" class="dd-footer-logo" aria-label="Don Dong — Beranda">
        <img src="{{ asset('dondong/assets/logo_dong_new.png') }}" width="1027" height="520" alt="Don Dong">
      </a>
      <p class="dd-footer-desc" data-en="A refreshing range of selected tropical fruit &amp; yogurt drinks by PT Heavenly Nutrition. Crafted to refresh every day, especially after spicy meals.">
        Rangkaian minuman buah tropis pilihan &amp; yogurt oleh <strong>PT Heavenly Nutrition</strong>. Dirancang untuk menyegarkan harimu, terutama setelah makan pedas.
      </p>
      <div class="dd-footer-badges">
        <span>Halal Indonesia</span>
        <span>BPOM RI</span>
        <span data-en="High Vitamin C">Tinggi Vitamin C</span>
      </div>
    </div>

    <div class="dd-footer-col">
      <h3 data-en="Explore">Jelajahi</h3>
      <ul>
        <li><a href="#home" data-en="Home">Beranda</a></li>
        <li><a href="#produk" data-en="Featured Products">Produk Pilihan</a></li>
        <li><a href="{{ $dondongLinks['catalog'] }}" data-en="Full Catalogue">Katalog Lengkap</a></li>
        <li><a href="#rasa" data-en="About Don Dong">Tentang Don Dong</a></li>
        <li><a href="#faq">FAQ</a></li>
      </ul>
    </div>

    <div class="dd-footer-col">
      <h3 data-en="Official Channels">Kanal Resmi</h3>
      <ul>
        <li><a href="{{ $dondongLinks['shopee'] }}" target="_blank" rel="noopener">Shopee Official ↗</a></li>
        <li><a href="{{ $dondongLinks['tokopedia'] }}" target="_blank" rel="noopener">Tokopedia Official ↗</a></li>
        <li><a href="{{ $dondongLinks['tiktok'] }}" target="_blank" rel="noopener">TikTok Shop ↗</a></li>
        <li><a href="{{ $dondongLinks['stores'] }}" data-en="Store Locator">Cari Toko Terdekat</a></li>
        <li><a href="{{ $dondongLinks['testimonials'] }}" data-en="Customer Stories">Testimoni Pelanggan</a></li>
      </ul>
    </div>

    <div class="dd-footer-col">
      <h3 data-en="Connect With Us">Hubungi Kami</h3>
      <p class="dd-footer-company">PT Heavenly Nutrition</p>
      @if(!empty($settings['whatsapp_number']))
        <a href="https://wa.me/{{ $settings['whatsapp_number'] }}" target="_blank" rel="noopener" class="dd-footer-wa">
          <span>WhatsApp Customer Care ↗</span>
        </a>
      @endif
      <div class="dd-footer-socials">
        <a href="{{ $dondongLinks['instagram'] }}" target="_blank" rel="noopener" aria-label="Instagram Don Dong" class="dd-social-pill">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
          </svg>
          <span>Instagram</span>
        </a>
        <a href="{{ $dondongLinks['tiktok'] }}" target="_blank" rel="noopener" aria-label="TikTok Don Dong" class="dd-social-pill">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"></path>
          </svg>
          <span>TikTok</span>
        </a>
      </div>
    </div>
  </div>

  <div class="shell dd-footer-bottom">
    <span>&copy; {{ date('Y') }} Don Dong &middot; PT Heavenly Nutrition. All rights reserved.</span>
    <a href="#home" class="dd-back-top" data-en="Back to top ↑">Kembali ke atas &uarr;</a>
  </div>
</footer>
<script src="{{ asset('dondong/script.js') }}?v={{ filemtime(public_path('dondong/script.js')) }}" defer></script>
@if($live)
<script src="{{ asset('dondong/scroll-story.js') }}?v={{ filemtime(public_path('dondong/scroll-story.js')) }}" defer></script>
@endif
</body>
</html>
