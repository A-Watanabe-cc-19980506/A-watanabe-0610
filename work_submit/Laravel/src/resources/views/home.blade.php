<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="{{ asset('/css/top.css') }}">
        <title>No Name</title>
    </head>
    <body>
        <header class="top_area">
            <div class="header_list">
                <div class="header_logo">
                    <a href="{{ route('home') }}">
                        <img src="{{ asset('img/logo.png') }}" alt="トップロゴ" class="logo">
                    </a>
                </div>
                <div class="center_space"></div>
                <div class="header_menu">
                    <ul class="menu_ul">
                        @auth
                            @if(Auth::user()->role === 1)
                                <li class="menu_li">
                                    <a class="li_a" href="{{ route('notification') }}">お知らせ</a>
                                </li>
                                <li class="menu_li">
                                    <a class="li_a" href="{{ route('admin.index') }}">管理画面</a>
                                </li>
                                <li class="menu_li">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="li_a" style="background: none; border: none; padding: 0; cursor: pointer;">
                                            ログアウト
                                        </button>
                                    </form>
                                </li>
                            @endif

                            @if(Auth::user()->role === 0)
                                <li class="menu_li">
                                    <a class="li_a" href="{{ route('notification') }}">お知らせ</a>
                                </li>
                                <li class="menu_li">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="li_a" style="background: none; border: none; padding: 0; cursor: pointer;">
                                            ログアウト
                                        </button>
                                    </form>
                                </li>
                            @endif
                        @endauth

                        @guest
                            <li class="menu_li">
                                <a class="li_a" href="{{ route('notification') }}">お知らせ</a>
                            </li>
                            <li class="menu_li">
                                <a class="li_a" href="{{ route('login') }}">ログイン</a>
                            </li>
                            <li class="menu_li">
                                <a class="li_a" href="{{ route('register.form') }}">会員登録</a>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>

            <!-- カテゴリ別商品一覧 -->
            <div class="product_line">
                <input id="list" type="radio" name="tab_item" checked>
                <label class="tab_label" for="list">一覧</label>
                <input id="favorite" type="radio" name="tab_item">
                <label class="tab_label" for="favorite">お気に入り</label>
                <input id="category" type="radio" name="tab_item">
                <label class="tab_label" for="category">カテゴリ別</label>
            </div>
        </header>
    </body>
</html>
