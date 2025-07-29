<?php
function h($str)
{
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

$dsn = 'mysql:host=db;dbname=my_form_db;charset=utf8mb4';
$user = 'user';
$password = 'password';

try {
    $pdo = new PDO($dsn, $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = "SELECT id, age, gender, question FROM contact_info WHERE display_flg = 1 ORDER BY id DESC";
    $stmt = $pdo->query($sql);
    $inquiries = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo 'エラー: ' . h($e->getMessage());
    exit;
}
?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>お問い合わせ 一覧画面</title>
    <link rel="stylesheet" href="work.css">
</head>

<body>

    <?php foreach ($inquiries as $inquiry): ?>
        <p>No.<?= h($inquiry['id']) ?></p>
        <div style="display: flex; width: 100%;">

            <!-- 年齢 -->
            <div class="form-row" style="border-bottom: solid silver 1px; width: 10%;">
                <div class="form-item">
                    <strong class="form-item-text">年齢</strong>
                </div>
                <div class="form-content samll-form-content">
                    <p>
                        <?php
                        $ages = [
                            "1" => "20歳未満",
                            "2" => "20〜29歳",
                            "3" => "30〜39歳",
                            "4" => "40〜49歳",
                            "5" => "50〜59歳",
                            "6" => "60〜69歳",
                            "7" => "70歳以上",
                        ];
                        echo h($ages[$inquiry['age']] );
                        ?>
                    </p>
                </div>
            </div>

            <!-- 性別 -->
            <div class="form-row" style="border-bottom: solid silver 1px; width: 10%;">
                <div class="form-item">
                    <strong class="form-item-text">性別</strong>
                </div>
                <div class="form-content samll-form-content">
                    <p>
                        <?php
                        if ($inquiry['gender'] == 1) echo '男性';
                        elseif ($inquiry['gender'] == 2) echo '女性';
                        else echo '未回答';
                        ?>
                    </p>
                </div>
            </div>

            <!-- 質問 -->
            <div class="form-row" style="border-bottom: solid silver 1px; width: 80%;">
                <div class="form-item" style="width:2.4%;">
                    <strong class="form-item-text">質問</strong>
                </div>
                <div class="form-content" style="width:100%;">
                    <p class="long-text"><?= nl2br(h($inquiry['question'])) ?></p>
                </div>
            </div>

        </div>
    <?php endforeach; ?>

    <!-- メインページに戻る -->
    <div style="width: 150px; margin: 50px auto;">
        <a href="work.php">メインページに戻る</a>
    </div>

</body>

</html>