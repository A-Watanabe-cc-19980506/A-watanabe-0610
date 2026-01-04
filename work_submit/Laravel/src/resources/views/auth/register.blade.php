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
                    <input name="last_name_kana" placeholder="セイ"
                        value="{{ old('last_name_kana', $data['last_name_kana'] ?? '') }}">
                    @error('last_name_kana')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="first_name_kana">メイ</label>
                    <input name="first_name_kana" placeholder="メイ"
                        value="{{ old('first_name_kana', $data['first_name_kana'] ?? '') }}">
                    @error('first_name_kana')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="name-pair">
                <div class="field">
                    <label for="last_name">姓</label>
                    <input name="last_name" placeholder="姓"
                        value="{{ old('last_name', $data['last_name'] ?? '') }}">
                    @error('last_name')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="first_name">名</label>
                    <input name="first_name" placeholder="名"
                        value="{{ old('first_name', $data['first_name'] ?? '') }}">
                    @error('first_name')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="field">
                <label for="email">メールアドレス</label>
                <input type="email" id="email" name="email"
                    value="{{ old('email', $data['email'] ?? '') }}">
                @error('email')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="field">
                <label for="password">パスワード</label>
                <input type="password" id="password" name="password">
                @error('password')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="submit-btn">送信</button>
        </form>
    </div>
</body>

</html>