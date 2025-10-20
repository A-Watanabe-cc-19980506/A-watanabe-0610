<?php
if($_SERVER["REQUEST_METHOD"] != "POST"){
    header("Location: work.php");
    exit();
}

$name = $_POST["name"];
$age = $_POST["age"];
$gender = $_POST["gender"];
$content = $_POST["content"];
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お問い合わせ内容確認</title>
    <style type="text/css">
        body {
            font-family: Serif;
            font-weight: normal;
            font-size: 16px;
        }
        p {
            text-align: center;
            margin-top: 50px;
        }
        table {
            border-collapse: collapse; 
            width: 90%; 
            margin: 0 auto;
        }
        .th , td {
            border: 1px solid silver; 
            padding: 8px 12px; 
            text-align: left; 
        }
        .th {
            background-color: #D5EAD8;
            width: 30%;
            height: 80px;
            vertical-align: top;
        }
        .button_area {
            text-align: center;
            margin-top: 30px;
        }
        .form_button {
            display: inline-block;
            padding: 5px 20px;
            margin: 0 5px;
            text-align: center;
            border: solid 1px silver;
        }
    </style>
</head>
<body>
    <table>
        <tr>
            <td class="th">お名前</td>
            <td><?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></td>
        </tr>
        <tr>
            <td class="th">年齢</td>
            <td><?php echo $age; ?></td>
        </tr>
        <tr>
            <td class=th>性別</td> 
            <td><?php echo $gender; ?></td>
        </tr>
        <tr>
            <td class="th">お問い合わせ内容</td>
            <td><?php echo nl2br(htmlspecialchars($content, ENT_QUOTES, 'UTF-8')); ?></td>
        </tr>
    </table>
    <p>上記の内容でお間違いなければ、送信ボタンを押してください。</P>
    <div class="input_area">
            <input type="hidden" name="name" value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>">
            <input type="hidden" name="age" value="<?php echo htmlspecialchars($age, ENT_QUOTES, 'UTF-8'); ?>">
            <input type="hidden" name="gender" value="<?php echo htmlspecialchars($gender, ENT_QUOTES, 'UTF-8'); ?>">
            <input type="hidden" name="content" value="<?php echo htmlspecialchars($content, ENT_QUOTES, 'UTF-8'); ?>">
    </div>
    <div class="button_area">
        <form action="complete.php" method="post">
            <input type="submit" value="送信" class="form_button">
            <input type="button" onclick="history.back()" value="戻る" class="form_button">
    </form>
    </div>
</body>
</html>


