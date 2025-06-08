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
    <div class="input_low">
        <div class="input_part">
            <div class="div_w_95">
                <!--セイ-->
                <label class="input_label" for="last_name_kana">セイ</label>
                <input class="text_input" type="text" name="last_name_kana" id="last_name_kana"  value="{{ old('last_name_kana') }}" required maxlength="30">
                @error('last_name_kana')
            <span style="color:red;">{{ $message }}</span>
                @enderror
            </div>
            <div class="div_w_5"></div>
        </div>
        <div class="input_part">
            <div class="div_w_5"></div>
            <div class="div_w_95">
                <!--メイ-->
                <label class="input_label" for="first_name_kana">メイ</label>
                <input class="text_input" type="text" name="first_name_kana" id="first_name_kana" value="{{ old('first_name_kana') }}" required maxlength="30">
                @error('first_name_kana')
            <span style="color:red;">{{ $message }}</span>
                @enderror
            </div>
        </div>
     </div>
     <div class="input_low">
        <div class="input_part">
            <div class="div_w_95">
                <!--姓-->
                <label class="input_label" for="last_name_kanji">姓</label>
                <input class="text_input" type="text" name="last_name_kanji" id="last_name_kanji" value="{{ old('last_name_kanji') }}" required maxlength="30">
            </div>
            <div class="div_w_5"></div>
        </div>
        <div class="input_part">
            <div class="div_w_5"></div>
            <div class="div_w_95">
                <!--名-->
                <label class="input_label" for="first_name_kanji">名</label>
                <input class="text_input" type="text" name="first_name_kanji" id="first_name_kanji" value="{{ old('first_name_kanji') }}" required maxlength="30">
            </div>
        </div>
    </div>
    <!--メールアドレス-->
    <label class="input_label" for="email">メールアドレス</label>
    <div></div>
    <input class="text_input_w100" id="email" type="email" name="email" value="{{ old('email') }}" required maxlength="255">
    @error('email')
            <span style="color:red;">{{ $message }}</span>
                @enderror
    <div></div>
    <!--パスワード-->
    <label class="input_label" for="password">パスワード</label>
    <div></div>
    <input class="text_input_w100" id="password" type="password" name="password" value="" required maxlength="50">
    @error('password')
            <span style="color:red;">{{ $message }}</span>
                @enderror
    <div></div>
    <input class="submit_btn" type="submit">
  </form>
  </div>
</body>
</html>