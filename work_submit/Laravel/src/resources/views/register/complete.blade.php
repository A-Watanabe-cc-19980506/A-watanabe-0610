<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>完了画面</title>
    <link rel="stylesheet" href="{{ asset('css/register/complete.css') }}">
</head>
<body>
    <div class="container">
        <h1 class="title">ユーザー登録が完了しました。</h1>
        <div class="register_form">
            <form action="{{ route('main') }}" method="get">
                <div class="submit_container">
                    <input class="submit_btn" type="submit" value="トップへ戻る">
                </div>
            </form>
            <form action="{{ route('login') }}" method="get">
                <div class="submit_container">
                    <input class="submit_btn back" type="submit" value="ログイン">
                </div>
            </form>
        </div>
    </div>
</body>
</html>