<?php
session_start();
if($_SERVER["REQUEST_METHOD"] != "POST"){
    header("Location: index.php");
    exit();
}
if(empty($_POST['username'])) {
    $_SESSION['flash']['username'] = 'この項目は必須です。';
}else {
    if( 30 < mb_strlen($_POST['username'])) {
        $_SESSION['flash']['username']  = '30文字以内で入力してください。';
    }
}
if(empty($_POST['age'])) {
    $_SESSION['flash']['age'] = 'この項目は必須です。';
}
if(empty($_POST['sex'])) {
    $_SESSION['flash']['sex'] = 'この項目は必須です。';
}
if(empty($_POST['message'])) {
    $_SESSION['flash']['message'] = 'この項目は必須です。';
}else {
    if( 1000 < mb_strlen($_POST['message'])) {
        $_SESSION['flash']['message']  = '1000文字以内で入力してください。';
    }
}
$_SESSION['original']['username'] = $_POST['username'];
$_SESSION['original']['age'] = $_POST['age'];
$_SESSION['original']['sex'] = $_POST['sex']; 
$_SESSION['original']['message'] = $_POST['message'];
if (!empty($_SESSION['flash'])) {
    header('Location: /php/index.php#inquiry_link');
    exit();
}
?>
<html>
    <head>
        <link rel="stylesheet" href="confirm.css">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>お問い合わせ-確認</title>
    </head>
    <body>
        <form action="complete.php" method="post">
            <div class="inquiry">
                <table class="inquiry_table">
                    <tr>
                        <th class="inquiry_head inquiry_table_design">
                            <p>お名前</p>
                            <br>
                        </th>
                        <td class="inquiry_table_design">
                            <p><?php echo $_POST['username'] ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th class="inquiry_head inquiry_table_design">
                            <p>ご年齢</p>
                            <br>
                        </th>
                        <td class="inquiry_table_design">
                            <p>
                                <?php
                                $age_ranges = array(
                                    "1" => "20歳未満",
                                    "2" => "20歳〜29歳",
                                    "3" => "30歳〜39歳",
                                    "4" => "40歳〜49歳",
                                    "5" => "50歳〜59歳",
                                    "6" => "60歳〜69歳",
                                    "7" => "70歳以上"
                                );
                                if (isset($_POST['age']) && array_key_exists($_POST['age'], $age_ranges)) {
                                    echo $age_ranges[$_POST['age']];
                                }
                                ?>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th class="inquiry_head inquiry_table_design">
                            <p>性別</p>
                            <br>
                        </th>
                        <td class="inquiry_table_design">
                            <p><?php if($_POST['sex'] === "1" ){ echo '男性'; } else {echo '女性' ; }?></p>
                        </td>
                    </tr>
                    <tr>
                        <th class="inquiry_head inquiry_table_design">
                            <p>お問い合わせ内容</p>
                            <br>
                        </th>
                        <td class="inquiry_table_design text_range">
                            <p><?php echo $_POST['message'] ?></p>
                        </td>
                    </tr>
                </table>
                <p class="inquiry_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
            </div>
            <div class="input_area">
                <input type="submit" name="submit" value="送信" class="btn-border">
                <input type='button' onclick='history.back()' value='戻る' class="btn-border">
                <input type="hidden" name="username" value="<?php echo $esc['username'] ?>">
                <input type="hidden" name="age" value="<?php echo $esc['age'] ?>">
                <input type="hidden" name="sex" value="<?php echo $esc['sex'] ?>">
                <input type="hidden" name="message" value="<?php echo $esc['message'] ?>">
            </div>
        </form>
    </body>
</html>