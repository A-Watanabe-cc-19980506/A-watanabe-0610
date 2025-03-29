<?php
session_start();
// フォームの送信時の場合に限定する  
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['name'] = $_POST['name'];
    $_SESSION['age'] = $_POST['age'];
    $_SESSION['gender'] = $_POST['gender'];
    $_SESSION['content'] = $_POST['content'];
    
    // 不正な入力を防ぐために、抽出したいVALUE値を配列に格納
    $selection=["20歳未満", "20~29歳","30~39歳","40~49歳","50~59歳","70歳以上"];
    $_SESSION['select']=$selection;
   
    // 各項目が空の場合には入力画面に戻る
    if (empty($_POST['name']) || empty($_POST['age']) || empty($_POST['gender']) || empty($_POST['content'])) {
        header('Location: index.php#inquiry_link');
        exit();
    }
    // 不正な値が入力されている場合には入力画面に戻る
    if(!(in_array($_POST['age'], $selection))) {
        header('Location: index.php#inquiry_link');
        exit();
    }
    // 文字数の上限を超えている場合には入力画面に戻る
    if(30 < mb_strlen($_POST['name'],'UTF-8') || 1000 < mb_strlen($_POST['content'],'UTF-8')) {
        header('Location: index.php#inquiry_link');
        exit();
    } 
} else { //確認画面に直接アクセスしている場合には、入力画面にリダイレクト
    header('Location: index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="jp">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="work_php.css">
    <title>お問い合わせ-確認</title>

</head>

<body>
    <div class="inquiry">
        <form id="main_form" action="completion.php" method="post">
            <div class="form_contents">
                <!-- お名前 -->
                <div class="form_low">
                    <div class="form_item">
                        <strong class="form_item_text">お名前</strong>
                    </div>
                    <div class="form_content">
                        <input type="hidden" name="name" value="<?php $_POST['name']; ?>">
                        <p class="long_text"><?php echo $_POST['name']; ?></p>
                    </div>
                </div>
                <!-- ご年齢 -->
                <div class="form_low">
                    <div class="form_item">
                        <strong class="form_item_text">ご年齢</strong>
                    </div>
                    <div class="form_content">
                        <input type="hidden" name="age" value="<?php $_POST['age']; ?>">
                        <p class="long_text"><?php echo $_POST['age'] ?></p>
                    </div>
                </div>
                <!-- 性別 -->
                <div class="form_low">
                    <div class="form_item">
                        <strong class="form_item_text">性別</strong>
                    </div>
                    <div class="form_content">
                        <input type="hidden" name="gender" value="<?php $_POST['gender'] ?>">
                        <p class="long_text"><?php echo $_POST['gender'] ?></p>
                    </div>
                </div>
                <!-- お問い合わせ内容 -->
                <div class="form_low">
                    <div class="form_item">
                        <strong class="form_item_text">お問い合わせ内容</strong>
                    </div>
                    <div class="form_content">
                        <input type="hidden" name="content" value="<?php $_POST['content']; ?>">
                        <p class="long_text"><?php echo $_POST['content'] ?></p>
                    </div>
                </div>
            </div>
            <!-- 送信ボタン -->
            <p class="confirm_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
            <div class="button_div">
                <input type="submit" class="form_button" value="送信">
                <input type="button" class="form_button" onclick="history.back()" value="戻る">
            </div>
        </form>
    </div>
</body>
</html>
<!-- セッション関数の終了 -->
<?php
session_unset();
?>