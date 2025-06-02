<?php
echo htmlspecialchars($age); 

$result = array("$age" , "$gender" , "$question");
	foreach ($result as $result_after) {
	  echo $result_after . "\n";
	}

?>
<html>
  <head>
    <title>お問い合わせ一覧画面</title>
    <link rel="stylesheet" href= work.css>
  </head>
  <body>
    <div class="question_list">
      <div class="question_list_little">
        <div class="form_list">
          <strong class="little_form_name">年齢</strong>
        </div>
        <div class="little_form_answer">
          <p class="question_list_text"><?php echo $name; ?>
              </p>
        </div>
      </div>
      <div class="question_list_little">
        <div class="form_list">
          <strong class="little_form_name">性別</strong>
        </div>
        <div class="little_form_answer">
          <p class="question_list_text"><?php echo $name; ?>
        </div>
      </div>
      <div class="question_list_big">
        <div class="form_list form_list_ques">
          <strong class="little_form_name">質問</strong>
        </div>
        <div class="little_form_answer little_form_answer_ques">
          <p class="question_list_text"><?php echo $name; ?>
        </div>
      </div>
    </div>

<a href="work.php" class="main_page">メインページへ戻る</a>
  </body>
</html>