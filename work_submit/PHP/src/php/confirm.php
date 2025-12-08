<?php
//var_dump($_SERVER["REQUEST_METHOD"] );
session_start();
if($_SERVER["REQUEST_METHOD"] !== "POST"){
}
    $name = $_POST["name"];
    $age = $_POST["age"];
    $gender = $_POST["gender"];
    $content = $_POST["content"];

    $gender_list = ['1' => '男性', '2' => '女性'];

    $age_list = [
        '1' => '20歳未満',
        '2' => '20~29歳',
        '3' => '30~39歳',
        '4' => '40~49歳',
        '5' => '50~59歳',
        '6' => '60~69歳',
        '7' => '70歳以上',
    ];

var_dump($gender);
    //エラー格納用配列
    $errors = [];

    //名前のバリデーション（空 or 数字以外 or 30字以上）
    if (empty($_POST['name'])) {
        $_SESSION['errors']['name'] = "お名前は必須項目です。";

    }else if (mb_strlen($name) > 30) {
        $errors['name'] = "お名前は30文字以内で入力してください。";
        $_SESSION['errors'] = $errors;
       }
     //年齢のバリデーション（空 or リスト外）
    if (empty($age)) {
        $errors[] = "ご年齢は必須項目です。";
    }elseif (!array_key_exists($age, $age_list)) {
        $errors['age'] = "無効な年齢が選択されました。";
        $_SESSION['errors'] = $errors;
    }
　　　//性別のバリデーション（空 or リスト外）
     
    if ($gender == null) {
        $errors[] = "これらのオプションのうち、いずれかを選択してください。";
    }elseif (!in_array($gender, $gender_list)) {
        $errors['gender'] = "値が不正です。";
        $_SESSION['errors'] = $errors;
        }

　　　//お問い合わせ内容のバリデーション（空 or 1000字以上）
    if (empty($content)) {
        $errors[] = "このフィールドに入力してください。";
    }else if (mb_strlen($content) > 1000) {
        $errors['content'] = "お問い合わせ内容は1000文字以内で入力してください。";
        $_SESSION['errors'] = $errors;
    }

    
    $name = $_POST["name"] ?? "";
    $age = $_POST["age"] ?? "";
    $gender = $_POST["gender"] ?? "";
    $content = $_POST["content"] ?? "";
    header("Location:index.php");
        exit();

?>
<html>
    <head>
        <title>お問い合わせ-確認</title>
        <link rel="stylesheet" href="comfirm.css">
    </head>

    <body>
        <div class="inquiry">
            <form id="main_form" method="post" action="complete.php">
                <input type="hidden" name="_token" value="lNzr1uO0YzJT5zRjoqcwWE7hHpRs07tSsdVadGZc">
                <div class="form_contents">

                    <!-- 名前 -->
                    <div class="form_row">
                        <div class="form_item">
                            <strong class="form_item_text">お名前</strong>
                        </div>
                        <div class="form_content">
                            <input type="hidden" name="name" value="<?php echo $name; ?>">
                            <p class="long_text"></p>
                            <?php echo htmlspecialchars($name,ENT_QUOTES,'UTF-8');?>
                        </div>
                    </div>


                    <!-- 年齢 -->
                    <div class="form_row">
                        <div class="form_item">
                            <strong class="form_item_text">ご年齢</strong>
                        </div>
                        <div class="form_content">
                            <input type="hidden" name="age" value="<?php echo $age; ?>">
                            <p class=""></p>
                            <?php echo $age_list[$_POST['age']]; ?>
                        </div>
                    </div>

                    <!-- 性別 -->
                    <div class="form_row">
                        <div class="form_item">
                            <strong class="form_item_text">性別</strong>
                        </div>
                        <div class="form_content">
                            <input type="hidden" name="gender" value="<?php echo $_POST['gender']; ?>">
                            <p class=""></p>
                            <?php echo $gender_list[$_POST['gender']]; ?>
                        </div>
                    </div>

                    <!-- 問い合わせ -->
                    <div class="form_row">
                        <div class="form_item">
                            <strong class="form_item_text">お問い合わせ内容</strong>
                        </div>
                        <div class="form_content">
                            <input type="hidden" name="content" value="<?php echo $message; ?>">
                            <p class="long_text"></p>
                            <?php echo htmlspecialchars($content,ENT_QUOTES,'UTF-8');?>
                        </div>
                    </div>
                </div>

                <p class="to_complete">上記の内容でお間違いなければ、送信ボタンを押してください。</p>

                <div class="button_div">
                    <input class="form_button" type="submit" value="送信">
                    <input class="form_button" type="button" onclick="history.back()" value="戻る">
                </div>
            </form>
        </div>

    </body>

</html>