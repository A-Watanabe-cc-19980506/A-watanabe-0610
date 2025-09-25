<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>No Name</title>
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <header class="header">
        <div class="header_list">
            <div class="logo">
                <a href="{{ url('/home') }}">
                    <img src="https://work.code-strategy.app/img/laravel_shopping/logo.png" alt="ロゴ画像" class="logo_image">
                </a>
            </div>
            <div class="center_space"></div>
            <div class="announce">
                <ul class="header_ul">
                    <li class="header_li"><a class="header_li_a" href="#">お知らせ</a></li>
                    @guest
                        <!--ログイン前-->
                        <li class="header_li"><a class="header_li_a" href="{{ route('login') }}">ログイン</a></li>
                        <li class="header_li"><a class="header_li_a" href="{{ route('register.display') }}">会員登録</a></li>
                    @else
                        <!-- ログイン後-->
                        @if(Auth::user()->role == 1)
                            <li class="header_li"><a class="header_li_a" href="{{ route('admin.index') }}">管理者画面</a></li>
                        @endif    
                        <li class="header_li">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="header_li_a logout_button">ログアウト</button>
                            </form>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>

        <div class="tab_all">
            <input id="list" type="radio" name="tab_items" checked>
            <label class="labels" for="list">一覧</label>
            <input id="favorite" type="radio" name="tab_items">
            <label class="labels" for="favorite">お気に入り</label>
            <input id="category" type="radio" name="tab_items">
            <label class="labels" for="category">カテゴリ別</label>
        </div>
    </header>

    <script src=""></script>
</body>

</html>