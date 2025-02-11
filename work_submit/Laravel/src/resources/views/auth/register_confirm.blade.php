<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/css/style.css" rel="stylesheet">
    <title>Document</title>
</head>

<body>
    <div class="authentication">
        <div class="container">
            <h2 class="authentication_ttl">ユーザー登録</h2>
            <li><strong>姓：</strong>{{ $input['last_name_kanji'] }}</li>
            <li><strong>名：</strong>{{ $input['first_name_kanji'] }}</li>
            <li><strong>セイ：</strong>{{ $input['first_name_kana'] }}</li>
            <li><strong>メイ：</strong>{{ $input['last_name_kana'] }}</li>
            <li><strong>メールアドレス：</strong>{{ $input['email'] }}</li>
            </ul>

            <form method="POST" action="/register_complete">
                @csrf
                <input type="hidden" name="last_name_kanji" value="{{ $input['last_name_kanji'] }}">
                <input type="hidden" name="first_name_kanji" value="{{ $input['first_name_kanji'] }}">
                <input type="hidden" name="last_name_kana" value="{{ $input['last_name_kana'] }}">
                <input type="hidden" name="first_name_kana" value="{{ $input['first_name_kana'] }}">
                <input type="hidden" name="email" value="{{ $input['email'] }}">
                <input type="hidden" name="password" value="{{ $input['password'] }}">

                <div class="form-group">
                    <button type="submit">登録を完了する</button>
                </div>
            </form>
        </div>
    </div>

</body>

</html>