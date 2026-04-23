<!DOCTYPE html>
<html lang="ja">
    <head>
        <title>ログイン画面</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="{{asset('/css/login.css') }}">
    </head>
    <body>
        <div class="form_all">
            <h2>ログイン</h2>
            <form method="post" action="/login">
                @csrf 
                <label class="label_text" fot="email">メールアドレス</label>
                <br>
                <input class="input_text" type="email" name="email" required>
                <br>
                <label class="label_text" for="password">パスワード</label>
                <br>
                <input class="input_text" type="password" name="password" required>
                <br>
                <input class="submit_button" type="submit" value="ログイン">
                <br>
                <a href="/registration" class="no_regist">会員登録がまだの方はコチラ</a>
            </form>
        </div>
        <footer>
        </footer>
    </body>
</html>
