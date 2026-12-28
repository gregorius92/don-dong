<div class="catalog-photo">
    @if($product->image_path)
        <img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->translate('name') }}" loading="lazy">
    @else
        <img class="packshot" src="{{ asset('dondong/assets/product.png') }}" alt="Don Dong" loading="lazy">
    @endif
</div>
