<?php
  require 'db.php';

  $sql = "SELECT id, age, gender, question FROM contacts WHERE display_flg = 1 ORDER BY created_at DESC";
  $stmt = $pdo->query($sql);
  $contacts = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <title>お問い合わせ一覧</title>
        <link rel="stylesheet" href="work.css">
    </head>

    <body>

      <?php foreach ($contacts as $contact): ?>

        <?php
          $ages = [
          '1'=>'20歳未満',
          '2'=>'20〜29歳',
          '3'=>'30〜39歳',
          '4'=>'40〜49歳',
          '5'=>'50〜59歳',
          '6'=>'60〜69歳',
          '7'=>'70歳以上'
          ];

          $ageText = $ages[$contact['age']] ?? '';
          $genderText = ($contact['gender'] === '1') ? '男性' : '女性';
        ?>

        <div class="list_contents">
          <div class="id_text">
            <p colspan="6">NO.<?= $contact['id'] ?></p>
          </div>

          <div class="list_frame">

            <div class="list_item"><strong>年齢</strong></div>
            <div class="list_content list_item_center"><?= htmlspecialchars($ageText) ?></div>
            
            <div class="list_item"><strong>性別</strong></div>
            <div class="list_content list_item_center"><?= htmlspecialchars($genderText) ?></div>

            <div class="list_item"><strong>質問</strong></div>
            <div class="list_content question"><?= nl2br(htmlspecialchars($contact['question'])) ?></div>

          </div>
        </div>
      <?php endforeach; ?>
      
      <div class="return_text">
        <a href="work.php">メインページに戻る</a>
      </div>
    </body>
</html>