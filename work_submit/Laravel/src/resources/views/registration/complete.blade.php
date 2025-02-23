<html>

<head>
    <title>登録完了</title>
    <link rel="stylesheet" href="{{ asset('css/registration/complete.css') }}">
</head>

<body>
    <div id="container">
        <p class="complete">ユーザー登録が完了しました。</p>
        <!-- 登録ボタン -->
        <div class="top_back">
            <a href="{{ url('/top') }}">トップへ戻る</a>
        </div>
        <!-- ログインボタン -->
        <div class="login_link">
            <a href="{{ url('/login') }}">ログイン</a>
        </div>
    </div>
</body>

</html>