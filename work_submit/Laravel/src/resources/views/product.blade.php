<html>

<head>
    <title>{{ $product->name }}</title>
    <link rel="stylesheet" href="{{ asset('css/top.css') }}">
    <link rel="stylesheet" href="{{ asset('css/puroduct.css') }}">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200">
    <script src="{{ asset('/js/product.js') }}" crossorigin="anonymous"></script>
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <header class="top_area">
        <div class="header_list">
            <div class="start-section">
                <a href="https://work.code-strategy.app/work/laravel"><img
                        src="https://work.code-strategy.app/img/laravel_shopping/logo.png" alt="ロゴ画像" class="logo"></a>
            </div>
            <div class="center-section">
            </div>
            <!--ログイン後表示-->
            @auth
                <div class="end-section">
                    <ul class="header_ul">
                        <li class="header_li"><a class="li_a" href="{{ route('notification.index') }}">お知らせ</a></li>
                        @if(Auth::user()->role === 1)
                            <li class="header_li"><a class="li_a" href="{{ route('admin.index') }}">管理者画面</a></li>
                        @endif
                        <li class="header_li">
                            <form class="logout_form" method="POST" action="{{ route('logout') }}">
                                @csrf
                                <input type="submit" name="tab_item" id="logout_input">
                                <label for="logout_input" class="logout_a">ログアウト</label>
                            </form>
                    </ul>
                </div>
            @endauth
            <!--ログアウト後表示-->
            @guest
                <div class="end-section">
                    <ul class="header_ul">
                        <li class="header_li"><a class="li_a" href="{{ route('notification.index') }}">お知らせ</a></li>
                        <li class="header_li"><a class="li_a" href="{{ route('login') }}">ログイン</a></li>
                        <li class="header_li"><a class="li_a" href="{{ route('registration.index') }}">会員登録</a></li>
                    </ul>
                </div>
            @endguest
        </div>
        <div class="products_tub_list">
            <input id="list" type="radio" name="tab_item" checked="">
            <label class="tab_label" for="list">一覧</label>
            <input id="favorite" type="radio" name="tab_item">
            <label class="tab_label" for="favorite">お気に入り</label>
            <input id="category" type="radio" name="tab_item">
            <label class="tab_label" for="category">カテゴリ別</label>
        </div>
    </header>
    <div id="container">
        <!--商品詳細ページ-->
        <div id="container" style="height: calc(100% - 49px);">
            <div class="product_div">
                <div class="left_div">
                    @if($product->category)
                        <img class="detail_image"
                            src="{{ asset('img/category/' . $product->category->category_img_path) }}">
                    @endif
                </div>
                <div class=" right_div">
                    <p class="product_name">{{ $product->name }}</p>
                    <!--ログイン状態だとお気に入り機能表示-->
                    @auth
                        @if ($product->favorites->where('user_id', auth()->id())->count())
                            {{-- いいね --}}
                            <form action="{{ route('favorites.store', $product->id) }}" method="POST">
                                @csrf
                                <span class="like-button" id="like+1">
                                    <span class="material-symbols-outlined fav_on" id="fav_icon">favorite</span>
                                </span>
                            </form>
                            {{-- いいね解除 --}}
                        @else
                            <form action="{{ route('favorites.destroy', $product->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <span class="like-button" id="like-1">
                                    <span class="material-symbols-outlined" id="fav_icon">favorite</span>
                                </span>
                            </form>
                        @endif
                    @endauth
                    <p><span class="price">¥{{ $product->price }}</span>(税込)</p>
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
        <script>
            const likeButton = document.querySelector('.material-symbols-outlined');
            likeButton.addEventListener('click', async (e) => {
                //クリックされた要素を取得しています。
                const clickedEl = e.target
                //クリックされた要素にfav_onというクラスがあれば削除し、なければ付与します。これにより星の色の切り替えができます。      
                clickedEl.classList.toggle('fav_on')
                //商品のidを取得しています。
                const Fav_iconId = e.target.id
                //fetchメソッドを利用し、バックエンドと通信します。非同期処理のため、画面がかくついたり、真っ白になることはありません。
                const res = await fetch('/products/{$product}', {
                    //リクエストメソッドはPOST
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    //バックエンドにいいねをした記事のidを送信します。
                    body: JSON.stringify({ product_id: product_id })
                })
                    .then((res) => res.json())
            })
        </script>
</body>

</html>