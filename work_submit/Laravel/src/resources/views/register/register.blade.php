<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>会員登録</title>
    <link rel="stylesheet" href="{{ asset('css/register/register.css') }}">
</head>
<body>
    <div class="container">
        <h1 class="title">会員登録</h1>
        <div class="register_form">
            <form action="{{ route('confirm' )}}" method="post" >
                @csrf
                <div class="name_input">
                    <div>
                        <label>セイ</label>
                        <input type="text" name="kana_surname" value="{{ old('kana_surname', $data['kana_surname'] ?? '') }}" required maxlength="30" pattern="^[ァ-ヶー]+$">
                        @error('kana_surname')
                            <p class="error">{{$message}}</p>
                        @enderror
                    </div>
                    <div>
                        <label>メイ</label>
                        <input type="text" name="kana_name" value="{{ old('kana_name',$data['kana_name'] ?? '') }}" required maxlength="30" pattern="^[ァ-ヶー]+$">
                        @error('kana_name')
                            <p class="error">{{$message}}</p>
                        @enderror
                    </div>
                    <div>
                        <label>姓</label>
                        <input type="text" name="surname" value="{{ old('surname',$data['surname'] ?? '') }}" required maxlength="30">
                        @error('surname')
                            <p class="error">{{$message}}</p>
                        @enderror
                    </div>
                    <div>
                        <label>名</label>
                        <input type="text" name="name" value="{{ old('name',$data['name'] ?? '') }}" required maxlength="30">
                        @error('name')
                            <p class="error">{{$message}}</p>
                        @enderror
                    </div>
                </div>
                <div class="info_input">
                    <label>メールアドレス</label>
                    <input type="email" name="email" value="{{ old('email',$data['email'] ?? '') }}" required >
                    @error('email')
                        <p class="error">{{$message}}</p>
                    @enderror
                </div>
                <div class="info_input">
                    <label>パスワード</label>
                    <input type="password" name="password" value="{{ old('password') }}" required minlength="7" maxlength="50">
                    @error('password')
                        <p class="error">{{$message}}</p>
                    @enderror
                </div>
                <div class="submit_container">
                    <input class="submit_btn" type="submit" name="" value="送信">
                </div>
            </form>
        </div>
    </div>
</body>
</html>
