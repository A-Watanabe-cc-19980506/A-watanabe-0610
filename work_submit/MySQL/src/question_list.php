<?php
$contacts = [
  ["id" => "1", "age" => "20歳未満", "gender" => "女性", "question" => "こんにちは"],
  ["id" => "2", "age" => "30歳未満", "gender" => "男性", "question" => "こんにちは"],
  ["id" => "3", "age" => "50歳未満", "gender" => "女性", "question" => "こんにちは"],
];

$pdo = new PDO('mysql:host=mysql-db-1;dbname=database;charset=utf8', 'user', 'password');

$form_all = $pdo->query("SELECT id, age, gender, question, display_flg FROM contact_info ORDER BY id DESC");
$contact_info = $form_all->fetchAll(PDO::FETCH_ASSOC);

?>
<html>
  <head>
    <title>お問い合わせ一覧画面</title>
    <link rel="stylesheet" href= work.css>
  </head>
  <body>
    <?php if (count($contact_info) > 0): ?> 
      <?php 
        $flg_count = array_filter($contact_info, function($c) {
          return $c["display_flg"] == 1;
        });
        $num = count($flg_count);?>
        <?php foreach ($contact_info as $contact): ?>
          <?php if ($contact["display_flg"] == 1): ?>
            <p class="no_text">No.<?php echo $num ?></p>
            <div class="question_list">
              <div class="question_list_little">
                <div class="form_list">
                  <strong class="little_form_name">年齢</strong>
                </div>
                <div class="little_form_answer right_non">
                  <?php
                    switch($contact["age"]){
                      case "1":
                        $contact["age"] = "20歳未満";
                        break;
                      case "2":
                        $contact["age"] = "20~29歳";
                        break;
                      case "3":
                        $contact["age"] = "30~39歳";
                        break;
                      case "4":
                        $contact["age"] = "40~49歳";
                        break;
                      case "5":
                        $contact["age"] = "50~59歳";
                        break;
                      case "6":
                        $contact["age"] = "60~69歳";
                        break;
                      case "7":
                        $contact["age"] = "70歳以上";
                        break;
                    }
                  ?>
                  <p class="question_list_text"><?php echo $contact["age"] ?></p>
                </div>
              </div>
              <div class="question_list_little">
                <div class="form_list">
                  <strong class="little_form_name">性別</strong>
                </div>
                <div class="little_form_answer right_non">
                  <?php
                    switch($contact["gender"]){
                      case "1":
                        $contact["gender"] = "男性";
                        break;
                      case "2":
                        $contact["gender"] = "女性";
                        break;
                    }
                  ?>
                  <p class="question_list_text"><?php echo $contact["gender"] ?></p>
                </div>
              </div>
              <div class="question_list_big">
                <div class="form_list form_list_ques">
                  <strong class="little_form_name">質問</strong>
                </div>
                <div class="little_form_answer little_form_answer_ques">
                  <p class="question_list_text"><?php echo $contact["question"]?></p>
                </div>
              </div>
            </div>
          <?php $num--; ?>
        <?php endif; ?>
      <?php endforeach; ?>
    <?php endif; ?>
    <div class="main_page">
      <a href="work.php">メインページへ戻る</a>
    </div>
  </body>
</html>