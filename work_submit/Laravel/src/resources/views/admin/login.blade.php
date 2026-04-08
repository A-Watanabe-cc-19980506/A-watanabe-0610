<html>
  <head>
    <title>ログイン</title>
    <link rel="stylesheet" href="{{asset('css/login.css')}}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
      <p class="title">ログイン</p>
      <form method="POST" action="{{ route('login.post') }}">
        @csrf

        <div>  
          <label class="input_label" for="email">メールアドレス</label><br>
          <input 
            class="text_input @error('email') is-invalid @enderror"
            id="email"
            type="email"
            name="email"
            value="{{ old('email') }}"
            required
            maxlength="255"
          >
          @error('email')
              <div class="error_msg">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="input_label" for="password">パスワード</label><br>
          <input 
            class="text_input @error('password') is-invalid @enderror"
            id="password"
            type="password"
            name="password"
            required
            minlength="7"
            maxlength="50"
          >
          @error('password')
              <div class="error_msg">{{ $message }}</div>
          @enderror
        </div>

        <input class="submit_btn" type="submit" value="ログイン">
      </form>
        <a class="regist_link" href="{{ route('register') }}">会員登録がまだの方はコチラ</a>
    </div>
  </body>
</html> 