<html>
    <head>
        <meta charset="UTF-8">
        <title>No Name</title>
        <link rel="stylesheet" href="{{asset('/css/top.css')}}">

    </head>
    <body>
        <div class="header">
            <div class="top-area">
                <div class="header-logo"><img src="{{asset('/img/Logo.jpg')}}" alt="NoName"></div>
                <ul class="header-list">
                    <li class="list-item"><a href="{{route('notice')}}">お知らせ</a></li>
                    @guest
                        <li class="list-item"><a href="{{route('login')}}">ログイン</a></li>
                        <li class="list-item"><a href="{{route('registration')}}">会員登録</a></li>
                    @endguest

                    @auth
                    @php $user = Auth::user(); @endphp

                        @if($user->role === 1)
                        <li class="list-item"><a href="{{route('admin.index')}}">管理画面</a></li>
                        <li class="list-item"><a href="{{route('logout')}}">ログアウト</a></li>
                        @else
                        <li class="list-item"><a href="{{route('logout')}}">ログアウト</a></li>
                        @endif
                    @endauth
                </ul>
            </div>
            <div class="product">
                <label class="product-item list" for="list">一覧</label>
                <label class="product-item favorite" for="favorite">お気に入り</label>
                <label class="product-item category" for="category">カテゴリ別</label>
            </div>
        </div>
    </body>
</html>