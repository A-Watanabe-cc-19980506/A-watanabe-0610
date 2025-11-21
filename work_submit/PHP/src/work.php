<html>

<head>
    <meta charset="utf-8">
  <link rel="stylesheet" href="work.css">
  <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </meta>
</head>

<body>
     <form action="work2.php" method="post">
 <h2 id="inquiry_link" class="sub_title">お問い合わせ</h2>
    <div class="inquiry">
        <form id="main_form">
            <div class="form_contents">
                <!-- 名前 -->
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">お名前</strong>
                    </div>
                    <div class="form_content">
                        <input class="form_input" type="text" name="name" value="<?php if (!empty($_POST['name'])) {
                                                        echo h($_POST['name']);
                                                    } ?>" required>
                    </div>
                </div>
                <!-- 年齢 -->
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">ご年齢</strong>
                    </div>
                    <div class="form_content">
                        <select class="form_select" type="select" name="age">
                            <option value=1>20歳未満</option>
                            <option value=2>20~29歳</option>
                            <option value=3>30~39歳</option>
                            <option value=4>40~49歳</option>
                            <option value=5>50~59歳</option>
                            <option value=6>60~69歳</option>
                            <option value=7>70歳以上</option>
                        </select>
                    </div>
                </div>
                <!-- 性別 -->
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">性別</strong>
                    </div>
                    <div class="form_content">
                        <div>
                            <input class="form_radio" id="radio1" type="radio" name="gender" value="1"><label
                                for="radio1">男性</label>
                        </div>
                        <div>
                            <input class="form_radio" id="radio2" type="radio" name="gender" value="2"><label
                                for="radio2">女性</label>
                        </div>
                    </div>
                </div>
                <!-- 問い合わせ -->
                <div class="form_row">
                    <div class="form_item">
                        <strong class="form_item_text">お問い合わせ内容</strong>
                    </div>
                    <div class="form_content">
                        <textarea class="form_textarea" name="content">
                        </textarea>
                    </div>
                </div>
            </div>
            <p class="confirm_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
            <div class="button_div">
                <input class="form_button" type="button" value="送信">
            </div>

        </form>
    </div>
</body>

</html>