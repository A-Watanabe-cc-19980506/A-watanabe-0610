<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/css/style.css" rel="stylesheet">
    <title>新規会員登録</title>
</head>

<body>
    <div class="authentication">
        <h2 class="authentication_ttl">会員登録</h2>
        <div class="container">
            <form method="POST" action="{{ route('register_confirm') }}">
                @csrf
                <div class="form-group name-group">
                    <div class="name-field">
                        <label for="last_name_kana">セイ</label>
                        <input type="text" name="last_name_kana" value="{{ session('form_data.last_name_kana', old('last_name_kana', '')) }}" maxlength="30" required>
                        @error('last_name_kana')
                        <p class="error_fullname">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="name-field">
                        <label for="first_name_kana">メイ</label>
                        <input type="text" id="first_name_kana" name="first_name_kana" value="{{ session('form_data.first_name_kana', old('last_name_kana', '')) }}" maxlength="30" required>
                        @error('first_name_kana')
                        <p class="error_fullname">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div class="form-group name-group">
                    <div class="name-field">
                        <label for="last_name_kanji">姓</label>
                        <input type="text" id="last_name_kanji" name="last_name_kanji" value="{{ session('form_data.last_name_kanji', old('last_name_kanji', '')) }}" maxlength="30" required>
                        @error('last_name_kanji')
                    <p class="error_fullname">{{ $message }}</p>
                    @enderror
                    </div>
                    <div class="name-field">
                        <label for="first_name_kanji">名</label>
                        <input type="text" id="first_name" name="first_name_kanji" value="{{ session('form_data.first_name_kanji', old('first_name_kanji', '')) }}" maxlength="30" required>
                        @error('first_name_kanji')
                    <p class="error_fullname">{{ $message }}</p>
                    @enderror
                    </div>
                </div>
                <div class="form-group">
                    <label for="email">メールアドレス</label>
                    <input type="email" id="email" name="email" value="{{ session('form_data.email', old('email', '')) }}" required>
                </div>
                @error('email')
                <p class="error">{{ $message }}</p>
                @enderror
                <div class="form-group">
                    <label for="password">パスワード</label>
                    <input type="password" id="password" name="password" maxlength="30" minlength="7" required>
                </div>
                @error('password')
                <p class="error">{{ $message }}</p>
                @enderror
                <div class="form-group">
                    <button type="submit">送信</button>
                </div>
            </form>
        </div>
    </div>

</body>

</html>