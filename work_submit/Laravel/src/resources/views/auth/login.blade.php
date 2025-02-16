<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ログイン</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/css/style.css" rel="stylesheet">
</head>

<body>
    <div class="authentication">
            <h3 class="authentication_ttl">ログイン</h3>
        <div class="container">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                @if ($errors->any())

                @foreach ($errors->all() as $error)
                <p class = "error_login">{{ $error }}</p>
                @endforeach
                @endif
                <div class="form-group_login">
                    <label for="email">メールアドレス</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </div>

                <div class="form-group_login">
                    <label for="password">パスワード</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="form-group">
                    <button type="submit">ログイン</button>
                </div>
            </form>
            <a href="/register" class="link_register">会員登録がまだの方はコチラ</a>
        </div>
    </div>

</body>

</html>