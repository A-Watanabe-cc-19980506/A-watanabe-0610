<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/css/style.css" rel="stylesheet">
    <title>登録完了</title>
</head>

<body>
    <div class="authentication">

        <h2 class="authentication_ttl">ユーザー登録が完了しました。</h2>
        <div class="container">
            <div class="form-group">
                <button type="submit" onclick="history.back()">トップへ戻る</button>
            </div>
            <div class="return_back">
                <form action="/login" method="get">
                    <button type="submit">ログイン</button>
                </form>
            </div>
        </div>
</body>

</html>