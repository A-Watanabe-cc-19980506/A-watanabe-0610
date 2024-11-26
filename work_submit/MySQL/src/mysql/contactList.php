contact.List

<?php
  session_start();

  require './db_connection.php';

  $ages = [
    1 => "20歳未満", 
    2 => "20〜29歳", 
    3 => "30〜39歳", 
    4 => "40〜49歳",
    5 => "50〜59歳", 
    6 => "60〜69歳", 
    7 => "70歳以上"
  ];
  $genders = [
    1 => "男性",
    0 => "女性"
  ];

  try{
    $sql = "SELECT id,age,gender,question FROM contact_info WHERE display_flg = 1 ORDER BY id DESC";
    $st = $db->prepare($sql);
    $st->execute();
    $records = $st->fetchAll(PDO::FETCH_ASSOC);
  }catch(PDOException $e){
    echo "データベースエラー" . $e->getMessage();
  }
?>
<!DOCTYPE html>
<html>
<head>
  <title>株式会社LWF</title>
  <meta charset="utf-8" />
  <link rel="stylesheet" href="./work.css" />
</head>
<body>
  <section class="contact" id="contact">
    <?PHP 
      foreach($records as $key => $contact){?>
    <?PHP }?>

    <div class="contactListSpace">
      <?php 
        $count = count($records) + 1 ;
        foreach($records as $key => $contact) : 
          $count--;
      ?>
      <p>No.<?php echo htmlspecialchars($count)?></p>
          <div class="contactList">
              <div class="contactBox1">
                <div class="contactLow1"style="width: 40%;">
                  <p>年齢</p>
                </div>
                <div class="contactLow2">
                  <p><?php
                        $age = (int)$contact['age'];
                        $ageLabel = $ages[$age] ?? "不明";
                        echo "{$ageLabel}";?>
                  </p>
                </div>
              </div>
              <div class="contactBox1">
                <div class="contactLow1"style="width: 40%;">
                  <p>性別</p>
                </div>
                <div class="contactLow2">
                  <p><?php
                      $gender = (int)$contact['gender'];
                      $genderLabel = $genders[$gender] ?? "不明";
                      echo "{$genderLabel}"; ?>
                  </p>
                </div>
              </div>
              <div class="contactBox2">
                <div class="contactLow1"style="width:3.0%;">
                  <p>質問</p>
                </div>
                <div class="contactLow2-1">
                  <p><?php echo htmlspecialchars($contact['question']); ?>
                  </p>
                </div>
              </div>
          </div>
          <?php endforeach; ?>
          </div>
  </section>
  <div class="center">
    <p class="returnSpace"><a href="./work.php">メインページに戻る</a></p>
  </div>
</body>
</html>

