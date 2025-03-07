<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/css/style.css" rel="stylesheet">
    <title>登録情報確認</title>
</head>

<body>
    <div class="authentication">
        <div class="container">
            <h2 class="authentication_ttl">以下の内容で登録します。お間違いないですか？</h2>
            <form method="POST" action="{{ route('register_complete') }}">
                @csrf
                <input type="hidden" name="password" value="{{ $input['password'] }}">
                <div class="form-group name-group">
                    <div class="name-field">
                        <label for="last_name_kana">セイ</label>
                        <input type="text" id="last_name_kana" name="last_name_kana" value="{{ $input['last_name_kana'] }}" required readonly>
                    </div>

                    <div class="name-field">
                        <label for="first_name_kana">メイ</label>
                        <input type="text" id="first_name_kana" name="first_name_kana" value="{{ $input['first_name_kana'] }}" required readonly>
                    </div>
                </div>

                <div class="form-group name-group">
                    <div class="name-field">
                        <label for="last_name">姓</label>
                        <input type="text" id="last_name" name="last_name_kanji" value="{{ $input['last_name_kanji'] }}" required readonly>
                    </div>

                    <div class="name-field">
                        <label for="first_name">名</label>
                        <input type="text" id="first_name" name="first_name_kanji" value="{{ $input['first_name_kanji'] }}" required readonly>
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">メールアドレス</label>
                    <input type="email" id="email" name="email" value="{{ $input['email'] }}" required readonly>
                </div>

                <div class="form-group">
                    <button type="submit">登録</button>
                </div>
            </form>
            <div class="return_back">
                <a href="/register" class="return_back">戻る</a>
            </div>
        </div>
    </div>

</body>

</html>