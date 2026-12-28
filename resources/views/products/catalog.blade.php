@php
    $en = app()->getLocale() === 'en';
    $sort = request('sort', 'latest');
    $query = request('q', '');
    $filtered = request()->filled('q') || $sort !== 'latest';
    $hasPhotos = $products->contains(fn ($product) => filled($product->image_path));
@endphp
<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $en ? 'Product catalog' : 'Katalog produk' }} | Don Dong</title>
    <meta name="description" content="{{ $en ? 'Explore Don Dong products, ingredients and prices.' : 'Lihat varian Don Dong, komposisi, dan harga setiap kemasan.' }}">
    <link rel="canonical" href="{{ route('products.catalog') }}">
    @include('partials.public-assets')
    <link rel="stylesheet" href="{{ asset('css/catalog.css') }}">
</head>
<body>
<a href="#main" class="skip">{{ $en ? 'Skip navigation' : 'Lewati navigasi' }}</a>
@include('partials.public-header', ['base' => route('home')])
<main id="main">
    <section class="catalog-intro">
        <div class="shell">
            <div>
                <p>{{ $en ? 'Product catalog' : 'Katalog produk' }}</p>
                <h1>{{ $en ? 'Find your' : 'Pilih Dong' }}<br><span>{{ $en ? 'favorite Dong.' : 'favoritmu.' }}</span></h1>
                <form action="{{ route('products.catalog') }}" method="get" role="search" id="catalog-search">
                    <input type="search" name="q" value="{{ $query }}"
                           aria-label="{{ $en ? 'Search products' : 'Cari produk' }}"
                           placeholder="{{ $en ? 'Find a product' : 'Cari produk' }}">
                    <button class="btn" type="submit">{{ $en ? 'Search' : 'Cari' }}</button>
                </form>
            </div>
            <div class="catalog-range">
                <img class="packshot" src="{{ asset('dondong/assets/product.png') }}" alt="{{ $en ? 'Don Dong range' : 'Koleksi Don Dong' }}" width="1810" height="2560" fetchpriority="high">
            </div>
        </div>
    </section>
    <section class="shell catalog-results" aria-labelledby="results-title">
        <div class="catalog-tools">
            <h2 id="results-title">
                {{ request()->filled('q') ? ($en ? 'Search results' : 'Hasil pencarian') : ($en ? 'All products' : 'Semua produk') }}
                <span>({{ $products->count() }})</span>
            </h2>
            <div>
                @if($filtered)
                    <a class="text-link" href="{{ route('products.catalog') }}">{{ $en ? 'Reset' : 'Atur ulang' }}</a>
                @endif
                <select name="sort" form="catalog-search" aria-label="{{ $en ? 'Sort products' : 'Urutkan produk' }}" onchange="this.form.requestSubmit()">
                    <option value="latest" @selected($sort === 'latest')>{{ $en ? 'Latest' : 'Terbaru' }}</option>
                    <option value="name_asc" @selected($sort === 'name_asc')>{{ $en ? 'Name' : 'Nama' }} A–Z</option>
                    <option value="name_desc" @selected($sort === 'name_desc')>{{ $en ? 'Name' : 'Nama' }} Z–A</option>
                </select>
            </div>
        </div>
        <div class="catalog-grid">
            @forelse($products as $product)
                <article>
                    @if($hasPhotos)
                        @include('products.photo')
                    @endif
                    <h3>{{ $product->translate('name') }}</h3>
                    <p>{{ $product->translate('description') }}</p>
                    @if($product->nutrition_highlights || $product->ingredients)
                        <details>
                            <summary>{{ $en ? 'Product details' : 'Detail produk' }}</summary>
                            @if($product->ingredients)
                                <p><strong>{{ $en ? 'Ingredients' : 'Komposisi' }}</strong><br>{{ $product->ingredients }}</p>
                            @endif
                            @if($product->nutrition_highlights)
                                <p>{{ $product->nutrition_highlights }}</p>
                            @endif
                        </details>
                    @endif
                    <div class="catalog-price">
                        <strong>{{ $product->price_display ?? 'Rp 25.000 / Box' }}</strong>
                        <a href="{{ route('home') }}#beli" class="btn compact">{{ $en ? 'Order' : 'Pesan' }} ↗</a>
                    </div>
                </article>
            @empty
                <div class="catalog-empty">
                    <h3>{{ $en ? 'No products found' : 'Produk tidak ditemukan' }}</h3>
                    @if($filtered)
                        <a class="text-link" href="{{ route('products.catalog') }}">{{ $en ? 'View all products' : 'Lihat semua produk' }}</a>
                    @endif
                </div>
            @endforelse
        </div>
    </section>
</main>
<footer><div class="shell copyright">
    <span>{{ __('messages.footer_copyright') }}</span>
    <a href="{{ route('home') }}">{{ $en ? 'Back to home' : 'Kembali ke beranda' }} ↑</a>
</div></footer>
</body>
</html>
