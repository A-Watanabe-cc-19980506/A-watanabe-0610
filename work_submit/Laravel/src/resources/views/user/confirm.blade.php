<html>
  <head>
    <title>登録情報確認</title>
    <link rel="stylesheet" href="{{ asset('css/registration.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
        <p class="title">以下の内容で登録します。お間違いないですか？</p>

        <!-- セイ・メイ -->
        <div class="input_row">
            <div class="input_part">
            <div class="div_w_95">
                <label class="input_label" for="last_name_kana">セイ</label>
                <input class="text_input" value="{{ $request->last_name_kana }}" type="text" id="last_name_kana" readonly>
            </div>
            <div class="div_w_5"></div>
            </div>
            <div class="input_part">
            <div class="div_w_5"></div>
            <div class="div_w_95">
                <label class="input_label" for="first_name_kana">メイ</label>
                <input class="text_input" value="{{ $request->first_name_kana }}" type="text" id="first_name_kana" readonly>
            </div>
            </div>
        </div>

        <!-- 姓・名 -->
        <div class="input_row">
            <div class="input_part">
            <div class="div_w_95">
                <label class="input_label" for="last_name_kanji">姓</label>
                <input class="text_input" value="{{ $request->last_name_kanji }}" type="text" id="last_name_kanji" readonly>
            </div>
            <div class="div_w_5"></div>
            </div>
            <div class="input_part">
            <div class="div_w_5"></div>
            <div class="div_w_95">
                <label class="input_label" for="first_name_kanji">名</label>
                <input class="text_input" value="{{ $request->first_name_kanji }}" type="text" id="first_name_kanji" readonly>
            </div>
            </div>
        </div>

        <!-- メールアドレス -->
        <label class="input_label" for="email">メールアドレス</label>
        <input class="text_input_w100" value="{{ $request->email }}" id="email" type="email" readonly>

        <!-- 登録ボタン -->
        <form method="POST" action="{{ route('register.complete') }}">
            @csrf
            <input type="hidden" name="last_name_kana" value="{{ $request->last_name_kana }}">
            <input type="hidden" name="first_name_kana" value="{{ $request->first_name_kana }}">
            <input type="hidden" name="last_name_kanji" value="{{ $request->last_name_kanji }}">
            <input type="hidden" name="first_name_kanji" value="{{ $request->first_name_kanji }}">
            <input type="hidden" name="email" value="{{ $request->email }}">
            <input type="hidden" name="password" value="{{ $request->password }}">
            <input class="submit_btn" type="submit" value="登録">
        </form>

        <!-- 戻るボタン -->
        <form method="POST" action="{{ route('register.back') }}" class="back_btn">
            @csrf
            <input type="hidden" name="last_name_kana" value="{{ $request->last_name_kana }}">
            <input type="hidden" name="first_name_kana" value="{{ $request->first_name_kana }}">
            <input type="hidden" name="last_name_kanji" value="{{ $request->last_name_kanji }}">
            <input type="hidden" name="first_name_kanji" value="{{ $request->first_name_kanji }}">
            <input type="hidden" name="email" value="{{ $request->email }}">
            {{-- パスワードは戻さない --}}
            
            <button type="submit">戻る</button>
        </form>  
    </div>
  </body>
</html>