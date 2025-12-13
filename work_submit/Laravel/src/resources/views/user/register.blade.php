<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <title>会員登録</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="{{ asset('css/register.css') }}?v={{ time() }}">
</head>

<body>
  <div class="register-container">
    <h2 class="title">会員登録</h2>

    <form method="POST" action="{{ route('user.register.confirm') }}">
      @csrf
      <div class="name-pair">
        <div class="field">
          <label for="last_name_kana">セイ</label>
          <input type="text" name="last_name_kana" id="last_name_kana" value="{{ old('last_name_kana') }}">
          @error('last_name_kana')
          <div class="text-danger">{{ $message }}</div>
          @enderror
        </div>
        <div class="field">
          <label for="first_name_kana">メイ</label>
          <input type="text" name="first_name_kana" id="first_name_kana" value="{{ old('first_name_kana') }}">
          @error('first_name_kana')
          <div class="text-danger">{{ $message }}</div>
          @enderror
        </div>
      </div>
      <div class="name-pair">
        <div class="field">
          <label for="last_name">姓</label>
          <input type="text" name="last_name" id="last_name" value="{{ old('last_name') }}">
          @error('last_name')
          <div class="text-danger">{{ $message }}</div>
          @enderror
        </div>
        <div class="field">
          <label for="first_name">名</label>
          <input type="text" name="first_name" id="first_name" value="{{ old('first_name') }}">
          @error('first_name')
          <div class="text-danger">{{ $message }}</div>
          @enderror
        </div>
      </div>
      <div class="field">
        <label for="email">メールアドレス</label>
        <input type="email" name="email" id="email" value="{{ old('email') }}">
        @error('email')
        <div class="text-danger">{{ $message }}</div>
        @enderror
      </div>
      <div class="field">
        <label for="password">パスワード</label>
        <input type="password" name="password" id="password">
        @error('password')
        <div class="text-danger">{{ $message }}</div>
        @enderror
      </div>
      
      <button type="submit" class="submit-btn">送信</button>
    </form>
  </div>
</body>

</html>