<html>
  <head>
      <title>{{ $product->name }}</title>
      <!-- ajax用にjQuery読み込み -->
      <script src="https://code.jquery.com/jquery-3.0.0.min.js"></script>
      <meta name="csrf-token" content="{{ csrf_token() }}">
      <link rel="stylesheet" href="{{ asset('css/top.css') }}">
      <link rel="stylesheet" href="{{ asset('css/product.css') }}">
      <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined">
  </head>

  <body>
    <header class="top_area">
        <div class="header_list">
            <div class="start-section">
                <a href="{{ route('top') }}">
                    <img src="{{ asset('img/category/laravel_shopping/logo.png') }}" alt="ロゴ画像" class="logo">
                </a>
            </div>
            <!-- ヘッダー切り替え -->
            <div class="center-section">
            </div>
            <div class="end-section">
                <ul class="header_ul">
                    <li class="header_li">
                        <a class="li_a" href="{{ route('notifications.index') }}">お知らせ</a>
                    </li>
                    @auth
                    @if(auth()->user()->role == 1)
                    <li class="header_li">
                        <a class="li_a" href="{{ route('admin.index') }}">管理画面</a>
                    </li>
                    @else
                    <li class="header_li empty_header_item"></li>
                    @endif
                    <li class="header_li">
                        <form method="POST" action="{{ route('logout') }}" class="logout_form">
                            @csrf
                            <button type="submit" class="li_a logout_button">ログアウト</button>
                        </form>
                    </li>
                    @else
                    <li class="header_li">
                        <a class="li_a" href="{{ route('login') }}">ログイン</a>
                    </li>
                    <li class="header_li">
                        <button type="submit" class="li_a logout_button">ログアウト</button>
                    </li>
                    @endauth
                </ul>
            </div>
        </div>
    </header>
    <div id="container">
        <div class="product_div">
            <div class="left_div">
                 <img src="{{ asset('storage/' . $product->image_path) }}" class="product_img">
            </div>
            <div class="right_div">
                <div class="product_info">
                  <p class="product_name">{{ $product->name }}</p>
                  @auth
                  <span id="fav_icon" class="material-symbols-outlined {{ auth()->user()->favorites->contains($product->id) ? 'fav_on' : '' }}">favorite</span>                  @endauth
                  <p class="price_row">
                    <span class="product_price">&yen;{{ number_format($product->taxed_price) }}</span>(税込)</p>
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
    <span hidden id="hidden_product_id" data-product-id="{{ $product->id }}"></span>
    @auth
    <span hidden id="hidden_user_id" data-user-id="{{ auth()->id() }}"></span>
    @endauth
    <script src="{{ asset('js/product.js') }}" defer></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () { const header = document.querySelector('.top_area');
    const container = document.getElementById("container");

    if (header && container) {
        const elementHeight = header.offsetHeight;
        container.style.height = `calc(100% - ${elementHeight}px)`;
    }
    });
    </script>
  </body>

</html>