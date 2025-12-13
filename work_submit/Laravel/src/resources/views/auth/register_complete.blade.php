<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>登録完了</title>
    <link rel="stylesheet" href="{{ asset('css/complete.css') }}">
</head>
<body>
    <div class="message">ユーザー登録が完了しました。</div>

    <div class="button-container">
        <a href="{{ url('/') }}" class="btn btn-top">トップへ戻る</a>
        <a href="{{ route('login') }}" class="btn btn-login">ログイン</a>
    </div>
</body>
</html>