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
    <header class="top_area">
    <div class="header_list">
        {{--ロゴ--}}
        <div class="start-section">
            <a href="{{ route('home.index') }}">
                <img src="{{ asset('img/category/logo.png') }}" alt="ロゴ画像" class="logo">
            </a>
        </div>

        <div class="center-section"></div>

        {{--右--}}
        <div class="end-section">
            <ul class="header_ul">
                <li class="header_li">
                    <a class="li_a" href="{{ route('home.notifications.list') }}">お知らせ</a>
                </li>
                @auth
                   @if (auth()->user()->isAdmin())
                     <li class="header_li">
                        <a class="li_a" href="{{ route('admin.index') }}">管理画面</a>
                     </li>
                    @endif
                   
                    <li class="header_li">
                      <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="li_a" id="logout_btn">ログアウト</button>
                      </form>
                    </li>
                @else
                    <li class="header_li">
                        <a class="li_a" href="{{ route('login') }}">ログイン</a>
                    </li>
                    <li class="header_li">
                        <a class="li_a" href="{{ route('register.index') }}">会員登録</a>
                    </li>
                @endauth
            </ul>
        </div>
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