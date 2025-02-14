<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/css/style.css" rel="stylesheet">
    <title>Document</title>
</head>

<body>
    <div class="container">
        <h2 class="authentication_ttl">ユーザー登録が完了しました。</h2>
        <div class="form-group">
            <button type="submit" onclick="history.back()">トップへ戻る</button>
        </div>
        <div class="return_back">
            <form action="/login" method="get">
                <button type="submit">ログイン</button>
            </form>
        </div>
</body>

</html>