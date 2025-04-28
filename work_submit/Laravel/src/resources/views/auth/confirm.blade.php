<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="{{ asset('css/register.css') }}">
        <title>登録情報確認</title>
    </head>
    <body>
        <div class="contents">
            <p class="form_title"><b>以下の内容で登録します。お間違いないですか？</b></p>

            <form method="POST" action="{{ route('register.submit') }}">
                @csrf
                <div class="input_row">
                    <div class="input_item">
                        <div class="div_w_95">
                            <label class="form_label" for="last_name_kana"><b>セイ</b></label>
                            <input class="form_input" type="text" name="last_name_kana" value="{{ $data['last_name_kana'] }}" readonly>
                        </div>
                    </div>
                    <div class="div_w_5"></div>
                    <div class="input_item">
                        <div class="div_w_95">
                            <label class="form_label"><b>メイ</b></label>
                            <input class="form_input" type="text" name="first_name_kana" value="{{ $data['first_name_kana'] }}" readonly>
                        </div>
                    </div>
                </div>
                
                <div class="input_row">
                    <div class="input_item">
                        <div class="div_w_95">
                            <label class="form_label"><b>姓</b></label>
                            <input class="form_input" type="text" name="last_name_kanji" value="{{ $data['last_name_kanji'] }}" readonly>
                        </div>
                    </div>
                    <div class="div_w_5"></div>
                    <div class="input_item">
                        <div class="div_w_95">
                            <label class="form_label"><b>名</b></label>
                            <input class="form_input" type="text" name="first_name_kanji" value="{{ $data['first_name_kanji'] }}" readonly>
                        </div>
                    </div>
                </div>

                <!-- アドレス入力 -->
                <label class="form_label" for="email"><b>メールアドレス</b></label>
                <input class="form_input_text" type="text" name="email" value="{{ $data['email'] }}" readonly>

                <!-- パスワード -->
                <input type="hidden" name="password" value="{{ $data['password'] }}">
                <input type="hidden" name="role" value="user">
                @foreach ($data as $key => $value)
                    @if (!in_array($key, ['last_name_kana', 'first_name_kana', 'last_name_kanji', 'first_name_kanji', 'email', 'password', 'role']))
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endif
                @endforeach

                <!-- 登録ボタン -->
                <input class="btn" type="submit" value="登録">
            </form>

            <!-- 戻るボタン -->
            <form method="POST" action="{{ route('register.back') }}">
                @csrf
                @foreach ($data as $key => $value)
                    @if ($key !== 'password')
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endif
                @endforeach
                <input type="hidden" name="role" value="user">
                <button type="submit" class="btn-back">戻る</button>
            </form>
        </div>
    </body>
</html>
