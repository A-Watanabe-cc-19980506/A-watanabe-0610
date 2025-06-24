<html>

<head>
    <meta charset='utf-8'>
    <title>問い合わせー確認</title>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link rel='stylesheet' href="work_2.css" type="text/css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>
    <div class="inquiry">
        <?php
        // セッションの開始
        session_start();
        // トークン生成
        $csrfToken = random_bytes(16);
        $csrf_token = bin2hex($toke_byte);
        // ほぞん
        $_SESSION['csrf_token'] = $csrf_token;
        ?>
        <form id="main_from" method="post" action="">
            <!-- // hiddenで生成したトークンを埋め込む -->
            <input type="hidden" name="_token" value="<?= csrf_token; ?>">

            <div class="from_contents">
                <!-- 名前 -->
                <div class="from_box">
                    <div class="from_item">
                        <strong class="item_name">お名前</strong>
                    </div>
                    <div class="from_content">
                        <input type="hidden" name="name" value="あああ">
                        <p class="long_text">あああ</p>
                    </div>
                </div>
                <!-- 年齢 -->
                <div class="from_box">
                    <div class="from_item">
                        <strong class="item_name">年齢</strong>
                    </div>
                    <div class="from_content">
                        <input type="hidden" name="age" value="2">
                        <p class="long_text">年齢</p>
                    </div>
                </div>
                <!-- 性別 -->
                 <div class="from_box">
                    <div class="from_item">
                        <strong class="item_name">性別</strong>
                    </div>
                    <div class="from_content">
                        <input type="hidden" name="gender" value="2">
                        <p class="long_text">女性</p>
                    </div>
                </div>
                <!-- お問い合わせ内容 -->
                 <div class="from_box">
                    <div class="from_item">
                        <strong class="item_name">お問い合わせ内容</strong>
                    </div>
                    <div class="from_content">
                        <input type="hidden" name="content" value="あああ">
                        <p class="long_text">あああ</p>
                    </div>
                </div>
            </div>
            <p class="to_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
            <!-- ボタン -->
             <input class="button" type="submit" value="送信">
             <input class="button" type="button" onclick="history.back()" value="戻る">
        </form>
    </div>
</body>

</html>