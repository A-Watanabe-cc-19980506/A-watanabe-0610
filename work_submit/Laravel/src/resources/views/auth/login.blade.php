<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="{{ asset('/css/login.css') }}">
        <title>ログイン</title>
    </head>
    <body>
        <div class="contents">
            <p class="form__title"><b>ログイン</b></p>
            <form method="POST" action="{{ route('login.process') }}">
                @csrf
                <label><b>メールアドレス</b></label>
                <br>
                <input class="form__input" type="email" name="email" required>
                <br>
                <label><b>パスワード</b></label>
                <br>
                <input class="form__input" type="password" name="password" required>
                <input class="btn" type="submit" value="ログイン">
            </form>
            <a href="{{ route('register.form') }}">会員登録がまだの方はコチラ</a>
        </div>
    </body>
</html>
