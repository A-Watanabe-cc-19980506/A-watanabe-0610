<html>

<head>
    <title>No Name</title>
    <link rel="stylesheet" href="{{ asset('css/top.css') }}">
    <link rel="stylesheet" href="{{ asset('css/detail.css') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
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

                @auth
                <div id="favorite_btn" data-product-id="{{ $product->id }}">
                    @if($isFavorite)
                    <span class="material-symbols-outlined fav_on" id="fav_icon" style="cursor:pointer;">favorite</span>
                    @else
                    <span class="material-symbols-outlined" id="fav_icon" style="cursor:pointer;">favorite</span>
                    @endif
                </div>
                @endauth

                <p><span class="price">¥{{ number_format($product->taxed_price) }}</span>(税込)</p>

                <div class="note">
                    <p><strong>注意事項</strong></p>
                    <p>{{ $product->description }}</p>
                </div>

                <div class="buy_btn">
                    <a href="#">購入に進む</a>
                </div>

            </div>

        </div>
    </div>

    @auth
    <script>
        let isProcessing = false;

        document.getElementById('favorite_btn').addEventListener('click', async function() {
            if (isProcessing) return;
            isProcessing = true;

            const productId = this.dataset.productId;
            const icon = document.getElementById('fav_icon');
            const isOn = icon.classList.contains('fav_on');

            try {
                if (isOn) {
                    const res = await fetch(`/favorites/${productId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Content-Type': 'application/json',
                        },
                    });
                    const data = await res.json();
                    if (data.status === 'removed') {
                        icon.classList.remove('fav_on');
                        icon.style.color = '';
                    }
                } else {
                    const res = await fetch('/favorites', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            product_id: productId
                        }),
                    });
                    const data = await res.json();
                    if (data.status === 'added') {
                        icon.classList.add('fav_on');
                    }
                }
            } catch (error) {
                console.error('エラーが発生しました', error);
                alert('エラーが発生しました。もう一度お試しください。');
            } finally {
                isProcessing = false;
            }
        });
    </script>
    @endauth

</body>

</html>