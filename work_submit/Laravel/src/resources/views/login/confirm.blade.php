<!DOCTYPE html>
<html lang="ja">
    <head>
        <title>登録情報確認</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="{{asset('/css/login.css') }}">
    </head>
    <body>
        <div class="form_all">
            <h2>以下の内容で登録します。お間違いないですか？</h2>
            <div class="label_div">
                <div class="label_block">
                    <div class="name_block">
                        <label class="label_text" fot="last_name_kana">セイ</label>
                        <br>
                        <input type="text" class="input_text" name="last_name_kana" value="{{ session('last_name_kana') ?? '' }}" readonly> 
                    </div>

                    <div class="name_block">
                        <label class="label_text" fot="first_name_kana">メイ</label>
                        <br>
                        <input type="text" class="input_text" name="first_name_kana" value="{{ session('first_name_kana') ?? '' }}" readonly>  
                    </div>
                </div>
            </div>
            
            <div class="label_div">
                <div class="label_block">
                    <div class="name_block">
                        <label class="label_text" fot="last_name_kanji">姓</label>
                        <br>
                        <input type="text" class="input_text" name="last_name_kanji" value="{{ session('last_name_kanji') ?? '' }}" readonly> 
                    </div>
                    <div class="name_block">
                        <label class="label_text" fot="last_name_kanji">名</label>
                        <br>
                        <input type="text" class="input_text" name="last_name_kanji" value="{{ session('first_name_kanji') ?? '' }}" readonly>  
                    </div>
                </div>
            </div>

            <div class="label_div">
                <label class="label_text" fot="email">メールアドレス</label>
                <br>
                <input type="text" class="input_text" name="email" value="{{ session('email') ?? '' }}" readonly>
            </div>

            <div class="label_div">
                <input type="hidden" name="password" value="{{ session('password') ?? '' }}" readonly>
            </div>


            <form method="post" action="/complete" >
                @csrf
                <input class="submit_button" type="submit" value="登録">
            </form>
            <a href="/registration" class="submit_link blue">戻る</a>
        </div>
        <footer>
        </footer>
    </body>
</html>
