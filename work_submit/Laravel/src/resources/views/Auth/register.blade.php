<html>
<head>
  <meta charset="UTF-8">
  <title>会員登録</title>
  <link rel="stylesheet" href="{{ asset('css/register.css') }}">
</head>
<body>
 <div id="container">
  <p class="title">会員登録</p>
<form method="POST" action="{{ route('register.confirm') }}">
    @csrf
    <!-- <input type="hidden" name="_token" value=""> -->
    <div class="input_low">
        <div class="input_part">
            <div class="div_w_95">
                <label class="input_label" for="last_name_kana">セイ</label>
                <input class="text_input" type="text" name="last_name_kana" id="last_name_kana"  value="" required maxlength="30">
            </div>
            <div class="div_w_5"></div>
        </div>
            <div class="input_part">
                <div class="div_w_5"></div>
                <div class="div_w_95">
                    <label class="input_label" for="first_name_kana">メイ</label>
                    <input class="text_input" type="text" name="first_name_kana" id="first_name_kana" value="" required maxlength="30">
                </div>
            </div>
     </div>
     <div class="input_low">
        <div class="input_part">
            <div class="div_w_95">
                <label class="input_label" for="last_name_kanji">姓</label>
                <input class="text_input" type="text" name="last_name_kanji" id="last_name_kanji" value="" required maxlength="30">
            </div>
            <div class="div_w_5"></div>
        </div>
        <div class="input_part">
            <div class="div_w_5"></div>
            <div class="div_w_95">
                <label class="input_label" for="first_name_kanji">名</label>
                <input class="text_input" type="text" name="first_name_kanji" id="first_name_kanji" value="" required maxlength="30">
            </div>
        </div>
    </div>
    <label class="input_label" for="email">メールアドレス</label>
    <div></div>
    <input class="text_input_w100" id="email" type="email" vaule name="email" required>
    <div></div>
    <label class="input_label" for="password">パスワード</label>
    <div></div>
    <input class="text_input_w100" id="password" type="password" value name="password" required>
    <div></div>
    <input class="submit_btn" type="submit">
  </form>
  </div>
</body>
</html>