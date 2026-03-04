<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>商品画面</title>
  <link rel="stylesheet" href="{{ asset('css/homeshow.css') }}">
</head>

<body>
  @include('layouts.header')

  <div id="container">
    <div class="product_div">
      <!-- 画像 -->
      <div class="left_div">
        <img class="detail_imge" src="{{asset('storage/'.$product->image_path)}}">
      </div>

      <div class="right_div">
        <!-- 商品名 -->
        <p class="product_name">{{$product->name}}</p>

        <!-- ハート -->
        @auth
        <button id="fav_icon"
          data-product-id="{{ $product->id }}"
          class="favorite-btn {{ $product->favorited(auth()->user()) ? 'active' : '' }}">
          ♡
        </button>
        @endauth
        
        <p><span class="price">¥{{number_format($product->taxed_price)}}</span>(税込)</p>

        <div class="note">
          <p>
            <strong>注意事項</strong>
          </p>
          <p>発送にはご注文から最長で１週間かかります。</p>
          <p>お住まいの地域によっては、発送からご到着まで最長３日間かかります。</p>
          <p>離島への配送は、別途料金をいただく場合がございます。</p>
        </div>
        @auth
          <input class="buy_btn" type="submit" value="購入に進む">
        @endauth

        @guest
          <input class="buy_btn" type="submit"
            onclick="alert('購入するにはログインが必要です。')" value="購入に進む">
        @endguest
      </div>
    </div>

    <script src="{{ asset('/js/favorite.js') }}"></script>
</body>
</html>
