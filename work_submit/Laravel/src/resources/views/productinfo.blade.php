<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <link href="/css/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $products->name }}</title>
</head>

<body>
    <header>
        <div class="header_list_info">
            <a href="{{ route('index') }}">
                <img src="https://work.code-strategy.app/img/laravel_shopping/logo.png" alt="ロゴ画像" class="logo">
            </a>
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
    </header>

    <div class="product_info">

        <div class="product_info_left">

            <img src="{{ asset('storage/' . str_replace('public/', '', $products->image_path)) }}" alt="{{ $products->name }}" class="info_img_info">


        </div>
        <div class="product_info_right">
            <h2>{{ $products->name }}</h2>

            @auth
            <button id="likeButton" style="background: transparent; border: none; font-size:25px;">
                <i class="bi bi-heart {{ !($existingFavorite ?? false) ? 'text-secondary' : 'text-danger' }}"></i>
            </button>

            @endauth


            <p class="product_info_price">¥{{ number_format($products->price) }}<span class="tax">(税込)</span></p>
            <div class="attention">
                <h3>注意事項</h3>
                <p class="product_dtl">発送にはご注文から最長で1週間かかります。<br>
                    お住いの地域によっては、発送からご到着まで最長3日間かかります。<br>
                    離島への配送は、別途料金をいただく場合がございます。</p><br>
            </div>

            <div class="buy_btn">
                <a href="#">購入に進む</a>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('#likeButton').on('click', function(e) {
                e.preventDefault();
                const heart = $(this).find('i');

                $.ajax({
                    url: "{{ route('favorite.toggle', ['id' => $product_id]) }}",
                    method: 'POST',
                    data: {
                        product_id: "{{ $product_id }}"
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(data) {
                        if (data.existingFavorite) {
                            heart.removeClass('text-secondary').addClass('text-danger');
                        } else {
                            heart.removeClass('text-danger').addClass('text-secondary');
                        }
                    },
                });
            });
        });
    </script>


</body>

</html>