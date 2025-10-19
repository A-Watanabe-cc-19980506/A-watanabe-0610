<html>
  <head>
    <title>ログイン</title>
    <link rel="stylesheet" href="{{ asset('login.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
      <p class="title">ログイン</p>
         @csrf
         @error('email_false')
          <p class="error_msg">{{ $message }}</p>
         @enderror
      <form method="post" action="{{ route('login') }}">
        
        <label class="input_label" for="email">メールアドレス</label>
        <br>
        <input class="text_input" id="email" type="email" name="email" value="{{ old('email') }}" required>
        @csrf
         @error('email')
          <p class="error_msg">{{ $message }}</p>
        @enderror
        <label class="input_label" for="password">パスワード</label>
        <br>
        <input class="text_input" id="password" type="password" name="password" required>
        @error('password')
          <p class="error_msg">{{ $message }}</p>
        @enderror
        <br>    

        <input class="submit_btn" type="submit" value="ログイン">
      </form>

      <a class="regist_link" href="{{ route('register.new') }}">
        会員登録がまだの方はコチラ
      </a>
    </div>
  </body>
</html>