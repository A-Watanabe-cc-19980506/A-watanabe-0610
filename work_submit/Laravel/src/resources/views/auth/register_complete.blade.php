<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>登録完了</title>
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>

    <div
        style="
            padding-top:50px;
            width:50%;
            margin:auto;
            position:relative;
        ">

        <!-- タイトル -->
        <p
            style="
                font-size:1.5rem;
                font-weight:bold;   
                margin-bottom:20px;
                 text-align:center;
            ">
            ユーザー登録が完了しました。
        </p>

        <!-- トップへ戻る -->
        <a
            href="{{ route('top') }}"
            style="
                display:flex;
                justify-content:space-around;
                align-items:center;
                width:100%;
                height:5.6%;
                background-color:#ff0000;
                color:#ffffff;
                font-weight:bold;
                font-size:0.85rem;
                margin-bottom:30px;
                line-height:48px;

            ">
            トップへ戻る
        </a>

        <!-- ログイン -->
        <a
            href="{{ route('login') }}"
            style="
                display:flex;
                justify-content:center;
                align-items:center;
                width:100%;
                height:48px;
                background-color:rgb(0,100,255);
                color:#ffffff;
                font-weight:bold;
                font-size:0.9rem;
                line-height:48px;

            ">
            ログイン
        </a>

    </div>

</body>

</html>