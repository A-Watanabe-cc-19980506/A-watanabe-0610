@php
    $isFavorite = auth()->check() && auth()->user()->favoriteProducts->contains($product->id);
@endphp

@auth
    <span class="material-symbol-outlined favorite-btn {{ $isFavorite ? 'fav_on' : 'fav_off' }}" 
          data-product-id="{{ $product->id }}">
        favorite
    </span>
@endauth
