<html>

<head>
    <title>No Name</title>
    <link rel="stylesheet" href="{{ asset('css/top.css') }}">
    <link rel="stylesheet" href="{{ asset('css/detail.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>

    <header class="top_area">

        <div class="header_list">

            <div class="start-section">
                <a href="{{ route('top') }}">
                    <img src="https://work.code-strategy.app/img/laravel_shopping/logo.png" class="logo">
                </a>
            </div>

            <div class="center-section"></div>

            <div class="end-section">
                <ul class="header_ul">

                    <li class="header_li">
                        <a class="li_a" href="{{ route('notification.index') }}">お知らせ</a>
                    </li>

                    @guest
                    <li class="header_li">
                        <a class="li_a" href="{{ route('login') }}">ログイン</a>
                    </li>
                    <li class="header_li">
                        <a class="li_a" href="{{ route('register') }}">会員登録</a>
                    </li>
                    @endguest

                    @auth
                    @if((int)auth()->user()->role === \App\Models\User::ROLE_ADMIN)
                    <li class="header_li">
                        <a class="li_a" href="{{ route('admin.index') }}">管理画面</a>
                    </li>
                    @endif
                    <li class="header_li">
                        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                            @csrf
                            <a class="li_a" href="#"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                ログアウト
                            </a>
                        </form>
                    </li>
                    @endauth

                </ul>
            </div>

        </div>

    </header>

    <!-- 商品詳細 -->
    <div id="container">
        <div class="product_div">

            <div class="left_div">
                <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="detail_image">
            </div>

            <div class="right_div">

                <p class="product_name">{{ $product->name }}</p>

                {{-- お気に入りボタン（ログイン時のみ表示） --}}
                @auth
                <div id="favorite_btn" data-product-id="{{ $product->id }}">
                    @if($isFavorite)
                    <span class="heart on" style="color:red;">♥</span>
                    @else
                    <span class="heart off" style="color:red;">♡</span>
                    @endif
                </div>
                @endauth

                <p class="price">¥{{ number_format($product->taxed_price) }}(税込)</p>

                <div class="note">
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

    @auth
    <script>
        document.getElementById('favorite_btn').addEventListener('click', function() {
            const productId = this.dataset.productId;
            const heart = this.querySelector('.heart');
            const isOn = heart.classList.contains('on');

            if (isOn) {
                fetch(`/favorites/${productId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Content-Type': 'application/json',
                        },
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.status === 'removed') {
                            heart.classList.remove('on');
                            heart.classList.add('off');
                            heart.textContent = '♡';
                        }
                    });
            } else {
                fetch('/favorites', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            product_id: productId
                        }),
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.status === 'added') {
                            heart.classList.remove('off');
                            heart.classList.add('on');
                            heart.textContent = '♥';
                        }
                    });
            }
        });
    </script>
    @endauth

</body>

</html>