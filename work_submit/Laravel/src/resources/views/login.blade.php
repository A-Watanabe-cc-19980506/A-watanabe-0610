<html>
<head>
    <meta charset="UTF-8">
    <title>ログイン</title>
</head>
<body>
    <h1>ログイン</h1>
    <form method="POST" action="/login">
        @csrf
        <label>メールアドレス</label><br>
        <input type="email" name="email"><br><br>

        <label>パスワード</label><br>
        <input type="password" name="password"><br><br>

        <button type="submit">ログイン</button>
    </form>

    <a href="{{ route('register') }}">会員登録がまだの方はコチラ</a>
</body>
</html>