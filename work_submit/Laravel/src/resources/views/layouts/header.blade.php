<link rel="stylesheet" href="{{asset('css/user.css')}}">
<header class="top_area">
    <div class="header_list">
        <div class="start-section">
            <a href="#">
                <img src="{{ asset('img/category/logo.png') }}" class="logo">
            </a>
        </div>
        <div class="center-section"></div>
        <div class="end-section">
            <ul class="header_ul">
                @auth
                @if (Auth::user()->isAdmin())
                <!-- 管理者用 -->
                <li class="header_li">
                    <a class="li_a" href="#">お知らせ</a>
                </li>
                <li class="header_li">
                    <a class="li_a" href="{{ route('admin.index') }}">管理画面</a>
                </li>
                <li class="header_li">
                <form method="POST" action="{{ route('logout') }}">
                @csrf
                    <button type="submit" class="li_a">ログアウト</button>
                </form>
                </li>
                @else
                <!-- 一般　-->
                <li class="header_li">
                    <a class="li_a" href="#">お知らせ</a>
                </li>
                <li class="header_li">
                <form method="POST" action="{{ route('logout') }}">
                @csrf
                    <button type="submit" class="li_a">ログアウト</button>
                </form>
                </li>
                @endif
                @endauth

                @guest
                <li class="header_li">
                    <a class="li_a" href="#">お知らせ</a>
                </li>
                <li class="header_li">
                    <a class="li_a" href="{{ route('login') }}">ログイン</a>
                </li>
                <li class="header_li">
                    <a class="li_a" href="{{ route('register') }}">会員登録</a>
                </li>
                @endguest
            </ul>
        </div>
    </div>
    <div class="products_tub_list">
        <input id="list" type="radio" name="tab_item" checked>
        <label class="tab_label" for="list">一覧</label>
        <input id="favorite" type="radio" name="tab_item">
        <label class="tab_label" for="favorite">お気に入り</label>
        <input id="categoru" type="radio" name="tab_item">
        <label class="tab_label" for="categoru">カテゴリ別</label>
    </div>
</header>