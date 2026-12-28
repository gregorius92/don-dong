@php
    $en = app()->getLocale() === 'en';
    $title = $en ? 'Find a Don Dong store' : 'Cari toko Don Dong';
    $locations = $stores->map(fn ($store) => [
        'name' => $store->name,
        'address' => $store->address,
        'map' => $store->embed_src,
        'directions' => $store->google_maps_link,
    ])->values();
@endphp
<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <link rel="canonical" href="{{ route('stores.index') }}">
    @include('partials.public-assets')
    <link rel="stylesheet" href="{{ asset('css/stores.css') }}">
</head>
<body>
@include('partials.public-header', ['base' => route('home')])
<main>
    <section class="hero">
        <div class="shell finder">
            <span class="kicker">{{ $en ? 'Store locations' : 'Lokasi toko' }}</span>
            <h1>{{ $title }}</h1>
            <p>{{ $en ? "Explore $totalCount stores across {$cities->count()} cities." : "Temukan Don Dong di $totalCount toko di {$cities->count()} kota." }}</p>
            <form method="get" action="{{ route('stores.index') }}" role="search">
                <input type="search" name="q" value="{{ $searchQuery }}"
                       aria-label="{{ $en ? 'Store or address' : 'Toko atau alamat' }}"
                       placeholder="{{ $en ? 'Store name, street or area' : 'Nama toko, jalan, atau area' }}">
                <select name="city" aria-label="{{ $en ? 'City' : 'Kota' }}" onchange="this.form.submit()">
                    <option value="all" @selected($selectedCity === 'all')>{{ $en ? 'All cities' : 'Semua kota' }}</option>
                    @foreach($cities as $city)
                        <option value="{{ $city }}" @selected($selectedCity === $city)>{{ $city }}</option>
                    @endforeach
                </select>
                <button class="btn">{{ $en ? 'Search' : 'Cari toko' }}</button>
            </form>
            @if($cities->isNotEmpty())
                <div class="cities">
                    @foreach(['all' => $en ? 'All' : 'Semua'] + $cities->mapWithKeys(fn ($city) => [$city => $city])->all() as $value => $label)
                        <a href="{{ route('stores.index', ['city' => $value, 'q' => $searchQuery]) }}"
                           @if($selectedCity === $value) aria-current="true" @endif>{{ $label }}</a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
    <section class="shell results">
        <div class="section-head">
            <h2>{{ $en ? 'Stores' : 'Daftar toko' }} ({{ $stores->count() }})</h2>
            @if($searchQuery !== '' || $selectedCity !== 'all')
                <a class="text-link" href="{{ route('stores.index') }}">{{ $en ? 'Clear filters' : 'Hapus filter' }}</a>
            @endif
        </div>
        @if($stores->isNotEmpty())
            <div class="locator" x-data="{selected: 0, locations: {{ Illuminate\Support\Js::from($locations) }}}">
                <div class="outlets">
                    @foreach($stores as $store)
                        <article :class="{chosen: selected === {{ $loop->index }}}"
                                 @click="selected = {{ $loop->index }}; if (innerWidth < 900) $refs.map.scrollIntoView({block: 'start'})">
                            <span class="kicker">{{ $store->city }}</span>
                            <h3>{{ $store->name }}</h3>
                            <p>{{ $store->address }}</p>
                            @if($store->opening_hours)
                                <small>{{ $store->opening_hours }}</small>
                            @endif
                            <div class="actions">
                                <button class="btn" aria-controls="interactive-map-view" :aria-pressed="selected === {{ $loop->index }}">
                                    {{ $en ? 'View map' : 'Lihat peta' }}
                                </button>
                                <a class="text-link" href="{{ $store->google_maps_link }}" target="_blank" rel="noopener" @click.stop>{{ $en ? 'Directions' : 'Petunjuk arah' }} ↗</a>
                                @if($store->phone)
                                    <a class="text-link" href="{{ $store->whatsapp_url }}" target="_blank" rel="noopener" @click.stop>WhatsApp ↗</a>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
                <aside id="interactive-map-view" x-ref="map">
                    <iframe title="{{ $en ? 'Store map' : 'Peta toko' }}" :src="locations[selected].map"
                            loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    <div aria-live="polite">
                        <h3 x-text="locations[selected].name"></h3>
                        <p x-text="locations[selected].address"></p>
                        <a class="text-link" :href="locations[selected].directions" target="_blank" rel="noopener">{{ $en ? 'Open Google Maps' : 'Buka Google Maps' }} ↗</a>
                    </div>
                </aside>
            </div>
        @else
            <p>{{ $en ? 'No stores found. Try another city or store name.' : 'Toko tidak ditemukan. Coba kota atau nama toko lain.' }}</p>
            <a class="btn" href="{{ route('stores.index') }}">{{ $en ? 'All stores' : 'Lihat semua toko' }}</a>
        @endif
        <div class="delivery">
            <h3>{{ $en ? 'Prefer home delivery?' : 'Mau pesan dari rumah?' }}</h3>
            <a class="btn" href="{{ route('home') }}#channel">{{ $en ? 'Shop online' : 'Beli online' }} →</a>
        </div>
    </section>
</main>
<footer><div class="shell copyright">{{ __('messages.footer_copyright') }}</div></footer>
</body>
</html>
