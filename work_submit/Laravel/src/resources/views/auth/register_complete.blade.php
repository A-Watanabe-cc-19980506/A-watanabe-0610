<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>登録完了</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>

    <div class="complete_container">

        <!-- タイトル -->
        <p class="complete_title">
            ユーザー登録が完了しました。
        </p>

        <!-- トップへ戻る -->
        <a href="{{ route('top') }}" class="btn_top">
            トップへ戻る
        </a>

        <!-- ログイン -->
        <a href="{{ route('login') }}" class="btn_login">
            ログイン
        </a>

    </div>

</body>

</html>