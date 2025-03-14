<?php
  require_once 'db_connect.php';
  $sql = "SELECT * FROM contact_info WHERE display_flg = 1";
  $stmt = $pdo-> query($sql);
  $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
  $count = $stmt->rowCount();

  $array_age = [
    1 => "20歳未満",
    2 => "20~29歳",
    3 => "30~39歳",
    4 => "40~49歳",
    5 => "50~59歳",
    6 => "60~69歳",
    7 => "70歳以上",
  ];
  
  $array_gender = [
    1 => "男性",
    2 => "女性",
  ];
  
?>
<html>
  <head>
    <title>お問い合わせ 一覧画面</title>
    <link rel="stylesheet" href="work.css">
    <meta name="viewport" content="width=device-width">
  </head>
  <body>
    <?php foreach (array_reverse($result) as $row): ?>
    <p>No.<?php echo $count--; ?></p>
    <!-- 枠内 -->
    <div style="display: flex; border: solid silver 1px; width: 100%;">
        <!-- 年齢 -->
        <div class="form_row1" style="width: 10%; display: flex; min-height: 80px; height: auto;">
          <div class="form_item">
            <strong class="form_item_text">年齢</strong>
          </div>
          <div class="form_content3">
            <p>
             <?php
               $age = intval($row['age']);
               echo $array_age[$age];
             ?>
            </p>
          </div>
        </div>
  
        <!-- 性別 -->
        <div  style="border-left: solid silver 1px; width: 10%; display: flex; min-height: 80px; height: auto;">
          <div class="form_item">
            <strong class="form_item_text">性別</strong>
          </div>
          <div class="form_content3">
            <p>
             <?php
               if ($row['gender'] === 1) {
                 echo '男性';   
               } else if ($row['gender'] === 2){
                 echo '女性';
               }
             ?>              
            </p>
          </div>
        </div>

      <!-- 質問 -->
      <div style="border-left: solid silver 1px; width: 80%; display: flex; min-height: 80px; height: auto;">
        <div class="form_item" style="width:2.4%;">
          <strong class="form_item_text">質問</strong>
        </div>
        <div class="form_content3" style="width:100%;">
          <p class="long_text"><?php echo $row['question']; ?></p>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
    <div style="width: 150px; margin: 50px auto;">  
    <a href="input.php">メインページに戻る</a>
    </div>
  </body>
</html>