<html>
    <head>
        <title>{{ $product->name }}</title>
        <link rel="stylesheet" href="{{ asset('css/detail.css') }}">
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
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
                        <a class="li_a" href="{{ route('admin.notice.index') }}">お知らせ</a>
                    </li>
                    <li class="header_li">
                    <a class="li_a" href="{{ route('admin.index') }}">管理画面</a>
                    </li>
                <li class="header_li">
                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                 @csrf
                 <button type="submit" class="li_a" style="background:none; border:none; padding:0; color:inherit; cursor:pointer;">
                 ログアウト
                </button>
                </form>
                </li>
            </div>
        </div>
    </header>
    <div id="container" style="height: calc(100% - 49px);">
        <div class="product_div" style="display: flex; gap: 32px;">
            <div class="left_div" style="width: 50%; position: relative; background-color: #f5f5f5;">
                @if($product->image_path)
                    <img src="{{ asset($product->image_path) }}" class="detail_image">
                @else
                    <img src="{{ asset('img/category/no-image.png') }}" class="detail_image">
                @endif
            </div>
            <div class="right_div" style="width: 50%; padding: 10px;">
                <h2 class="product_name">{{ $product->name }}</h2>
                <span class="material-symbols-outlined fav_on" id="fav_icon">
                    favorite
                </span>
                <p>
                    <span class="product_price" style="color: red; font-size: 1.5rem;">¥{{ number_format($product->price) }}</span>
                    (税込)
                </p>
                <div class="note">
                    <p>
                        <strong>注意事項</strong>
                    </p>
                    <p>発送にはご注文から最長で1週間かかります。</p>
                    <p>お住まいの地域によっては、発送からご到着まで最長3日間かかります。</p>
                    <p>離島への配送は、別途料金をいただく場合がございます。</p>
                </div>
                <div class="buy_btn" style="margin-top: 50px;">
                    <a href="#" class="btn">購入に進む</a>
                </div>
            </div>
        </div>
    </div>
    <script>
        src="{{ asset('js/home.js') }}"
          const elementHeight = document.querySelector('.top_area').offsetHeight;
          const container = document.getElementById("container");
          container.style.height = 'calc(100% - ' + elementHeight + 'px)';
        </script>
</body>
</html>