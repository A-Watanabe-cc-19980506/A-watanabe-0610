<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST["name"];
    $age = $_POST["age"];
    $gender = $_POST["gender"];
    $details = $_POST["details"];
    $request = $_POST["request"];
    $publish = $_POST["publish"];
} else {
    header("Location: work.php");
    exit;
}

$menu = ["お名前", "ご年齢", "性別", "お問い合わせ内容", "ご要望"];
$error = ["この項目は必須です。", "不正な値です。", "は必ず入力してください。", "文字以内で入力してください。"];
$counterror = 0;

if (empty($_POST["name"])) {
    $_SESSION["flash"]["name"] = $error[0];
    $counterror++;
} elseif (mb_strlen($_POST["name"]) > 30) {
    $_SESSION["flash"]["name"] = $menu[0] . "は30" . $error[3];
    $counterror++;
}

if (empty($_POST["age"])) {
    $_SESSION["flash"]["age"] = $menu[1] . $error[2];
    $counterror++;
} elseif (!in_array($_POST["age"], ["1", "2", "3", "4", "5", "6", "7"], true)) {
    $_SESSION["flash"]["age"] = $error[1];
    $counterror++;
}

if (empty($_POST["gender"])) {
    $_SESSION["flash"]["gender"] = $menu[2] . $error[2];
    $counterror++;
} elseif (!in_array($_POST["gender"], ["1", "2"], true)) {
    $_SESSION["flash"]["gender"] = $error[1];
    $counterror++;
}

if (empty($_POST["details"])) {
    $_SESSION["flash"]["details"] = $menu[3] . $error[2];
    $counterror++;
} elseif (mb_strlen($_POST["details"]) > 1000) {
    $_SESSION["flash"]["details"] = $menu[3] . "は1000" . $error[3];
    $counterror++;
}

if (mb_strlen($_POST["details"]) > 1000) {
    $_SESSION["flash"]["details"] = $menu[4] . "は1000" . $error[3];
    $counterror++;
}

if ($counterror >= 1) {
    header("Location: work.php#contact");
    exit;
}

$noreload = $_SESSION['noreload'] = bin2hex(random_bytes(8));

$ages = ['1' => "20歳未満", '2' => '20~29歳', '3' => '30~39歳', '4' => '40~49歳', '5' => '50~59歳', '6' => '60~69歳', '7' => '70歳以上'];
$genders = ['1' => '男性', '2' => '女性'];

?>

<html>

<head>
    <link rel="stylesheet" href="/css/confirm.css">
    <title>お問い合わせ-確認</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width">
</head>

<body>

    <table>
        <tr>
            <th>お名前</th>
            <td>
                <?php echo htmlspecialchars($name, ENT_QUOTES, 'utf-8'); ?>
            </td>
        </tr>
        <tr>
            <th>ご年齢</th>
            <td>
                <?php
                echo strtr($_POST["age"], $ages);
                ?>
            </td>
        </tr>
        <tr>
            <th>性別</th>
            <td>
                <?php
                echo strtr($_POST["gender"], $genders);
                ?>
            </td>
        </tr>
        <tr>
            <th>お問い合わせ内容</th>
            <td>
                <?php echo htmlspecialchars($details, ENT_QUOTES, 'utf-8'); ?>
            </td>
        </tr>
        <tr>
            <th>ご要望</th>
            <td>
                <?php echo htmlspecialchars($request, ENT_QUOTES, 'utf-8'); ?>
            </td>
        </tr>
    </table>

    <div class="publish_check">
        <?php
        if (empty($_POST["publish"])) {
            echo "問い合わせを公開しない";
        } else {
            echo "<p style='color: red;'>問い合わせを公開する</p>";
        }
        ?>
    </div>

    <form action="complete.php" method="post">
        <input type="hidden" name="name" value="<?php echo $name; ?>">
        <input type="hidden" name="age" value="<?php echo $age; ?>">
        <input type="hidden" name="gender" value="<?php echo $gender; ?>">
        <input type="hidden" name="details" value="<?php echo $details; ?>">
        <input type="hidden" name="request" value="<?php echo $request; ?>">
        <input type="hidden" name="publish" value="<?php echo $publish; ?>">
        <input type="hidden" name="noreload" value="<?php echo $noreload ?>">

        <div class="complete">
            <p>上記の内容でお間違いなければ、送信ボタンを押してください。</p>
            <div class="submit_button">
                <button type="submit">送信</button>
                <button type="button" onclick="history.back()">戻る</button>
            </div>
        </div>
    </form>

</body>

</html>