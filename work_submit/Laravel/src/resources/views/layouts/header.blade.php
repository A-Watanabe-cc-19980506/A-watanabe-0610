<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'No Name')</title>
    <link rel="stylesheet" href="{{ asset('css/user.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @yield('css')
</head>

<body>
    <header class="top_area">
        <div class="header_list">
            <div class="logo">
                <a href="{{ route('user.top') }}">
                    <img src="{{ asset('img/logo.png') }}" alt="ロゴ画像">
                </a>
            </div>
            <div class="center_section"></div>
            <div class="header_navi">
                <ul class="header_ul">
                    @guest
                        <li class="header_li"><a class="li_a" href="{{ route('notifications.index') }}">お知らせ</a></li>
                        <li class="header_li"><a class="li_a" href="{{ route('login') }}">ログイン</a></li>
                        <li class="header_li"><a class="li_a" href="{{ route('register.show') }}">会員登録</a></li>
                    @else
                        <li class="header_li"><a class="li_a" href="{{ route('notifications.index') }}">お知らせ</a></li>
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
        @isset($showTabs)
            <div class="products_tab_list">
                <input id="list" type="radio" name="tab_item" hidden checked>
                <label class="tab_label" for="list">一覧</label>
                <input id="favorite" type="radio" name="tab_item" hidden>
                <label class="tab_label" for="favorite">お気に入り</label>
                <input id="category" type="radio" name="tab_item" hidden>
                <label class="tab_label" for="category">カテゴリ別</label>
            </div>
        @endisset
    </header>

    <div id="container">
        @yield('content')
    </div>
    @yield('js')


</body>


</html>
