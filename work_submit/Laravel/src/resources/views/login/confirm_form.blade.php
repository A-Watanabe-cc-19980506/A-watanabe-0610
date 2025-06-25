<html>
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>登録情報確認</title>
    <link rel="stylesheet" href="{{asset('/css/register_form.css')}}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
      <p class="title">以下の内容で登録します。お間違いないですか？</p>
        <form method="post" action="{{ route('completed') }}">
          @csrf
          <!-- <input type="hidden" name="_token" value="M2kjtyGzpptXrLz54nmkJN1jiqAEeKrrb7vaEKoH"> -->
          <div class="input_row">
            <div class="input_part">
              <label class="input_label" for="last_name_kana">セイ<label>
                <input class="text_area" value="{{$users['last_name_kana']}}" type="text" name="last_name_kana" id="last_name_kana" readonly required maxlength="30">
            </div>
            <div class="input_part">
              <label class="input_label" for="first_name_kana">メイ<label>
                <input class="text_area" value="{{$users['first_name_kana']}}" type="text" name="first_name_kana" id="first_name_kana" readonly>
            </div>
          </div>
          <div class="input_row">
            <div class="input_part">
              <label class="input_label" for="last_name_kanji">姓<label>
                <input class="text_area" value="{{$users['last_name_kanji']}}" type="text" name="last_name_kanji" id="last_name_kanji" readonly>
            </div>
            <div class="input_part">
              <label class="input_label" for="first_name_kanji">名<label>
                <input class="text_area" value="{{$users['first_name_kanji']}}" type="text" name="first_name_kanji" id="first_name_kanji" readonly>
            </div>
          </div>
          <label class="input_label" for="email">メールアドレス</label>
          <br>
          <input class="text_input" value="{{$users['email']}}" style="margin-bottom:20px;" id="email" type="email" name="email" readonly>
          <br>
          <input class="submit_btn" type="submit" name='submit' value="登録">
          <input class="back_btn" type="button" name='back' onclick="history.back()" value="戻る">
        </form>
    </div>
</body>
</html>