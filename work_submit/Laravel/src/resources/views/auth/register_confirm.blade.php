<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>登録情報確認</title>
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <div id="container"
        style="padding-top:50px; width:50%; margin:auto; position:relative;">

        <p class="title"
            style="text-align:center; font-size:1.5rem; font-weight:bold;">
            以下の内容で登録します。お間違いないですか？
        </p>

        <!-- セイ・メイ -->
        <div class="input_row"
            style="width:100%; display:flex; height:7%; margin-bottom:30px;">

            <div class="input_part"
                style="width:50%; height:100%; display:flex;">
                <div class="div_w_95" style="width:95%;">
                    <label class="input_label"
                        style="font-size:0.9rem; font-weight:bold;">
                        セイ
                    </label>
                    <input type="text" readonly
                        value="{{ $inputs['last_name_kana'] }}"
                        style="width:100%; border:1px solid lightgray; height:80%;">
                </div>
                <div class="div_w_5" style="width:5%;"></div>
            </div>

            <div class="input_part"
                style="width:50%; height:100%; display:flex;">
                <div class="div_w_5" style="width:5%;"></div>
                <div class="div_w_95" style="width:95%;">
                    <label class="input_label"
                        style="font-size:0.9rem; font-weight:bold;">
                        メイ
                    </label>
                    <input type="text" readonly
                        value="{{ $inputs['first_name_kana'] }}"
                        style="width:100%; border:1px solid lightgray; height:80%;">
                </div>
            </div>
        </div>

        <!-- 姓・名 -->
        <div class="input_row"
            style="width:100%; display:flex; height:7%; margin-bottom:30px;">

            <div class="input_part"
                style="width:50%; height:100%; display:flex;">
                <div class="div_w_95" style="width:95%;">
                    <label class="input_label"
                        style="font-size:0.9rem; font-weight:bold;">
                        姓
                    </label>
                    <input type="text" readonly
                        value="{{ $inputs['last_name_kanji'] }}"
                        style="width:100%; border:1px solid lightgray; height:80%;">
                </div>
                <div class="div_w_5" style="width:5%;"></div>
            </div>

            <div class="input_part"
                style="width:50%; height:100%; display:flex;">
                <div class="div_w_5" style="width:5%;"></div>
                <div class="div_w_95" style="width:95%;">
                    <label class="input_label"
                        style="font-size:0.9rem; font-weight:bold;">
                        名
                    </label>
                    <br>
                    <input type="text" readonly
                        value="{{ $inputs['first_name_kanji'] }}"
                        style="width:100%; border:1px solid lightgray; height:80%;">
                </div>
            </div>
        </div>

        <!-- メール -->
        <label class="input_label"
            style="font-size:0.9rem; font-weight:bold;">
            メールアドレス
        </label>
        <br>
        <input type="email" readonly
            value="{{ $inputs['email'] }}"
            style="
         width:100%;
         height:48px;
         border:1px solid lightgray;
         padding:8px;
         box-sizing:border-box;
         margin-bottom:30px;
       ">

        <!-- 登録 -->
        <form method="post" action="{{ route('register.store') }}">
            @csrf

            <input type="hidden" name="last_name_kana" value="{{ $inputs['last_name_kana'] }}">
            <input type="hidden" name="first_name_kana" value="{{ $inputs['first_name_kana'] }}">
            <input type="hidden" name="last_name_kanji" value="{{ $inputs['last_name_kanji'] }}">
            <input type="hidden" name="first_name_kanji" value="{{ $inputs['first_name_kanji'] }}">
            <input type="hidden" name="email" value="{{ $inputs['email'] }}">
            <input type="hidden" name="password" value="{{ $inputs['password'] }}">

            <input type="submit" value="登録"
                style="width:100%; height:48px; background:red; color:white;
               border:none; font-weight:bold; margin-bottom:30px;">
        </form>


        <!-- 戻る（入力値を保持・パスワードは保持しない） -->
        <div class="back_btn">
            <form method="post" action="{{ route('register.confirm') }}">
                @csrf

                @foreach($inputs as $key => $value)
                @if($key !== '_token' && $key !== 'password')
                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                @endif
                @endforeach

                <button type="submit"
                    style="display:flex; justify-content:space-around; align-items:center;
              width:100%; height:48px; background:rgb(0,100,255);
              color:#fff; font-weight:bold; font-size:0.85rem;
              border:none;">
                    戻る
                </button>
            </form>
        </div>

</body>

</html>