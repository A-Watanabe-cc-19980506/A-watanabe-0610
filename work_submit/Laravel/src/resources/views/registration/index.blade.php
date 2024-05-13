<html lang="ja">
<head>
  <title>新規会員登録</title>
  <link rel="stylesheet" href="{{ asset('/css/registration/index.css') }}">
  <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>
<body>
  <div id="container">
    <p class="title">会員登録</p>
    <form action="{{ route('user.registration.confirm') }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="input-row">
        <div class="name-input-container">
          <label class="text-label" for="last_name_kana">セイ</label><br>
          <input class="text-area" type="text" value="{{ old('last_name_kana') }}" id="last_name_kana" name="last_name_kana" required>
          @error('last_name_kana')
            <li class="error">{{ $message }}</li>
          @enderror
        </div>
        <div class="name-input-container">
          <label class="text-label" for="first_name_kana">メイ</label><br>
          <input class="text-area" type="text" value="{{ old('first_name_kana') }}" id="first_name_kana" name="first_name_kana" required>
          @error('first_name_kana')
            <li class="error">{{ $message }}</li>
          @enderror   
        </div>   
      </div>
      <div class="input-row">
        <div class="name-input-container">
          <label class="text-label" for="last_name_kanji">姓</label><br>
          <input class="text-area" type="text" value="{{ old('last_name_kanji') }}" id="last_name_kanji" name="last_name_kanji" required>
          @error('last_name_kanji')
            <li class="error">{{ $message }}</li>
          @enderror
        </div>
        <div class="name-input-container">
          <label class="text-label" for="first_name_kanji">名</label><br>
          <input class="text-area" type="text" value="{{ old('first_name_kanji') }}" id="first_name_kanji" name="first_name_kanji" required>
          @error('first_name_kanji')
            <li class="error">{{ $message }}</li>
          @enderror  
        </div>   
      </div>
      <label class="text-label" for="email">メールアドレス</label><br>
      <input class="full-width-input" type="email" value="{{ old('email') }}" name="email" required>
      @error('email')
        <li class="error">{{ $message }}</li>
      @enderror
      <br>
      <label class="text-label" for="password">パスワード</label><br>
      <input class="full-width-input" type="password" value="{{ old('password') }}" name="password" required>
      @error('password')
        <li class="error">{{ $message }}</li>
      @enderror  
      <br>
      <input class="submit-button" type="submit">
    </form>
  </div>
</body>
</html>