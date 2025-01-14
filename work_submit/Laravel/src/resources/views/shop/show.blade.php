<html>
  <head>
    <title>{{ $product->name }}</title>
    <link rel="stylesheet" href="{{ asset('css/shop.css') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=favorite" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
  </head>
  <body>
    @include('shop.layouts.header')
    <main>
      <div class="product-detail__container">
        <div class="product-detail__image-container">
          <img src="{{ asset($product->image_path) }}" class="product-detail__image">
        </div>
        <div class="product-detail__info-container">
          <p class="product-detail__name">{{ $product->name }}</p>
          @auth
            <span class="material-symbols-outlined favorite-button" data-product-id="{{ $product->id }}"
            @php
                echo 'style="color: ' . ($isFavorite ? 'red' : 'black') . ';"';
            @endphp
            >favorite</span>
          @endauth
          <p>
            <span class="product-detail__price">¥{{ number_format($product->taxed_price) }}</span>
            (税込)
          </p>
          <div class="product-detail__note">
            <p><strong>注意事項</strong></p>
            <p>発送にはご注文から最長で1週間かかります。</p>
            <p>お住いの地域によっては、発送からご到着まで最長3日間かかります。</p>
            <p>離島への配送は、別途料金をいただく場合がございます。</p>
          </div>
          <div class="product-detail__action">
            <a href="#">購入に進む</a>
          </div>
        </div>
      </div>
    </main>
    @auth
      <script>
        document.addEventListener('DOMContentLoaded', function () {
            const favoriteButton = document.querySelector('.favorite-button');

            if (favoriteButton) {
                favoriteButton.addEventListener('click', function () {
                    const productId = this.getAttribute('data-product-id');

                    fetch('/favorite/toggle', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        },
                        body: JSON.stringify({ product_id: productId }),
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.status === 'on') {
                                favoriteButton.style.color = 'red';
                            } else {
                                favoriteButton.style.color = 'black';
                            }
                        })
                        .catch(error => console.error('Error:', error));
                });
            }
        });
      </script>
    @endauth
  </body>
</html>