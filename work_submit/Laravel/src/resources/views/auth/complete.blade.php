<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="{{ asset('/css/register.css') }}">
        <title>登録完了</title>
    </head>
    <body>
        <div class="contents">
            <p class="form_title">ユーザー登録が完了しました。</p>
            <a class="btn" href="{{ route('home') }}">トップへ戻る</a>
            <a class="btn-back" href="{{ route('login') }}">ログイン</a>
        </div>
    </body>
</html>
