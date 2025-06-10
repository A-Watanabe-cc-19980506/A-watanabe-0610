<html>

<head>
    <title>{{ $products->name }}</title>
    <link rel="stylesheet" href="{{ asset('css/top.css') }}">
    <meta name="csrf-token" content="In2QhCVZKMDRQbBSKvN7srhk7GFD6sUcttMychSH">
    <!--Outlinedを読み込む場合-->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />

    <!--Roundedを読み込む場合-->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />

    <!--Sharpを読み込む場合は-->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Sharp:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
</head>

<body>
    <header class="top_area" style="height: 3rem;">
        <div class="header_list" style="padding-top: 8px;">
            <div class="start-section">
                <a href="{{ Route('top') }}"><img src="{{asset('img/logo.png')}}" alt="ロゴ画像" class="logo"></a>
            </div>
            <div class="center-section">
            </div>
            <div class="end-section">
                <ul class="header_ul">
                    <li class="header_li"><a class="li_a" href="{{ Route('top_notice') }}">お知らせ</a></li>
                    @if (!Gate::denies('access-admin'))
                        <li class="header_li"><a class="li_a" href="{{ Route('admin.index') }}">管理画面</a></li>
                    @endif
                    @if(Auth::check())
                        <li class="header_li"><a class="li_a" href="{{ URL('logout') }}">ログアウト</a></li>
                    @else
                        <li class="header_li"><a class="li_a" href="{{ Route('login.form')}}">ログイン</a></li>
                        <li class="header_li"><a class="li_a" href="{{ URL('register') }}">会員登録</a></li>
                    @endif
                </ul>
            </div>
        </div>
    </header>
    <div id="container" style="height: calc(100% - 49px);">
        <div class="product_div">
            <div class="left_div">
                <img class="detail_image" src="{{ asset('storage/' . $products->image_path) }}">
            </div>
            <div class="right_div">
                <p class="name_product">{{ $products->name }}</p>
                @if(Auth::check())
                    <span class="material-symbols-outlined {{ $isFavorited ? 'fav_on' : '' }}" id="fav_icon">favorite</span>
                    <script>
                        const favIcon = document.getElementById('fav_icon');
                        let isProcessing = false;
                        favIcon.addEventListener('click', () => {
                            // 2度押し
                            if (isProcessing) return;
                            isProcessing = true;

                            const icon = document.getElementById('fav_icon');
                            const isFavorited = icon.classList.contains('fav_on');
                            const url = isFavorited
                                ? "{{ route('unfavorite', ['product' => $products->id]) }}"
                                : "{{ route('favorite', ['product' => $products->id]) }}";
                            fetch(url, {
                                method: isFavorited ? 'DELETE' : 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({})
                            })
                                .then(response => response.json())
                                .then(data => {
                                    favIcon.classList.toggle('fav_on');
                                })
                                .catch(error => {
                                    console.error('お気に入り登録エラー:', error);
                                })
                                .finally(() => {
                                    isProcessing = false; // 処理完了後に再度クリック許可
                                });
                        });
                    </script>
                @endif
                <p><span class="price" id="product_price{{ $products->id }}">
                        <script> function getInteger(currency) {
                                const id = document.getElementById('product_price{{ $products->id }}');
                                const amount = currency;
                                var formattedAmount = amount.toLocaleString('ja-JP', { style: 'currency', currency: 'JPY' });
                                id.innerText = formattedAmount;
                            }
                            getInteger({{ $products->getTaxedPriceAttribute() }});</script>
                    </span>(税込)</p>
                <div class="note">
                    <p><strong>注意事項</strong></p>
                    <p>発送にはご注文から最長で1週間かかります。</p>
                    <p>お住いの地域によっては、発送からご到着まで最長3日間かかります。</p>
                    <p>離島への配送は、別途料金をいただく場合がございます。</p>
                </div>
                <div class="buy_btn">
                    <a onclick="
                    @if(!Auth::check())
                        alert('購入するにはログインが必要です。');
                    @endif
                    " href="#">購入に進む</a>
                </div>
            </div>
        </div>
    </div>
    <span hidden="" id="hidden_product_id" data-product-id="1"></span>
    <span hidden="" id="hidden_user_id" data-user-id="1"></span>
    <script src=""></script>
    <script>
        const elementHeight = document.querySelector('.top_area').offsetHeight;
        const container = document.getElementById("container");
        container.style.height = 'calc(100% - ' + elementHeight + 'px)';
    </script>
</body>

</html>