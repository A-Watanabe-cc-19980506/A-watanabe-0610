<html>
    <head>
        <title>aaaa</title>
        <link rel="stylesheet" href="{{ asset('css/product.css') }}">
    </head>
    <body>
      <header class="top_area">
        <div class="header_list">
            <div class="start-section">
                <a href="{{ route('home') }}">
                <img src="{{ asset('img/category/logo.png') }}" alt="ロゴ画像" class="logo">
                </a>
            </div>
        <div class="center-section"></div>
        <div class="end-section">
            <ul class="header_ul">
                <li class="header_li">
                    <a class="li_a" href="">お知らせ</a>
                </li>
                @auth
                <li class="header_li">
                    <form method="post"action="{{ route('logout') }}" style="display:inline;">
                        @csrf
                        <button type="submit" class="li_a" style="background:none; border:none; cursor:pointer;">ログアウト</button>
                    </form>
                </li>
                @endauth
                @guest
                <li class="header_li">
                    <a class="li_a" href="{{ route('login') }}">ログイン</a>
                </li>
                <li class="header_li">
                    <a class="li_a" href="{{ route('register') }}">会員登録</a>
                </li>
                @endguest
            </ul>
        </div>
        </div>
        <div class="products_tub_list">
            <input id="list" type="radio" name="tab_item" checked>
            <label class="tab_label" for="list">一覧</label>
            <input id="favorite" type="radio" name="tab_item">
            <label class="tab_label" for="favorite">お気に入り</label>
            <input id="category" type="radio" name="tab_item">
            <label class="tab_label" for="category">カテゴリ別</label>
        </div>
        </div>
    </header>
    <div id="container" style="height: calc(100% - 49px);">
        <div class="product_div">
            <div class="left_div">
                <img src="{{ asset('img/category/marbles.jpg') }}" class="detail_image">
            </div>
            <div class="right_div">
                <p class="product_name">aaaa</p>
                <p><span class="product_name">¥135</span>
                "(税込)"
                </p>
            <div class="note">
                <p>
                    <strong>注意事項</strong>
                </p>
                <p>発送にはご注文から最長で1週間かかります。</p>
                <p>お住まいの地域によっては、発送からご到着まで最長3日間かかります。</p>
                <p>離島への配送は、別途料金をいただく場合がございます。</p>
            </div>
            <div class="buy_btn">
                <a href="#">購入に進む</a>
            </div>
        </div>
    </div>
</div>
                
                