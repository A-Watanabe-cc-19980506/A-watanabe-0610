<!DOCTYPE html>
<html>
  <head>
    <title>登録情報確認</title>
    <link rel="stylesheet" href="{{ asset('css/register-confirm.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
      <p class="title">以下の内容で登録します。お間違いないですか？</p>
      <div class="input_row">
        <div class="input_part">
          <label class="input_label">セイ</label>
          <input class="text_input" value="{{ $validatedData['last_name_kana'] }}" type="text" readonly>
        </div>
        <div class="input_part">
          <label class="input_label">メイ</label>
          <input class="text_input" value="{{ $validatedData['first_name_kana'] }}" type="text" readonly>
        </div>
      </div>
      <div class="input_row">
        <div class="input_part">
          <label class="input_label">姓</label>
          <input class="text_input" value="{{ $validatedData['last_name_kanji'] }}" type="text" readonly>
        </div>
        <div class="input_part">
          <label class="input_label">名</label>
          <input class="text_input" value="{{ $validatedData['first_name_kanji'] }}" type="text" readonly>
        </div>
      </div>

      <label class="input_label">メールアドレス</label>
      <input class="text_input_w100" value="{{ $validatedData['email'] }}" type="email" readonly>

      <form method="post" action="{{ route('register.complete') }}" style="margin-top: 20px;">
        @csrf
        <input class="submit_btn" type="submit" value="登録">
      </form>

      <form method="post" action="{{ route('register.back') }}" style="margin-top: 10px;">
        @csrf
        <button type="submit" class="back_btn">戻る</button>
      </form>
    </div>
  </body>
</html>