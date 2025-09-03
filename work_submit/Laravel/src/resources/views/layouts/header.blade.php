<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'No Name')</title>
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @yield('css')
</head>

<body>
    {{-- $headerClass があればそれを使う、なければ header-height --}}
    <header class="top-area {{ $headerClass ?? 'header-height' }}">
        <div class="header-list {{ isset($showTabs) ? '' : 'header-upper' }}">
            <div class="start-section">
                <a href="{{ url('/') }}">
                    <img src="https://work.code-strategy.app/img/laravel_shopping/logo.png" alt="ロゴ画像" class="logo">
                </a>
            </div>
            <div class="center-section"></div>
            <div class="end-section">
                <ul class="header-ul">
                    <li class="header-li"><a class="li-a" href="{{ route('notifications.index') }}">お知らせ</a></li>

                    @guest
                        <li class="header-li"><a class="li-a" href="{{ route('login') }}">ログイン</a></li>
                        <li class="header-li"><a class="li-a" href="{{ route('register.form') }}">会員登録</a></li>
                    @else
                        @if(Auth::user()->role == 1)
                            <li class="header-li"><a class="li-a" href="{{ route('admin.index') }}">管理者画面</a></li>
                        @endif
                        <li class="header-li">
                            <form method="POST" action="{{ route('login.out') }}">
                                @csrf
                                <button type="submit" class="li-a logout-button">ログアウト</button>
                            </form>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>

        {{-- タブが必要な場合だけ表示 --}}
        @isset($showTabs)
        <div class="products-tab-list">
            <input id="list" type="radio" name="tab-item" checked>
            <label class="tab-label" for="list">一覧</label>
            <input id="favorite" type="radio" name="tab-item">
            <label class="tab-label" for="favorite">お気に入り</label>
            <input id="category" type="radio" name="tab-item">
            <label class="tab-label" for="category">カテゴリ別</label>
        </div>
        @endisset
    </header>

    <div id="container">
        @yield('content')
    </div>

    @yield('js')
</body>

</html>