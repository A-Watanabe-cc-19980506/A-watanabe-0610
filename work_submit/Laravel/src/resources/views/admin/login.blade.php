<html>
  <head>
    <title>ログイン</title>
    <link rel="stylesheet" href="{{asset('css/login.css')}}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
      <p class="title">ログイン</p>
      <form method="POST" action="{{ route('auth.login.post') }}">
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
          >
          @error('email')
              <div class="error_message">{{ $message }}</div>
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
          >
          @error('password')
              <div class="error_message">{{ $message }}</div>
          @enderror
        </div>

        <input class="submit_btn" type="submit" value="ログイン">
      </form>
        <a class="regist_link" href="{{ route('auth.register') }}">会員登録がまだの方はコチラ</a>
    </div>
  </body>
</html> 