<html>
  <head>
    <title>ログイン</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
      <p class="title">ログイン</p>
      <form method="POST" action="{{ route('login.submit') }}" autocomplete="off"> @csrf
        @error('login_error')
        <li class="error_msg">{{ $message }}</li>
        @enderror
          <label class="input_label" for="email">メールアドレス</label>
          <br>
          <input class="text_input" style="margin-bottom:20px;" id="email" type="email" name="email" required>
           @error('email')
           <li class="error_msg">{{ $message }}</li>
           @enderror
             <br>
          <label class="input_label" for="password">パスワード</label>
             <br>
          <input class="text_input" id="password" type="password" name="password" required>
          @error('password')
          <li class="error_msg">{{ $message }}</li>
          @enderror
             <br>
          <input class="submit_btn" type="submit" value="ログイン">
        </form>
        <a class="regist_link" href="{{ route('registration')}}"> @csrf 会員登録がまだの方はコチラ</a>
        </div>
    </body>
</html>
