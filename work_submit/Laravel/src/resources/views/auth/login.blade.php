<!DOCTYPE html>
<html>
  <head>
    <title>ログイン</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
      <p class="title">ログイン</p>
      <form method="post" action="{{ route('login') }}">
        @csrf
        <div style="margin-bottom:20px;">
          <label class="input_label" for="email">メールアドレス</label>
          <input class="text_input" id="email" type="email" name="email" value="{{ old('email') }}" required>
          @error('email')
            <p class="field_error">{{ $message }}</p>
          @enderror
        </div>
        <div style="margin-bottom:20px;">
          <label class="input_label" for="password">パスワード</label>
          <input class="text_input" id="password" type="password" name="password"required>
          @error('password')
            <p class="field_error">{{ $message }}</p>
          @enderror
        </div>
        <input class="submit_btn" type="submit" value="ログイン">
      </form>
      <a class="regist_link" href="{{ route('register.show') }}">会員登録がまだの方はコチラ</a>
    </div>
  </body>
</html>
