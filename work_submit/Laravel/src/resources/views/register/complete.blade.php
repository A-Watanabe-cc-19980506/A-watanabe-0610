<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>登録完了</title>
    <link rel="stylesheet" href="{{ asset('/css/register_input.css') }}">
</head>

<body>
    <div id="container">
        <p class="title">ユーザー登録が完了しました。</p>
        <a class="top_btn" href="{{route('user.top')}}">トップへ戻る</a>
        <a class="login_btn" href="{{route('login')}}">ログイン</a>
    </div>
</body>

</html>