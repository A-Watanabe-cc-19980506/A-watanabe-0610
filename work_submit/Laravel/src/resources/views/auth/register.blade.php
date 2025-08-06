<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>新規会員登録</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>

<body>
    <div id="container">
        <p class="title">会員登録</p>
        <form action="{{ route('register.confirm') }}" method="post">
            @csrf
            {{-- セイメイ --}}
            <div class="input_row column_item {{ $errors->has('last_name_kana') || $errors->has('first_name_kana') ? 'has-error' : '' }}">
                <div class="input_part">
                    <label class="input_label" for="last_name_kana">セイ</label>
                    <input class="register_input" type="text" name="last_name_kana" id="last_name_kana" required
                        maxlength="30" value="{{ old('last_name_kana') }}">
                    @error('last_name_kana')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="input_part">
                    <label class="input_label" for="first_name_kana">メイ</label>
                    <input class="register_input" type="text" name="first_name_kana" id="first_name_kana" required
                        maxlength="30" value="{{ old('first_name_kana') }}">
                    @error('first_name_kana')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            {{-- 姓名 --}}
            <div class="input_row column_item {{ $errors->has('last_name_kanji') || $errors->has('first_name_kanji') ? 'has-error' : '' }}">
                <div class="input_part">
                    <label class="input_label" for="last_name_kanji">姓</label>
                    <input class="register_input" type="text" name="last_name_kanji" id="last_name_kanji" required
                        maxlength="30" value="{{ old('last_name_kanji') }}">
                    @error('last_name_kanji')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="input_part">
                    <label class="input_label" for="first_name_kanji">名</label>
                    <input class="register_input" type="text" name="first_name_kanji" id="first_name_kanji" required
                        maxlength="30" value="{{ old('first_name_kanji') }}">
                    @error('first_name_kanji')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            {{-- メールアドレス --}}
            <div class="input_row {{ $errors->has('email') ? 'has-error' : '' }}">
                <label class="input_label" for="email">メールアドレス</label>
                <input class="register_input" type="email" name="email" id="email" required
                    value="{{ old('email') }}">
                @error('email')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>
            {{-- パスワード --}}
            <div class="input_row {{ $errors->has('password') ? 'has-error' : '' }}">
                <label class="input_label" for="password">パスワード</label>
                <input class="register_input" type="password" name="password" id="password" required minlength="7"
                    maxlength="50">
                @error('password')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>
            <input class="button red" type="submit" value="送信">
        </form>
    </div>
</body>

</html>
