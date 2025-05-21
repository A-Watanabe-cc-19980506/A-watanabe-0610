<div class="header_list">
    <div class="top_left">
        <a href="/user"><img src="{{ asset('img/category/td_img.jpg') }}" alt="ロゴ画像" class="td"></a>
    </div>
    <div class="top_center"></div>
    <div class="top_right">
        <ul class="header_ul">
            @if(auth()->check())
                @if(auth()->user()->role == \App\Models\User::ROLE_ADMIN)
                    <li class="li_left">
                        <a class="header_li" href="{{ route('news') }}">お知らせ</a>
                    </li>
                    <li>
                        <a class="header_li" href="{{ route('admin.index') }}">管理画面</a>
                    </li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="logout">ログアウト</button>
                        </form>
                    </li>
                @else
                    <li class="li_left">
                        <a class="header_li" href="{{ route('news') }}">お知らせ</a>
                    </li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="logout">ログアウト</button>
                        </form>
                    </li>
                @endif
            @else
                <li class="li_left">
                    <a class="header_li" href="{{ route('news') }}">お知らせ</a>
                </li>
                <li>
                    <a class="header_li" href="/login">ログイン</a>
                </li>
                <li>
                    <a class="header_li" href="/regist">会員登録</a>
                </li>
            @endif
        </ul>
    </div>
</div>