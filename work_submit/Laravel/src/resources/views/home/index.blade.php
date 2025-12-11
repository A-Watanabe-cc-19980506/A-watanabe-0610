<!DOCTYPE html>
<html lang="ja">
<head>
    <title>ユーザートップ</title>
    <link rel="stylesheet" href="">
    <meta name="viewport">
</head>
<body>
<header class="top_area">
    <div class="header_list">


        <div class="center-section">
        </div>

        <div class="end-section">
            <ul class="header_ul">
                <li class="header_li">
                    <a class="li_a" href="">お知らせ</a>
                </li>

                @if (Auth::check())
                    <li class="header_li">
                        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                            @csrf
                            <input type="submit" class="li_a" value="ログアウト">
                        </form>
                    </li>
                @else
                <li class="header_li">
                    <a class="li_a" href="{{ route('login') }}">ログイン</a>
                </li>
                <li class="header_li">
                    <a class="li_a" href="{{ route('register.index') }}">会員登録</a>
                </li>
                @endif
            </ul>
        </div>
    </div>
</header>
</body>
</html>