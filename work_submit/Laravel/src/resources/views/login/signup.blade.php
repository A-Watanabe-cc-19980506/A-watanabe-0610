<html>

<head>
  <title>会員登録</title>
  <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>

<body>
  <div id="container-wider">
    <div class="title">会員登録</div>
    <form action="{{ route('login.signup.confirm') }}" method="POST">
      @csrf
      <div class="inputs">
        <div class="input-container-yoko">
          <div class="input-container">
            <div class="label">セイ</div>
            <input class="box" name="seikana" value="{{ $old['seikana'] ?? old('seikana') }}"></input>
            <div class="error"> @error('seikana'){{ $message }}@enderror</div>
          </div>
          <div class="input-container">
            <div class="label">メイ</div>
            <input class="box" name="meikana" value="{{ $old['meikana'] ?? old('meikana') }}"></input>
            <div class="error"> @error('meikana'){{ $message }}@enderror</div>
          </div>
        </div>
        <div class="input-container-yoko">
          <div class="input-container">
            <div class="label">姓</div>
            <input class="box" name="sei" value="{{ $old['sei'] ?? old('sei') }}"></input>
            <div class="error"> @error('sei'){{ $message }}@enderror</div>
          </div>
          <div class="input-container">
            <div class="label">名</div>
            <input class="box" name="mei" value="{{ $old['mei'] ?? old('mei') }}"></input>
            <div class="error"> @error('mei'){{ $message }}@enderror</div>
          </div>
        </div>
        <div class="input-container">
          <div class="label">メールアドレス</div>
          <input class="box" name="mail" value="{{ $old['mail'] ?? old('mail') }}"></input>
            <div class="error"> @error('mail'){{ $message }}@enderror</div>
        </div>
        <div class="input-container">
          <div class="label">パスワード</div>
          <input class="box" name="password" type="password"></input>
            <div class="error"> @error('password'){{ $message }}@enderror</div>
        </div>
      </div>
      <button class="btns btn-submit" type="submit">送信</button>
    </form>
  </div>
</body>

</html>