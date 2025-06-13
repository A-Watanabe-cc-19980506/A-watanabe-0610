<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>No Name</title>
    <link rel="stylesheet" href="{{ asset('css/top.css') }}">
</head>

<body>
    <header class="top_area">
        <div class="header_list">
            <div class="start-section">
                <a href="{{route('user.top')}}">
                    <img src="img/logo.png" alt="ロゴ画像" class="logo">
                </a>
            </div>
            <div class="center-section"></div>
            <div class="end-section">
                <ul class="header_ul">
                    @if(!auth()->check())
                    <li class="header_li">
                        <a class="li_a" href="">お知らせ</a>
                    </li>
                    <li class="header_li">
                        <a class="li_a" href="{{route('login')}}">ログイン</a>
                    </li>
                    <li class="header_li">
                        <a class="li_a" href="{{route('register.input')}}">会員登録</a>
                    </li>
                    @elseif(auth()->user()->role==1)
                    <li class="header_li">
                        <a class="li_a" href="">お知らせ</a>
                    </li>
                    <li class="header_li">
                        <a class="li_a" href="{{route('admin.index')}}">管理画面</a>
                    </li>
                    <li class="header_li">
                        <a class="li_a" href="{{route('logoutExec')}}">ログアウト</a>
                    </li>
                    @elseif(auth()->user()->role==0)
                    <li class="header_li">
                        <a class="li_a" href="">お知らせ</a>
                    </li>
                    <li class="header_li">
                        <a class="li_a" href="{{route('logoutExec')}}">ログアウト</a>
                    </li>
                    @endif
                </ul>
            </div>
        </div>
        <div class="products_tub_list">
            <input id="list" type="radio" name="tab_item" checked>
            <label class="tab_label" for="list">一覧</label>
            <input id="favorite" type="radio" name="tab_item">
            <label class="tab_label" for="favorite">お気に入り</label>
            <input id="category" type="radio" name="tab_item" checked>
            <label class="tab_label" for="category">カテゴリ別</label>
        </div>
    </header>
</body>

</html>