<html>
  <head>
    <title>{{ $product['name'] }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/top.css') }}">
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=favorite" />
  </head>
  <body>
    <header class="top_area" style="height: 3rem;">
      <div class="header_list" style="padding-top: 8px;">
        <div class="start-section">
          <a href="{{ route('top') }}"><img src="{{ asset('img/logo.png') }}" alt="ロゴ画像" class="logo"></a>
        </div>
        <div class="center-section">
        </div>
        <div class="end-section">
          <ul class="header_ul">
            <li class="header_li"><a class="li_a" href="{{ route('notification.list') }}">お知らせ</a></li>
            @can('admin')
            <li><a class="li_a" href="{{ route('admin.index') }}">管理画面</a></li>
            <li><a class="li_a" href="{{ route('logout') }}">ログアウト</a></li>
            @endcan
            @can('user')
            <li class="header_li"><a class="li_a" href="{{ route('logout') }}">ログアウト</a></li>
            @endcan
            @guest
            <li class="header_li"><a class="li_a" href="{{ route('login') }}">ログイン</a></li>
            <li class="header_li"><a class="li_a" href="{{ route('registration.index') }}">会員登録</a></li>
            @endguest
          </ul>  
        </div>
      </div>
    </header>
    <!-- お気に入り商品表示 -->
    <div id="container" style="height: calc(100% - 49px);">
      <div class="product_div">
        <div class="left_div">
          <img class="detail_image" src="{{ asset($product['image_path']) }}">
        </div>
        <div class="right_div">
          <p class="product_name">{{ $product['name'] }}</p>
          <input type="hidden" class="product_id" data-product_id="{{ $product['id'] }}">
          @auth
          @empty($favorite)
            <span class="material-symbols-outlined">favorite</span>
          @else
            <span class="material-symbols-outlined fav_on">favorite</span>
          @endempty
          @endauth
          <p><span class="price">¥{{ number_format($product['taxed_price']) }}</span>(税込)</p>
          <div class="note">
            <p><strong>注意事項</strong></p>
            <p>発送にはご注文から最長で1週間かかります。</p>
            <p>お住いの地域によっては、発送からご到着まで最長3日間かかります。</p>
            <p>離島への配送は、別途料金をいただく場合がございます。</p>
          </div>
          <div class="buy_btn">
            @auth
              <a href="#">購入に進む</a>
            @endauth
            @guest
              <a href="#" onclick="alert('購入するにはログインが必要です。')">購入に進む</a>
            @endguest
          </div>
        </div>
      </div>
    </div>
    <span hidden="" id="hidden_product_id" data-product-id="1"></span>
    <span hidden="" id="hidden_user_id" data-user-id=""></span>
    <script src="{{ asset('js/fav.js') }}"></script>
    <script>
      const elementHeight = document.querySelector('.top_area').offsetHeight;
      const container = document.getElementById("container");
      container.style.height = 'calc(100% - ' + elementHeight + 'px)';
    </script>
  </body>
</html>