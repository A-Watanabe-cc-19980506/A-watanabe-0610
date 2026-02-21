<html>

<head>
  <title>登録情報確認</title>
  <link rel="stylesheet" href="{{ asset('/css/registration.css') }}">
  <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
  <div id="container">
    <p class="title">以下の内容で登録します。お間違いないですか？</p>

    <form method="post" action="{{ route('complete') }}">
      @csrf

      <!-- セイ / メイ -->
      <div class="input_row">
        <div class="input_part">
          <div class="div_w_95">
            <label class="input_label">セイ</label>
            <input class="text_input" value="{{ $validated['last_name_kana'] }}" readonly>
            <input type="hidden" name="last_name_kana" value="{{ $validated['last_name_kana'] }}">
          </div>
          <div class="div_w_5"></div>
        </div>

        <div class="input_part">
          <div class="div_w_5"></div>
          <div class="div_w_95">
            <label class="input_label">メイ</label>
            <input class="text_input" value="{{ $validated['first_name_kana'] }}" readonly>
            <input type="hidden" name="first_name_kana" value="{{ $validated['first_name_kana'] }}">
          </div>
        </div>
      </div>

      <!-- 姓 / 名 -->
      <div class="input_row">
        <div class="input_part">
          <div class="div_w_95">
            <label class="input_label">姓</label>
            <input class="text_input" value="{{ $validated['last_name_kanji'] }}" readonly>
            <input type="hidden" name="last_name_kanji" value="{{ $validated['last_name_kanji'] }}">
          </div>
          <div class="div_w_5"></div>
        </div>

        <div class="input_part">
          <div class="div_w_5"></div>
          <div class="div_w_95">
            <label class="input_label">名</label>
            <input class="text_input" value="{{ $validated['first_name_kanji'] }}" readonly>
            <input type="hidden" name="first_name_kanji" value="{{ $validated['first_name_kanji'] }}">
          </div>
        </div>
      </div>

      <!-- メール -->
      <label class="input_label">メールアドレス</label>
      <br>
      <input class="text_input_w100" value="{{ $validated['email'] }}" readonly>
      <input type="hidden" name="email" value="{{ $validated['email'] }}">

      <!-- パスワード -->
      <input type="hidden" name="password" value="{{ $validated['password'] }}">

      <br><br>
      <input class="submit_btn" type="submit" value="登録">
    </form>

    <div class="back_btn">
      <a href="{{ route('register') }}">戻る</a>
    </div>

  </div>
</body>

</html>