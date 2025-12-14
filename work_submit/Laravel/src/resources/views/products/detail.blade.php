<!DOCTYPE html>
<html lang="ja">
  <head>
    <meta charset="UTF-8">
    <title>{{ $product->name }} | 商品詳細</title>

    <script src="https://code.jquery.com/jquery-3.0.0.min.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="stylesheet" href="{{ asset('product.css') }}">
    <link rel="stylesheet" href="{{ asset('top.css') }}">
    <link rel="stylesheet" href="{{ asset('detail.css') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
  </head>
 <body>
    <header class="top_area">
        <div class="header_list">
            <div class="start-section">
              <a href="{{ url('/') }}"><img src="https://work.code-strategy.app/img/laravel_shopping/logo.png" alt="ロゴ画像" class="logo"></a>
            </div>
            <div class="center-section"></div>
            <div class="end-section">   
                <ul class="header_ul">
                    <li class="header_li"><a class="li_a" href="{{ route('notifications.list') }}">お知らせ</a></li>
                    @guest
                    <li class="header_li"><a class="li_a" href="{{ route('login') }}">ログイン</a></li>
                    <li class="header_li"><a class="li_a" href="{{ route('register') }}">会員登録</a></li>
                    @else
                     @if(Auth::user()->isAdmin()) 
                        <li class="header_li">
                          <a class="li_a" href="{{ route('admin.index') }}">管理画面</a>
                        </li>
                    @endif
                        <li class="header_li">
                         <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                        <button type="submit" class="li_a" style="background:none;border:none;padding:0;">ログアウト</button>
                        </form>
                    </li>
                    @endguest
                </ul>  
            </div>
        </div>
    </header>

    <div id="container">
        <div class="product_div">
            <div class="left_div">
                <img class="detail_image" src="{{ asset('img/categories/' . $product->category->category_img_path) }}" alt="{{ $product->name }}">
            </div>

            <div class="right_div">
                <p class="product_name">{{ $product->name }}</p>
            @auth
            <div id="hidden_user_id" data-user-id="{{ Auth::id() }}"></div>
            <span class="fav_icon material-symbols-outlined" data-product-id="{{ $product->id }}">
              favorite_border
            </span>
            @endauth
                <p><span class="price">&yen;{{ number_format($product->price) }}</span>(税込)</p>

                <div class="note">
                     <p>
                     <strong>注意事項</strong>
                    </p>
                  <br>
                @if($product->note)    
                    <p>{{ $product->note }}</p>
                @endif

                  <p>発送にはご注文から最長で1週間かかります。</p>
                  <br>
                  <p>お住いの地域によっては、発送からご到着まで最長3日間かかります。</p>
                  <br>
                  <p>離島への配送は、別途料金をいただく場合がございます。</p>
                  <br>
                </div>
                  @auth
                {{-- ログイン時 --}}
                <a href="#" class="buy_btn"> 購入に進む</a>  
                 @else
                {{-- 未ログイン時 --}}
                <button type="button" class="buy_btn" onclick="alert('購入するにはログインが必要です。')">購入に進む</button>
                @endauth
            </div>
        </div>

    <span hidden id="hidden_product_id" data-product-id="{{ $product->id }}"></span>

    <script src="{{ asset('detail.js') }}"></script>
 </body>
</html>