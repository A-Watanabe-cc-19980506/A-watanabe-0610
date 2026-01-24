<!DOCTYPE html>
<html lang="ja">
<head>
    <title>商品画面</title>
    <link rel="stylesheet" href="{{ asset('css/homeshow.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
  @include('layouts.header')

  <div class="products_tub_list">
        <input id="list" type="radio" name="tab_item" checked>
        <label class="tab_label select_button" for="list">一覧</label>

        <input id="favorite" type="radio" name="tab_item">
        <label class="tab_label select_button" for="favorite">お気に入り</label>

        <input id="category" type="radio" name="tab_item">
        <label class="tab_label select_button" for="category">カテゴリ別</label>
  </div>
  
  <div id="container">
      <div class="product_div">

        <div class="left_div">

          <img 
            src="{{ asset('storage/' . $product->image_path) }}" 
            class="detail_image" 
            alt="{{ $product->name }}"
          >

        </div>

        <div class="right_div">
          <p class="product_name">{{ $product->name }}</p>
          <p>{{ $product->description }}</p>
          
          @auth
            <button 
              id="favorite-btn" 
              data-product-id="{{ $product->id }}"
              class="favorite-btn {{ $product->isFavoritedBy(auth()->user()) ? 'active' : '' }}"
              >
              ♡
            </button>
          @endauth
          
          <p><span class="price">￥{{ number_format($product->price_with_tax) }}</span>(税込)</p>

          <div class="note">
            <p><strong>注意事項</strong></p>
            <p>発送にはご注文から最長で1週間かかります。</p>
            <p>お住いの地域によっては、発送からご到着まで最長3日間かかります。</p>
            <p>離島への配送は、別途料金をいただく場合がございます。</p>
          </div>

          <div class="buy_btn">
            <a href="#">購入に進む</a>
          </div>

        </div>
      </div>
    </div>

    <span hidden="" id="hidden_product_id" data-product-id="14"></span>
    <span hidden="" id="hidden_user_id" data-user-id=""></span>
    
    <script src="{{ asset('js/fav.js') }}"></script>
  </body>
  </html>