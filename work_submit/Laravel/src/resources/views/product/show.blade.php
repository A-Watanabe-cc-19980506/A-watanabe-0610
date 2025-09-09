
<html>
    <head>
        <title>{{ $product->name }}</title>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="csrf-token" content="N2XFBZg19KuA5RtkvuSKLDpE66hynGeVfJASpHTv">
        <link rel="stylesheet" href="{{ asset('css/product_show.css') }}">
        <link rel="stylesheet" href="{{ asset('css/home.css') }}">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    </head>
    <body>
        <header class="top_area" style="height: 3rem;">
          <div class="header_list" style="padding-top: 8px;">
              <div class="start-section">
                    <a href="{{ route('home') }}"><img src="{{ asset('img/category/logo.png') }}" alt="ロゴ画像" class="logo"></a>
              </div>
                <div class="center-section"></div>
                <div class="end-section">
                    <ul class="header_ul">
                    @auth {{-- ユーザーがログインしている場合 --}}
                        <li class="header_li"><a class="li_a" href="{{ route('notification.index') }}">お知らせ</a></li>
                        @if(isset($is_admin) && $is_admin)
                            <li class="header_li"><a class="li_a" href="{{ route('admin.index') }}">管理画面</a></li>
                        @endif
                        <li class="logout_li">
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="logout-button-style">ログアウト</button>
                            </form>
                        </li>
                    @else {{-- ユーザーがログインしていない場合 --}}
                        <li class="header_li"><a class="li_a" href="{{ route('notification.index') }}">お知らせ</a></li> 
                        <li class="header_li"><a class="li_a" href="{{ route('login') }}">ログイン</a></li>
                        <li class="header_li"><a class="li_a" href="{{ route('register') }}">会員登録</a></li>
                    @endauth
                    </ul>  
                </div>
          </div>
        </header>
        <div id="container">
          <div class="product_div">
            <div class="left_div">
              <img class="detail_image" src="{{ $product->image_path }}">
            </div>
            <div class="right_div">
              <p class="product_name">{{ $product->name }}</p>
                  {{-- ここに、お気に入りボタンのコードを追加します --}}
              @auth
                  @php
                      $isFavorited = Auth::user() ? Auth::user()->favorites->contains($product->id) : false;
                  @endphp
                <span class="material-symbols-outlined" id="fav_icon_{{ $product->id }}" 
                  data-product-id="{{ $product->id }}"data-favorited="{{ $isFavorited ? 'true' : 'false' }}">favorite</span>
              @endauth
              <p><span class="price">&yen;{{ number_format(floor($product->price * 1.10)) }}</span>(税込)</p>
              <div class="note">
                <p><strong>注意事項</strong></p>
                <p>発送にはご注文から最長で1週間かかります。</p>
                <p>お住いの地域によっては、発送からご到着まで最長3日間かかります。</p>
                <p>離島への配送は、別途料金をいただく場合がございます。</p>
              </div>
              <div class="buy_btn">
                <a href="#" class="buy-button" data-is-logged-in="{{ Auth::check() ? 'true' : 'false' }}">購入に進む</a>
              </div>
            </div>
          </div>
        </div>
        <span hidden id="hidden_product_id" data-product-id="2"></span>
        <span hidden id="hidden_user_id" data-user-id="20"></span>
        <script src="{{ asset('js/home.js') }}"></script>
    </body>
</html>