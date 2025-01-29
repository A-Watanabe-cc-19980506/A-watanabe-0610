<?php
session_start();
if (empty($_POST["name"])) {
    $_SESSION["flash"]["name"] = "この項目は必須です。";
}
if (empty($_POST["age"])) {
    $_SESSION["flash"]["age"] = "この項目は必須です。";
}
if (empty($_POST["gender"])) {
    $_SESSION["flash"]["gender"] = "この項目は必須です。";
}
if (empty($_POST["details"])) {
    $_SESSION["flash"]["details"] = "この項目は必須です。";
}

if (empty($_POST["name"]) || empty($_POST["age"]) || empty($_POST["gender"]) || empty($_POST["details"])) {
    header("Location: work.php#contact");
    exit;
}
?>

<?php
$noreload = $_SESSION['noreload'] = bin2hex(random_bytes(8));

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
?>

<html>

<head>
    <link rel="stylesheet" href="css/confirn.css">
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
                if ($age == 1) {
                    echo "20歳未満";
                } elseif($age == 2){
                    echo "20~29歳";
                } elseif ($age == 3) {
                    echo "30~39歳";
                } elseif ($age == 4) {
                    echo "40~49歳";
                } elseif ($age == 5) {
                    echo "50~59歳";
                } elseif ($age == 6) {
                    echo "60~69歳";
                } elseif ($age == 7) {
                    echo "70歳以上";
                }
                ?>
            </td>
        </tr>
        <tr>
            <th>性別</th>
            <td>
                <?php if ($gender =="1") {
                    echo "男性";
                }else{
                    echo "女性";
                }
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
        <input type="hidden" name="noreload" value="<?php echo $noreload ?>" >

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