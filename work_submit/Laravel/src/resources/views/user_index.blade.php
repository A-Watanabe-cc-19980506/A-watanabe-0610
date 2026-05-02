<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>No Name - ユーザートップ</title>
    <link rel="stylesheet" href="{{ asset('css/user.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>
<body>
    <header class="top_area">
        <div class="header_list">
            <div class="start-section">
                <a href="{{ route('user.top') }}">
                    <img src="{{ asset('img/logo.png') }}" alt="ロゴ画像" class="logo">
                </a>
            </div>   
            
            <div class="center-section"></div>
                <div class="end-section">
                    <ul class="header_ul">
                        <li class="header_li"><a class="li_a" href="#">お知らせ</a></li>
                        
                        <!-- 管理者(role=1) -->
                        @if(Auth::check() && (int)Auth::user()->role === 1)
                            <li class="header_li"><a class="li_a" href="{{ route('admin.index') }}">管理画面</a></li>
                        @endif

                        <!-- ログアウト -->
                        <li class="header_li">
                            <form action="{{ route('logout') }}" method="POST" id="logout-form" style="display: none;">
                                @csrf
                            </form>
                            <a class="li_a" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                ログアウト
                            </a>
                        </li>
                    </ul>  
                </div>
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
</body>
</html>