@php
use App\Models\Product;
use App\Models\Favorite;
use Illuminate\Support\Facades\Auth;

//認証ユーザー情報を取得
$user = Auth::user();

//認証ユーザーのIDかつ、商品IDと一致するお気に入りレコードを取得
if($user){
  $favorite = Favorite::where('user_id', $user->id)->where('product_id', $product->id)->first();
}

@endphp

<html>

<head>
  <title>{{ $product->name }}</title>
  <!-- ajax用にjQuery読み込み -->
  <script src="https://code.jquery.com/jquery-3.0.0.min.js"></script>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="stylesheet" href="{{ asset('/css/product.css') }}">
  <link rel="stylesheet" href="{{ asset('/css/top.css') }}">
  <link rel="stylesheet"
    href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
</head>

<body>
  <header class="top_area" style="height: 3rem;">
    {{-- グローバルメニュー --}}
    @include('shared.g-menu', ['style' => 'padding-top: 8px;'])
  </header>
  <div id="container">
    <div class="product_div">
      <div class="left_div">
        <img class="detail_image" src="{{ asset('storage/'.$product->image_path) }}">
      </div>
      <div class="right_div">
        <p class="product_name">{{ $product->name }}</p>

        {{-- 認証ユーザーのみお気に入りボタン表示 --}}
        @auth
          @if($favorite)
          {{-- 認証ユーザーがこの商品をお気に入り登録している場合 --}}
            <span class="material-symbols-outlined fav_on" data-product-id="{{ $product->id }}"
              data-favorite-status="1">favorite</span>
          @else
          {{-- 認証ユーザーがこの商品をお気に入り登録していない場合 --}}
            <span class="material-symbols-outlined" data-product-id="{{ $product->id }}"
              data-favorite-status="0">favorite</span>
          @endif
        @endauth

        <p><span class="price">&yen;{{ number_format($product->getTaxedPriceAttribute()) }}</span>(税込)</p>
        <div class="note">
          <p><strong>注意事項</strong></p>
          <p>発送にはご注文から最長で1週間かかります。</p>
          <p>お住いの地域によっては、発送からご到着まで最長3日間かかります。</p>
          <p>離島への配送は、別途料金をいただく場合がございます。</p>
        </div>
        <div class="buy_btn" data-auth="{{ $user }}">
          <a href="#">購入に進む</a>
        </div>
      </div>
    </div>
  </div>
  <script src='{{ asset('/js/fav.js') }}'></script>
  <script>
    const elementHeight = document.querySelector('.top_area').offsetHeight;
          const container = document.getElementById("container");
          container.style.height = 'calc(100% - ' + elementHeight + 'px)';
  </script>
</body>

</html>
