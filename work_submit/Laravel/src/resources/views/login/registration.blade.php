<!DOCTYPE html>
<html lang="ja">
    <head>
        <title>新規会員登録</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="{{asset('/css/login.css') }}">
    </head>
    <body>
        <div class="form_all">
            <h2>会員登録</h2>
            <form method="post" action="/confirm">
                @csrf
                <div class="label_div">
                    <div class="label_block">
                        <div class="name_block">
                            <label class="label_text" fot="last_name_kana">セイ</label>
                            <input type="text" class="input_text" name="last_name_kana" value="{{ session('last_name_kana') ?? '' }}" maxlength="30" required> 
                            @if( $errors -> has('last_name_kana') ) <div class="error">{{$errors->first('last_name_kana')}}</div>  @endif
                        </div>
                        <div class="name_block">
                            <label class="label_text" fot="first_name_kana">メイ</label>
                            <input type="text" class="input_text" name="first_name_kana" value="{{ session('first_name_kana') ?? '' }}" maxlength="30" required> 
                            @if( $errors -> has('first_name_kana') ) <div class="error">{{$errors->first('first_name_kana')}}</div>  @endif
                        </div>
                    </div>
                </div>

                <div class="label_div">
                    <div class="label_block">
                        <div class="name_block">
                            <label class="label_text" fot="last_name_kanji">姓</label>
                            <input type="text" class="input_text" name="last_name_kanji" value="{{ session('last_name_kanji') ?? '' }}" maxlength="30" required> 
                            @if( $errors -> has('last_name_kanji') ) <div class="error">{{$errors->first('last_name_kanji')}}</div>  @endif
                        </div>
                        <div class="name_block">
                            <label class="label_text" fot="first_name_kanji">名</label>
                            <input type="text" class="input_text" name="first_name_kanji" value="{{ session('first_name_kanji') ?? '' }}" maxlength="30" required> 
                            @if( $errors -> has('first_name_kanji') ) <div class="error">{{$errors->first('first_name_kanji')}}</div>  @endif
                        </div>
                    </div>
                </div>
                <div class="label_div">
                    <label class="label_text" fot="email">メールアドレス</label>
                    <input type="email" class="input_text" name="email"  required autocomplete="off" value="{{ session('email') ?? '' }}">
                    @if( $errors -> has('email') ) <div class="error">{{$errors->first('email')}}</div> @endif
                </div>

                <div class="label_div">
                    <label class="label_text" fot="password">パスワード</label>
                    <input type="password" class="input_text" name="password" required autocomplete="new-password" value="" maxlength="50" minlength="7" >
                    @if( $errors -> has('password') ) <div class="error">{{$errors->first('password')}}</div>  @endif
                </div>

                <button class="submit_button" type="submit">送信</button>
                
            </form>   
        </div>
        <footer>
        </footer>
    </body>
</html>
