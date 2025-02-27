<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link href="/css/style.css" rel="stylesheet">
    <title>No Name</title>
</head>

<body>
    <header>
        <div class="header_list_info">
            <img src="https://work.code-strategy.app/img/laravel_shopping/logo.png" alt="ロゴ画像" class="logo">
            <div class="end_section">
                <ul class="header_url_ul">
                    <li class="header_url_li"><a href="/information" class="li_link">お知らせ</a></li>

                    @if(Auth::check())
                    @if(Auth::user()->role === 1)
                    <li class="header_url_li"><a href="/admin" class="li_link">管理画面</a></li>
                    @endif
                    <li class="header_url_li"><a href="/logout" class="li_link">
                            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                                @csrf
                                <button type="submit" class="li_link" style="background: none; border: none; cursor: pointer;">
                                    ログアウト
                                </button>
                            </form>
                        </a></li>
                    @else
                    <li class="header_url_li"><a href="/login" class="li_link">ログイン</a></li>
                    <li class="header_url_li"><a href="/register" class="li_link">会員登録</a></li>
                    @endif
                </ul>

            </div>
        </div>
    </header>

    <div class="product_info">

        <div class="product_info_left">

            <img src="{{ asset('storage/' . str_replace('public/', '', $products->image_path)) }}" alt="{{ $products->name }}" class="info_img_info">
            @auth

        </div>
        <div class="product_info_right">
            <h1>{{ $products->name }}</h1>
            
            
            @if($existingFavorite)
            <form action="{{ route('favorite.destroy', ['id' => $products->id]) }}" method="POST">
                @csrf
                @method('DELETE') <!-- DELETE メソッドを指定 -->
                <input type="hidden" name="user_id" value="{{ Auth::user()->id }}" required>
                <input type="hidden" name="product_id" value="{{ $products->id }}" required>

                <button type="submit" style="background: transparent; border: none; font-size:25px; color:gray;">
                    <i class="bi bi-heart"></i>
                </button>


            </form>
            @else

            <form action="{{ route('favorite.store', ['id' => $products->id]) }}" method="POST">
                @csrf
                <input type="hidden" name="user_id" value="{{ Auth::user()->id }}" required>
                <input type="hidden" name="product_id" value="{{ $products->id }}" required>
                <!-- まだお気に入り登録されていない場合 -->
                <button type="submit" style="background: transparent; border: none; font-size:25px; color:red;">
                    <i class="bi bi-heart"></i>
                </button>
                @endif
            </form>
            @endauth

            <p class="product_info_price">¥{{ $products->price }}<span class="tax">(税込)</span></p>
            <div class="attention">
            <h3>注意事項</h3>
            <p>発送にはご注文から最長で1週間かかります。<br>
                お住いの地域によっては、発送からご到着まで最長3日間かかります。<br>
                離島への配送は、別途料金をいただく場合がございます。</p><br>
            </div>

            <div class="buy_btn">
            <a href="#" >購入に進む</a>
            </div>
        </div>
    </div>

</body>

</html>