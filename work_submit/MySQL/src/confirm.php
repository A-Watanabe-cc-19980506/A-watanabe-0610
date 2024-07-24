<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit();
}
if (empty($_POST['username'])) {
    $_SESSION['flash']['username'] = 'この項目は必須です。';
} elseif (30 < mb_strlen($_POST['username'])) {
    $_SESSION['flash']['username'] = '30文字以内で入力してください。';
}
if (empty($_POST['age'])) {
    $_SESSION['flash']['age'] = 'この項目は必須です。';
} elseif (!is_numeric($_POST['age']) || $_POST['age'] < 1 || $_POST['age'] > 7) {
    $_SESSION['flash']['age'] = '値が不正です。';
}
if (empty($_POST['sex'])) {
    $_SESSION['flash']['sex'] = 'この項目は必須です。';
} elseif ($_POST['sex'] !== '1' && $_POST['sex'] !== '2') {
    $_SESSION['flash']['sex'] = '値が不正です。';
}
if (empty($_POST['message'])) {
    $_SESSION['flash']['message'] = 'この項目は必須です。';
} elseif (1000 < mb_strlen($_POST['message'])) {
    $_SESSION['flash']['message'] = '1000文字以内で入力してください。';
}
if (1000 < mb_strlen($_POST['request'])) {
    $_SESSION['flash']['request'] = '1000文字以内で入力してください。';
}
if (!empty($_SESSION['flash'])) {
    header('Location: /index.php#inquiry_link');
    exit();
}
$_SESSION['name'] = $_POST['username'];
$_SESSION['age'] = $_POST['age'];
$_SESSION['gender'] = $_POST['sex'];
$_SESSION['message'] = $_POST['message'];
$_SESSION['display_flg'] = isset($_POST['display_flg']) ? (int)$_POST['display_flg'] : 0;
$_SESSION['request'] = $_POST['request'];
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
                            <p><?php echo htmlspecialchars($_POST['username'], ENT_QUOTES); ?></p>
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
                                    echo htmlspecialchars($age_ranges[$_POST['age']], ENT_QUOTES);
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
                            <p><?php echo $_POST['sex'] === "1" ? '男性' : '女性'; ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th class="inquiry_head inquiry_table_design">
                            <p>お問い合わせ内容</p>
                            <br>
                        </th>
                        <td class="inquiry_table_design text_range">
                            <p><?php echo htmlspecialchars($_POST['message'], ENT_QUOTES); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th class="inquiry_head inquiry_table_design">
                            <p>ご要望</p>
                            <br>
                        </th>
                        <td class="inquiry_table_design text_range">
                            <p><?php echo htmlspecialchars($_POST['request'], ENT_QUOTES); ?></p>
                        </td>
                    </tr>
                </table>
                <p class="inquiry_check_box">
                    <?php
                    if (isset($_POST['display_flg']) && $_POST['display_flg'] == "1") {
                        echo '<span style="color: red;">問い合わせを公開する</span>';
                    } else {
                        echo '<span style="color: black;">問い合わせを公開しない</span>';
                    }
                    ?>
                </p>
                <p class="inquiry_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
            </div>
            <div class="input_area">
                <input type="submit" name="submit" value="送信" class="btn-border">
                <input type='button' onclick='history.back()' value='戻る' class="btn-border">
            </div>
        </form>
    </body>
</html>
