<header class="top_area">
    <div class="header_list">
        <div class="start-section">
            <a href="{{ route('home') }}">
                <img src="{{ asset('img/logo.png') }}" alf="ロゴ画像" class="logo">
            </a>
        </div>
        <div class="center-section"> </div>
        <div class="end-section">
            <ul class="header_ul">
                <li class="header_li">
                    <a class="li_a" href="{{ route('notifications.list') }}">お知らせ</a>
                </li>
                @guest
                    <li class="header_li">
                        <a class="li_a" href="{{ route('login') }}">ログイン</a>
                    </li>
                    <li class="header_li">
                        <a class="li_a" href="{{ route('sign-up.showSignupForm') }}">会員登録</a>
                    </li>
                @endguest

                @auth
                    @if(Auth::user()->role === \App\Models\User::ROLE_ADMIN)
                        <li class="header_li">
                            <a class="li_a" href="{{ url('/admin') }}">管理画面</a>
                        </li>
                    @endif
                    <li class="header_li">
                        <a class="li_a" href="{{ route('logout') }}"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">ログアウト</a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                @csrf
                            </form>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
    @if(!empty($showExtra))
        <div class="products_tub_list">
            <input id="list" type="radio" name="tab_item" checked>
            <label class="tab_label" for="list">一覧</label>
            <input id="favorite" type="radio" name="tab_item">
            <label class="tab_label" for="favorite">お気に入り</label>
            <input id="category" type="radio" name="tab_item">
            <label class="tab_label" for="category">カテゴリ別</label>
        </div>
    @endif
</header>