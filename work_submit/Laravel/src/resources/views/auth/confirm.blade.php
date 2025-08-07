<html>
  <head>
    <title>登録情報確認</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
        <p class="title">以下の内容で登録します。お間違いないですか？</p>
            <div class="input_row">
                <div class="input_part">
                    <div class="div_w_95">
                        <label class="input_label2" for="last_name_kana">セイ</label>
                        <input class="text_input2" value="{{ $data['last_name_kana'] ?? '' }}" type="text" id="last_name_kana" readonly>
                    </div>
                    <div class="div_w_5"></div>
                </div>
                <div class="input_part">
                    <div class="div_w_5"></div>
                    <div class="div_w_95">
                        <label class="input_label2" for="first_name_kana">メイ</label>
                        <input class="text_input2" value="{{ $data['first_name_kana'] ?? '' }}" type="text" id="first_name_kana" readonly>
                    </div>
                </div>
            </div>
            <div class="input_row">
                <div class="input_part">
                    <div class="div_w_95">
                        <label class="input_label2" for="last_name_kanji">姓</label>
                        <input class="text_input2" value="{{ $data['last_name_kanji'] ?? '' }}" type="text" id="last_name_kanji" readonly>
                    </div>
                    <div class="div_w_5"></div>
                </div>
                <div class="input_part">
                    <div class="div_w_5"></div>
                    <div class="div_w_95">
                        <label class="input_label2" for="first_name_kanji">名</label>
                        <br>
                        <input class="text_input2" value="{{ $data['first_name_kanji'] ?? '' }}" type="text" id="first_name_kanji" readonly>
                    </div>
                </div>
            </div>
            <label class="input_label2" for="email">メールアドレス</label>
            <br>
            <input class="text_input_w100" value="{{ $data['email'] ?? '' }}" id="email" type="email" readonly>
            <label class="input_label2" for="password">パスワード</label>
            <br>
            <input class="text_input_w100" value="********" type="password" readonly>
            <br>

            <form method="post" action="{{ route('complete') }}">
                @csrf
                <input type="hidden" name="password" value="{{ $data['password'] ?? '' }}">
                <input class="submit_btn2" type="submit" value="登録">
            </form>
        <div class="back_btn">
            <a href="{{ route('register') }}">戻る</a>
        </div>  
    </div>
  </body>
</html>
