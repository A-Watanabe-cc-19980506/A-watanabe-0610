@php
  use Illuminate\Support\Str;
@endphp

<main class="products-list__container">
  <div class="products-list">
    @foreach($products as $product)
      <div class="product-item__container">
        <a href="{{ route('product.show', $product->id ) }}" class="product-item__link">
          <div class="product-item__content">
            <div class="product-item__image-container">
              <img src="{{ asset( $product->image_path ) }}" class="product-item__image">
            </div>
            <div class="product-item__text-container">
              <span>{{ Str::limit($product->name, '9', '...') }}</span>
              <span>￥{{ $product->taxed_price }}</span>
            </div>
          </div>
        </a>
      </div>
    @endforeach
  </div>
</main>