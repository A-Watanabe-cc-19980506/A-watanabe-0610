<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>No Name</title>
    <link rel="stylesheet" href="">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <header class="top-area">
        <div class="header-list">
            <div class="start-section">
                <a href="{{ url('/home') }}">
                    <img src="https://work.code-strategy.app/img/laravel_shopping/logo.png" alt="ロゴ画像" class="logo">
                </a>
            </div>
            <div class="center-section"></div>
            <div class="end-section">
                <ul class="header-ul">
                    <li class="header_li"><a class="li_a" href="#">お知らせ</a></li>

                    @guest
                    <!-- 未ログイン -->
                    <li class="header_li"><a class="li_a" href="{{ route('login') }}">ログイン</a></li>
                    <li class="header_li"><a class="li_a" href="{{ route('register.form') }}">会員登録</a></li>
                    @else
                    <!-- ログイン済み -->
                    @if(Auth::user()->role == 1)
                    <!-- 管理者 -->
                    <li class="header_li"><a class="li_a" href="{{ route('admin.index') }}">管理者画面</a></li>
                    @else
                    <!-- 一般ユーザー -->
                    <li class="header_li"><a class="li_a" href="{{ route('user.home') }}">ユーザー画面</a></li>
                    @endif
                    <li class="header_li">
                        <form method="POST" action="{{ route('login.out') }}" style="display:inline;">
                            @csrf
                            <button type="submit" class="li_a" style="background:none;border:none;cursor:pointer;">ログアウト</button>
                        </form>
                    </li>
                    @endguest
                </ul>
            </div>
        </div>

        <div class="products-tab-list">
            <input id="list" type="radio" name="tab-item" checked>
            <label class="tab-label" for="list">一覧</label>
            <input id="favorite" type="radio" name="tab_item">
            <label class="tab-label" for="favorite">お気に入り</label>
            <input id="category" type="radio" name="tab-item">
            <label class="tab-label" for="category">カテゴリ別</label>
        </div>
    </header>

    <div id="container">
        <!-- 一覧 -->
        <div id="list-content">
            {{-- 商品ループ例（今は仮データ） --}}
            <div class="triple-div-parent">
                @foreach ([1,2,3] as $id)
                <div class="triple-div-child">
                    <a class="product-link" href="{{ url('product/detail/'.$id) }}">
                        <div class="product-list-div">
                            <div class="product-upper">
                                <img src="https://work.code-strategy.app/img/laravel_shopping/clothing/suit.jpg" class="product_img">
                            </div>
                            <div class="product-bottom">
                                <span class="product-name">商品{{ $id }}</span>
                                <span class="product-price">¥{{ number_format(1000 * $id) }}</span>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>

        <!-- お気に入り -->
        <div id="favorite_content">
            お気に入り機能はログインするとご利用できます。
        </div>

        <!-- カテゴリ -->
        <div id="category-content">
            <div class="triple-div-parent">
                <div class="triple-div-child">
                    <a class="product-link" href="{{ url('product/category/1') }}">
                        <div class="product-upper">
                            <img src="https://work.code-strategy.app/img/laravel_shopping/category/fashion.jpg" class="product-img">
                        </div>
                        <div class="product-bottom"><span>ファッション</span></div>
                    </a>
                </div>
                <div class="triple-div-child">
                    <a class="product-link" href="{{ url('product/category/2') }}">
                        <div class="product-upper">
                            <img src="https://work.code-strategy.app/img/laravel_shopping/category/toys.jpg" class="product-img">
                        </div>
                        <div class="product-bottom"><span>ホビー</span></div>
                    </a>
                </div>
                <div class="triple-div-child">
                    <a class="product_link" href="{{ url('product/category/3') }}">
                        <div class="product-upper">
                            <img src="https://work.code-strategy.app/img/laravel_shopping/category/books.jpg" class="product-img">
                        </div>
                        <div class="product-bottom"><span>書籍</span></div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src=""></script>
</body>

</html>