<html>
  <head>
    <title>登録情報確認</title>
    <link rel="stylesheet" href="{{asset('css/registration.css')}}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
      <p class="title">以下の内容で登録します。お間違いないですか？</p>
        <div class="input_row">
            <div class="input_part">
                <div class="div_w_95">   
                    <label class="input_label">セイ</label>
                    <input class="text_input" value="{{ $data['last_name_kana'] }}" readonly>
                </div>
                <div class="div_w_5"></div>
            </div>
            <div class="input_part">
                <div class="div_w_5"></div>
                <div class="div_w_95">
                    <label class="input_label">メイ</label>
                    <input class="text_input" value="{{ $data['first_name_kana'] }}" readonly>
                </div>
            </div>
        </div>
        <div class="input_row">
            <div class="input_part">
                <div class="div_w_95">
                    <label class="input_label">姓</label>
                    <input class="text_input" value="{{ $data['last_name_kanji'] }}" readonly>
                </div>
                <div class="div_w_5"></div>
            </div>
            <div class="input_part">
                <div class="div_w_5"></div>
                <div class="div_w_95">
                    <label class="input_label">名</label>
                    <input class="text_input" value="{{ $data['first_name_kanji'] }}" readonly>
                </div>
            </div>
        </div>
        <label class="input_label">メールアドレス</label>
        <br>
        <input class="text_input_w100" value="{{ $data['email'] }}" readonly>
        <form method="POST" action="{{ route('auth.register.complete') }}">
        @csrf
        <input type="hidden" name="last_name_kana" value="{{ $data['last_name_kana'] }}">
        <input type="hidden" name="first_name_kana" value="{{ $data['first_name_kana'] }}">
        <input type="hidden" name="last_name_kanji" value="{{ $data['last_name_kanji'] }}">
        <input type="hidden" name="first_name_kanji" value="{{ $data['first_name_kanji'] }}">
        <input type="hidden" name="email" value="{{ $data['email'] }}">
        <input type="hidden" name="password" value="{{ $data['password'] }}">

        <input class="submit_btn" type="submit" value="登録">

        </form>
        <!-- 戻るボタン -->
        <form method="POST" action="{{ route('auth.register') }}">
        @csrf

        <input type="hidden" name="last_name_kana" value="{{ $data['last_name_kana'] }}">
        <input type="hidden" name="first_name_kana" value="{{ $data['first_name_kana'] }}">
        <input type="hidden" name="last_name_kanji" value="{{ $data['last_name_kanji'] }}">
        <input type="hidden" name="first_name_kanji" value="{{ $data['first_name_kanji'] }}">
        <input type="hidden" name="email" value="{{ $data['email'] }}">
        <input type="hidden" name="password" value="{{ $data['password'] }}">

        <button class="back_btn" type="submit">戻る</button>
    </form>
  </body>
</html>