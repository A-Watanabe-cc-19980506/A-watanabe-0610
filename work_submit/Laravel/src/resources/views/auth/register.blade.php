<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>会員登録</title>
    <link rel="stylesheet" href="{{ asset('css/register.css') }}?v={{ time() }}">
</head>
<body>

<div class="register-container">

    <div class="title">会員登録</div>

    <form method="POST" action="/register/confirm">
        @csrf

        <!-- セイ・メイ -->
        <div class="input-row">
            <div class="input-half">
                <label>セイ</label>
                <input type="text" name="sei_kana"
                    value="{{ old('sei_kana', $data['sei_kana'] ?? '') }}"
                    required maxlength="30"
                    autocomplete="off"
                    class="@error('sei_kana') error @enderror">
                @error('sei_kana')
                    <div class="error_msg">{{ $message }}</div>
                @enderror
            </div>

            <div class="input-half">
                <label>メイ</label>
                <input type="text" name="mei_kana"
                    value="{{ old('mei_kana', $data['mei_kana'] ?? '') }}"
                    required maxlength="30"
                    autocomplete="off"
                    class="@error('mei_kana') error @enderror">
                @error('mei_kana')
                    <div class="error_msg">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- 姓・名 -->
        <div class="input-row">
            <div class="input-half">
                <label>姓</label>
                <input type="text" name="sei"
                    value="{{ old('sei', $data['sei'] ?? '') }}"
                    required maxlength="30"
                    autocomplete="off"
                    class="@error('sei') error @enderror">
                @error('sei')
                    <div class="error_msg">{{ $message }}</div>
                @enderror
            </div>

            <div class="input-half">
                <label>名</label>
                <input type="text" name="mei"
                    value="{{ old('mei', $data['mei'] ?? '') }}"
                    required maxlength="30"
                    autocomplete="off"
                    class="@error('mei') error @enderror">
                @error('mei')
                    <div class="error_msg">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- メール -->
        <div class="input-full">
            <label>メールアドレス</label>
            <input type="email" name="email"
                value="{{ old('email', $data['email'] ?? '') }}"
                required
                autocomplete="off"
                class="@error('email') error @enderror">
            @error('email')
                <div class="error_msg">{{ $message }}</div>
            @enderror
        </div>

        <!-- パスワード -->
        <div class="input-full">
            <label>パスワード</label>
            <input type="password" name="password"
                required minlength="7"
                autocomplete="new-password"
                class="@error('password') error @enderror">
            @error('password')
                <div class="error_msg">{{ $message }}</div>
            @enderror
        </div>

        <!-- 送信 -->
        <button type="submit">送信</button>

    </form>

</div>

</body>
</html>