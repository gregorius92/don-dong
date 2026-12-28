<header class="header">
  <div class="navwrap">
    <a class="brand" href="{{ $base }}#home" aria-label="Don Dong — Beranda">
      <img src="{{ asset('dondong/assets/logo_dong_new.png') }}" alt="Don Dong" width="1027" height="520">
    </a>
    <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="nav" aria-label="Menu navigasi">
      <span></span><span></span><span></span>
    </button>
    <nav id="nav" aria-label="Navigasi utama">
      <a href="{{ $base }}#home" class="navlink {{ $base === '' ? 'active' : '' }}" data-en="Home">Beranda</a>
      <a href="{{ $base }}#produk" class="navlink {{ request()->routeIs('products.catalog') ? 'active' : '' }}" data-en="Products">Produk</a>
      <a href="{{ $base }}#rasa" class="navlink" data-en="About Dong">Tentang Dong</a>
      <a href="{{ route('stores.index') }}" class="{{ request()->is('toko', 'stores') ? 'active' : '' }}" data-en="Stores">Cari Toko</a>
      <a href="{{ $base }}#faq" class="navlink">FAQ</a>
    </nav>
    <div class="nav-actions">
      <div class="language" aria-label="Pilih bahasa">
        <button type="button" data-lang="id" data-url="{{ route('lang.switch', 'id') }}" aria-pressed="true">ID</button>
        <span aria-hidden="true">/</span>
        <button type="button" data-lang="en" data-url="{{ route('lang.switch', 'en') }}" aria-pressed="false">EN</button>
      </div>
      <a class="btn compact" href="{{ $base }}#beli" data-en="Buy Dong">Beli Dong</a>
    </div>
  </div>
</header>
