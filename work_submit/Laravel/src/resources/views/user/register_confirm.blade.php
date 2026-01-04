<!DOCTYPE html>
<html lang="ja">
    <head>
        <title>登録情報確認</title>
        <link rel="stylesheet" href="{{ asset('css/register_comfirm.css') }}">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        <div id="container">
            <p class="title">以下の内容で登録します。お間違いないですか？</p>
            <form method="post" action="{{ route('register.complete') }}">
            @csrf
                <div class="input_row">
                    <div class="input_part">
                        <div class="div_w_95">
                            <label class="input_label" for="last_name_kana">セイ</label>
                            <input class="text_input" value="{{ $inputs['last_name_kana'] }}" type="text" id="last_name_kana" readonly>
                            <input type="hidden" name="last_name_kana" value="{{ $inputs['last_name_kana'] }}">
                        </div>
                        <div class="div_w_5"></div>
                    </div>
                    <div class="input_part">
                        <div class="div_w_5"></div>
                        <div class="div_w_95">
                            <label class="input_label" for="first_name_kana">メイ</label>
                            <input class="text_input" value="{{ $inputs['first_name_kana'] }}" type="text" id="first_name_kana" readonly>
                            <input type="hidden" name="first_name_kana" value="{{ $inputs['first_name_kana'] }}">
                        </div>
                    </div>
                </div>
                <div class="input_row">
                    <div class="input_part">
                        <div class="div_w_95">
                            <label class="input_label" for="last_name_kanji">姓</label>
                            <input class="text_input" value="{{ $inputs['last_name_kanji'] }}" type="text" id="last_name_kanji" readonly>
                            <input type="hidden" name="last_name_kanji" value="{{ $inputs['last_name_kanji'] }}">
                        </div>
                        <div class="div_w_5"></div>
                    </div>
                    <div class="input_part">
                        <div class="div_w_5"></div>
                        <div class="div_w_95">
                            <label class="input_label" for="first_name_kanji">名</label>
                            <input class="text_input" value="{{ $inputs['first_name_kanji'] }}" type="text" id="first_name_kanji" readonly>
                            <input type="hidden" name="first_name_kanji" value="{{ $inputs['first_name_kanji'] }}">
                        </div>
                    </div>
                </div>

                <label class="input_label" for="email">メールアドレス</label>
                <input class="text_input_w100" value="{{ $inputs['email'] }}" id="email" type="email" name="email" readonly>
                <input type="hidden" name="email" value="{{ $inputs['email'] }}">

                <input type="hidden" name="password" value="{{ $inputs['password'] }}">

                <input class="submit_btn" type="submit" value="登録">
            </form>     

            <form method="post" action="{{ route('register.back') }}">
                @csrf
                @foreach($inputs as $name => $value)
                    @if($name !== 'password')
                        <input type="hidden" name="{{ $name }}" value="{{ $value }}">
                    @endif
                @endforeach
                <div class="back_btn">
                    <a href="#" onclick="event.preventDefault(); this.closest('form').submit();">
                        戻る
                    </a>
                </div>
            </form>
        </div>
  
    </body>
</html>