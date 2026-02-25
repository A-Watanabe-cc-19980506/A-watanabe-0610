<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>完了画面</title>
    <link rel="stylesheet" href="{{ asset('css/completed.css') }}">
</head>
<body>
    <div class="container">
        <h1 class="title">ユーザー登録が完了しました。</h1>
        <div class="register_form">
            <form action="/register" method="get">
                <div class="submit_container">
                    <input class="submit_btn" type="submit" name="" value="トップへ戻る">
                </div>
            </form>
            <form action="/login" method="get">
                <div class="submit_container">
                    <input class="submit_btn back" type="submit" name="" value="ログイン">
                </div>
            </form>
        </div>
    </div>
</body>
</html>