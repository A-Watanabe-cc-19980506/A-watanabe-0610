
<!-- 会員登録 register-->
<html>
  <head>
    <title>会員登録</title>
  <link rel="stylesheet" href="{{ asset('css/register.css') }}">
  </head>
  <body>
    <div class="register_form">
      <p class="register_title">会員登録</p>
      <!--  エラーメッセージ表示  -->
    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
        <form method="post" action="{{ route('register.confirm') }}">
          @csrf
          <input type="hidden"
          name="register_form"value="register_value">
          <div class="separate_name">
            <div class="separate_name_small">
              <div class="name_95">
                <label class="register_label">セイ</label>
                <input class="register_input register_input_small" id="kana_lastname" type="text" name="kana_lastname" value="{{ old('kana_lastname') }}" maxlength="30" required>
              </div>
              <div class="name_5"></div>
            </div>
            <div class="separate_name_small">
              <div class="name_5"></div>
              <div class="name_95">
                <label class="register_label">メイ</label>
                <input class="register_input register_input_small" id="kana_name" type="text" name="kana_name" value="{{ old('kana_name') }}" maxlength="30" required>
              </div>
            </div>
          </div>
          <div class="separate_name">
            <div class="separate_name_small">
              <div class="name_95">
                <label class="register_label">姓</label>
                <input class="register_input register_input_small" id="lastname" type="text" name="lastname" value="{{ old('lastname') }}" maxlength="30" required>
              </div>
              <div class="name_5"></div>
            </div>
            <div class="separate_name_small">
              <div class="name_5"></div>
              <div class="name_95">
                <label class="register_label">名</label>
                <input class="register_input register_input_small" id="name" type="text" name="name" value="{{ old('name') }}" maxlength="30" required>
              </div>
            </div>
          </div>
          <label class="register_label">メールアドレス</label>
          <input class="register_input register_input_large" id="register_email" type="text" name="register_email" value="{{ old('register_email') }}" required>
          <label class="register_label">パスワード</label>
          <input class="register_input register_input_large" id="register_pas" type="password" name="register_pas" required>
          <input class="log_form_button" type="submit" value="送信">
        </form>
    </div>
  </body>
</html>


