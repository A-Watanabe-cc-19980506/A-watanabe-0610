<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>No Name</title>
    <link rel="stylesheet" href="{{ asset('css/user.css') }}">
</head>

<body>
    <header class="top_area">
        <div class="header_list">
            <div class="logo">
                <a href="{{ route('user.top') }}">
                    <img src="{{ asset('img/logo.png') }}" alt="ロゴ画像">
                </a>
            </div>
            <div class="center-section"></div>
            <div class="header_navi">
                <ul class="header_ul">
                    @guest
                        <li class="header_li"><a class="li_a" href="">お知らせ</a></li>
                        <li class="header_li"><a class="li_a" href="{{ route('login') }}">ログイン</a></li>
                        <li class="header_li"><a class="li_a" href="{{ route('register.show') }}">会員登録</a></li>
                    @else
                        <li class="header_li"><a class="li_a" href="">お知らせ</a></li>
                        @if (auth()->user()->role === \App\Models\User::ROLE_ADMIN)
                            <li class="header_li"><a class="li_a" href="{{ route('admin.index') }}">管理画面</a></li>
                        @endif
                        <li class="header_li">
                            <form action="{{ route('logout.exec') }}" method="POST">
                                @csrf
                                <button type="submit" class="li_a">ログアウト</button>
                            </form>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
        <div class="tab_list">
            <input type="radio" name="tab_item" id="list" checked>
            <label for="list" class="tab_label">一覧</label>
            <input type="radio" name="tab_item" id="favorite">
            <label for="favorite" class="tab_label">お気に入り</label>
            <input type="radio" name="tab_item" id="category">
            <label for="category" class="tab_label">カテゴリ別</label>
        </div>
    </header>
</body>

</html>
