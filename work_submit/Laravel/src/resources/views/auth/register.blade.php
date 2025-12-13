<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>会員登録</title>
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
</head>

<body>
    <div class="register-container">
        <h1 class="title">会員登録</h1>
        <form method="POST" action="{{ route('register.confirm') }}">
            @csrf

            <div class="name-pair">
                <div class="field">
                    <label for="last_name_kana">セイ</label>
                    <input name="last_name_kana" placeholder="セイ" value="{{ old('last_name_kana') }}">
                </div>
                <div class="field">
                    <label for="first_name_kana">メイ</label>
                    <input name="first_name_kana" placeholder="メイ" value="{{ old('first_name_kana') }}">
                </div>
            </div>

            <div class="name-pair">
                <div class="field">
                    <label for="last_name">姓</label>
                    <input name="last_name" placeholder="姓" value="{{ old('last_name') }}">
                </div>
                <div class="field">
                    <label for="first_name">名</label>
                    <input name="first_name" placeholder="名" value="{{ old('first_name') }}">
                </div>
            </div>
            <div class="field">
                <label for="email">メールアドレス</label>
                <input type="email" id="email" name="email" required value="{{ old('email') }}">
            </div>
            <div class="field">
                <label for="password">パスワード</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="submit-btn">送信</button>
        </form>
    </div>
</body>

</html>