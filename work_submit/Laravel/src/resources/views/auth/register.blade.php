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
            <form method="POST" action="{{ route('register_confirm') }}">
                @csrf

                <div class="form-group name-group">
                    <div class="name-field">
                        <label for="last_name_kana">セイ</label>
                        <input type="text" id="last_name_kana" name="last_name_kana" value="{{ session('register_input.last_name_kana', '') }}" required>
                    </div>
                    <div class="name-field">
                        <label for="first_name_kana">メイ</label>
                        <input type="text" id="first_name_kana" name="first_name_kana" value="{{ session('register_input.first_name_kana', '') }}" required>
                    </div>
                </div>
                @error('last_name_kana')
                    <p class="error">{{ $message }}</p>
                    @enderror
                    @error('first_name_kana')
                    <p class="error">{{ $message }}</p>
                    @enderror
                <div class="form-group name-group">
                    <div class="name-field">
                        <label for="last_name_kanji">姓</label>
                        <input type="text" id="last_name_kanji" name="last_name_kanji" value="{{ session('register_input.last_name_kanji', '') }}" required>
                    </div>
                    <div class="name-field">
                        <label for="first_name_kanji">名</label>
                        <input type="text" id="first_name" name="first_name_kanji" value="{{ session('register_input.first_name_kanji', '') }}" required>
                    </div>
                </div>
                @error('last_name_kanji')
                    <p class="error">{{ $message }}</p>
                    @enderror
                    @error('first_name_kanji')
                    <p class="error">{{ $message }}</p>
                    @enderror

                <div class="form-group">
                    <label for="email">メールアドレス</label>
                    <input type="email" id="email" name="email" value="{{ session('register_input.email', '') }}" required>
                </div>
                @error('email')
                    <p class="error">{{ $message }}</p>
                    @enderror
                <div class="form-group">
                    <label for="password">パスワード</label>
                    <input type="password" id="password" name="password" required>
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