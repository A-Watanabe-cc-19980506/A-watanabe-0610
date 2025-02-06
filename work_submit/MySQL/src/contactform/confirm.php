<?php
session_start(); // セッション開始
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /contactform/contact.php');
    exit;
}

$allowed_genders = ['1', '2'];
if (empty($_POST['gender'])) {
    $_SESSION['error']['gender'] = "この項目は必須です。";
} elseif (!in_array($_POST['gender'], $allowed_genders, true)) {
    $_SESSION['error']['gender'] = "値が不正です。";
}


$allowed_ages = [
    "20歳未満",
    "20～29歳",
    "30～39歳",
    "40～49歳",
    "50～59歳",
    "60～69歳",
    "70歳以上",
];

// 不正な値を検出する条件
if (empty($_POST['age'])) {
    $_SESSION['error']['age'] = "この項目は必須です。";
} elseif (!in_array($_POST['age'], $allowed_ages, true)) {
    $_SESSION['error']['age'] = "値が不正です。";
}

// name のバリデーション
if (empty($_POST['name'])) {
    $_SESSION['error']['name'] = "この項目は必須です。";
} elseif (mb_strlen($_POST['name']) > 30) {
    // 最大文字数エラー
    $_SESSION['error']['name'] = "30文字以内で入力してください。";
}



// question のバリデーション
if (empty($_POST['question'])) {
    $_SESSION['error']['question'] = "この項目は必須です。";
} elseif (mb_strlen($_POST['question']) > 1000) {
    // 最大文字数エラー
    $_SESSION['error']['question'] = "1000文字以内で入力してください。";
}

// エラーが出たら、リダイレクト
if (!empty($_SESSION['error'])) {
    header('Location: /contactform/contact.php#question');
}

?>

<?php
$host = 'mysql-db-1';  // MySQLコンテナの名前（ホスト名）
$dbname = 'database';      // 使用するデータベース名
$username = 'root';    // MySQLのユーザー名
$password = 'password';    // MySQLのパスワード

try {
    // PDOインスタンスを作成
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4;port=3306";
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION // エラーモードを例外に設定
    ]);
} catch (PDOException $e) {
    die("データベース接続エラー: " . $e->getMessage()); // 接続エラー時に停止
}
?>

<?php

// POSTデータの取得
$name = isset($_POST['name']) ? $_POST['name'] : null;
$age = isset($_POST['age']) ? $_POST['age'] : null;
$gender = isset($_POST['gender']) ? $_POST['gender'] : null;
$question = isset($_POST['question']) ? $_POST['question'] : null;
$request = isset($_POST['request']) ? $_POST['request'] : null;
$display_flg = isset($_POST['display_flg']) ? 1 : 0; // 未チェックなら0


try {

    // SQL準備
    $stmt = $pdo->prepare("INSERT INTO contact_info (name, age, gender, question, display_flg, request) 
        VALUES (:name, :age, :gender, :question, :display_flg, :request)");

    // 値のバインド
    $stmt->bindParam(':name', $name, PDO::PARAM_STR);
    $stmt->bindParam(':age', $age, PDO::PARAM_STR);
    $stmt->bindParam(':gender', $gender, PDO::PARAM_INT);
    $stmt->bindParam(':question', $question, PDO::PARAM_STR);
    $stmt->bindParam(':display_flg', $display_flg, PDO::PARAM_INT);
    $stmt->bindParam(':request', $request, PDO::PARAM_STR);

    // クエリ実行
    $stmt->execute();
} catch (PDOException $e) {
    echo "エラーが発生しました: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/PHPproject.css">
    <title>お問い合わせ-確認</title>
</head>


<body>
    <table class="fruits_contact_table confirm_table">
        <form method="post" action="/contactform/thanks.php">
            <tbody>
                <tr class="table_tr">
                    <th class="font_change table_th_confirm confirm_th">
                        お名前
                    </th>
                    <td class="table_td">
                        <?php echo htmlspecialchars($_POST['name']); ?>
                    </td>
                </tr>
                <tr class="table_tr">
                    <th class="font_change table_th_confirm">
                        ご年齢
                    </th>
                    <td class="table_td">
                        <?php echo (string) $_POST['age']; ?>
                    </td>
                </tr>
                <tr class="table_tr">
                    <th class="font_change table_th_confirm">
                        性別
                    </th>
                    <td class="table_td">
                        <?php
                        echo $_POST['gender'] == 1 ? '男性' : '女性';
                        ?>

                    </td>
                </tr>
                <tr class="table_tr">
                    <th class="font_change table_th">
                        お問い合わせ内容
                    </th>
                    <td class="table_td">
                        <?php echo htmlspecialchars($_POST['question']); ?>
                    </td>
                </tr>
                <tr class="table_tr">
                    <th class="font_change table_th">
                        ご要望
                    </th>
                    <td class="table_td">
                        <?php echo htmlspecialchars($_POST['request']); ?>
                    </td>
                </tr>
            </tbody>
    </table>
    <?php
    if ($display_flg === 1) {
        echo '<span class="public_request font_change">問い合わせを公開する</span>';
    } else {
        echo '<span class="private_request font_change">問い合わせを公開しない</span>';
    }
    ?>
    <div class="confirm">
        <p class="font_change confirm_txt">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
        <input type="submit" value="送信" class="confirm_btn"><button type="button" onclick="history.back()" class="confirm_btn">戻る</button>
        </form>
    </div>
</body>

</html>