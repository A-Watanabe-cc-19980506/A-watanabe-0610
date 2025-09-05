<?php
// DB接続ファイルを読み込む
require_once('db_connect.php');
require_once('functions.php'); // h()関数

try {
  // 公開設定が1のレコードをIDの降順で取得
  $sql = "SELECT id, age, gender, question, request, display_flag FROM contact_info WHERE display_flag = 1 ORDER BY id DESC";
  $stmt = $pdo->query($sql);
  $inquiries = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
  echo 'エラー: ' . h($e->getMessage());
  exit;
}

// 年齢と性別の表示用配列
$age_labels = [
    "20歳未満",
    "20歳~29歳",
    "30歳~39歳",
    "40歳~49歳",
    "50歳~59歳",
    "60歳~69歳",
    "70歳以上",
];
$gender_labels = [
    '1' => '男性',
    '2' => '女性'
];
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>お問い合わせ 一覧画面</title>
  <link rel="stylesheet" href="submit.css" />
  <style>
    /* 公開設定の文字色 */
    .green_text { color: green; }
    .black_text { color: black; }
  </style>
</head>
<body>

<?php foreach ($inquiries as $inquiry): ?>
    <hr>
    <p>No.<?= h($inquiry['id']) ?></p>

    <div class="form-row">
        <div class="form-item">
            <strong class="form-item-text">年齢</strong>
        </div>
        <div class="form-content samll-form-content">
            <p><?= h($inquiry['age']) ?></p>
        </div>
    </div>

    <div class="form-row">
        <div class="form-item">
            <strong class="form-item-text">性別</strong>
        </div>
        <div class="form-content samll-form-content">
            <p><?= h($gender_labels[$inquiry['gender']] ?? '未回答') ?></p>
        </div>
    </div>

    <div class="form-row">
        <div class="form-item">
            <strong class="form-item-text">質問</strong>
        </div>
        <div class="form-content">
            <p class="long-text"><?= nl2br(h($inquiry['question'])) ?></p>
        </div>
    </div>
    
    <div class="form-row">
        <div class="form-item">
            <strong class="form-item-text">ご要望</strong>
        </div>
        <div class="form-content">
            <p class="long-text"><?= nl2br(h($inquiry['request'])) ?></p>
        </div>
    </div>

    <div class="form-row">
        <div class="form-item">
            <strong class="form-item-text">公開設定</strong>
        </div>
        <div class="form-content">
            <?php if ($inquiry['display_flag'] == 1): ?>
                <p class="long-text green_text">公開</p>
            <?php else: ?>
                <p class="long-text black_text">非公開</p>
            <?php endif; ?>
        </div>
    </div>

<?php endforeach; ?>

<div>
    <a href="work.php">メインページに戻る</a>
</div>

</body>
</html>
