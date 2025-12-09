<?php

// ファイルの読み込み
require_once 'db.php';

// データを取得
try{
  $stmt = $pdo -> prepare('SELECT id,name,age,gender,question,display_flg,request FROM contact_info ORDER BY id DESC');
  $stmt->execute();
  $contacts = $stmt -> fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e){
  echo "レコード取得に失敗" . $e->getMessage();
  exit();
}

// 年齢・性別配列
$ages = [
  1 => "20歳未満",
  2 => "20~29歳",
  3 => "30~39歳",
  4 => "40~49歳",
  5 => "50~59歳",
  6 => "60~69歳",
  7 => "70歳以上"  
];

$genders = [
  1 => '男性',
  2 => '女性'
];

?>

<!DOCTYPE html>
<html lang="ja">
  <head>
    <meta charset="utf-8">
    <title>お問い合わせ確認画面</title>
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    <link rel="stylesheet" href="list.css">
  </head>
  <body>
    <!-- データが空 -->
    <?php if (empty($contacts)):?>
      <p> データがありません</p>
    <?php endif; ?>

    <!-- データあり -->
    <!-- カウント -->
    <?php $number = count($contacts);?>

    <?php foreach ($contacts as $contact):?>
      <p>No.<?= $number ?></p>
      <!-- ループの中で$numberを1つ減らす -->
      <?php $number--; ?>
      
      <div class="list_all">
        <!-- 年齢 -->
        <div class="contact_data">
          <div class="age_list">
            <strong class="form_item_text">年齢</strong>
          </div>
          <div class ="list_contact_text">
            <p class = "list_text"><?= htmlspecialchars ($ages[$contact['age']],ENT_QUOTES) ?></p>
          </div>
        </div>

        <!-- 性別 -->
        <div class="contact_data">
          <div class="gender_list">
            <strong class="form_item_text">性別</strong>
          </div>
          <div class="list_gender_contact">
            <p class="list_text"><?= htmlspecialchars ($genders[$contact['gender']],ENT_QUOTES) ?></p>
          </div>
        </div>

        <!-- 質問 -->
        <div class="question_data">
          <div class="question_list">
            <strong class="form_item_text">質問</strong>
          </div>
          <div class="list_question_contact">
            <p class="question_text"><?= nl2br(htmlspecialchars($contact['question'], ENT_QUOTES)) ?></p>
          </div>
        </div>
      </div>
    <?php endforeach;?>

    <div class="return_link">
      <a href="index.php">メインページに戻る</a>
    </div>
  </body>
</html>