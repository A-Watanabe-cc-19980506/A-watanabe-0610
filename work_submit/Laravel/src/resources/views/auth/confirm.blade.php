<html>
  <head>
    <title>登録情報確認</title>
    <link href="{{ asset('css/user.css') }}" rel="stylesheet">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
        <p class="title">以下の内容で登録します。お間違いないですか？</p>
            <div class="input_row">
                <div class="input_part">
                    <div class="div_w_95">
                        <label class="input_label2" for="last_name_kana">セイ</label>
                        <div class="text_input2">{{ $data['last_name_kana'] ?? '' }}</div>
                    </div>
                    <div class="div_w_5"></div>
                </div>
                <div class="input_part">
                    <div class="div_w_5"></div>
                    <div class="div_w_95">
                        <label class="input_label2" for="first_name_kana">メイ</label>
                        <div class="text_input2">{{ $data['first_name_kana']?? '' }}</div>
                    </div>
                </div>
            </div>
            <div class="input_row">
                <div class="input_part">
                    <div class="div_w_95">
                        <label class="input_label2" for="last_name_kanji">姓</label>
                        <div class="text_input2">{{ $data['last_name_kanji']?? '' }}</div>
                    </div>
                    <div class="div_w_5"></div>
                </div>
                <div class="input_part">
                    <div class="div_w_5"></div>
                    <div class="div_w_95">
                        <label class="input_label2" for="first_name_kanji">名</label>
                        <br>
                        <div class="text_input2">{{ $data['first_name_kanji']?? '' }}</div>
                    </div>
                </div>
            </div>
            <label class="input_label2" for="email">メールアドレス</label>
            <br>
            <div class="text_input_w100">{{ $data['email']?? '' }}</div>
            <br>

            <form method="post" action="{{ route('complete') }}">
                @csrf
                <input class="submit_btn2" type="submit" value="登録">
            </form>
        <div class="back_btn">
            <a href="{{ route('register') }}">戻る</a>
        </div>  
    </div>
  </body>
</html>
